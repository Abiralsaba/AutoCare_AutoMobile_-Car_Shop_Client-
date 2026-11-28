<?php

namespace App\Http\Controllers;

use App\Domain\BangladeshPhone;
use App\Domain\Commerce;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;
use Throwable;

final class AccountController
{
    public function __construct(private Commerce $commerce) {}

    public function form(Request $request, ?string $token = null)
    {
        $type = $request->route()->getName();
        $title = match ($type) {
            'login' => 'Sign In', 'register' => 'Create an Account', 'forgot-password' => 'Forgot Password', default => 'Reset Password',
        };

        return view('pages.auth', ['title' => $title, 'type' => $type, 'token' => $token, 'noindex' => true]);
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email:rfc', 'max:254'], 'password' => ['required', 'string', 'max:128']]);
        $data['email'] = Str::lower($data['email']);
        if (! Auth::attempt($data, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'Check your email and password.']);
        }

        $request->session()->regenerate();
        $this->commerce->mergeGuest($request);

        return redirect()->intended(route('account'));
    }

    public function register(Request $request)
    {
        $request->merge(['email' => Str::lower($request->string('email')->toString())]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:254', 'unique:users,email'],
            'password' => ['required', 'string', 'max:128', 'confirmed', PasswordRule::min(12)],
        ]);
        $user = User::create($data);
        Auth::login($user);
        $request->session()->regenerate();
        $this->commerce->mergeGuest($request);

        return to_route('account')->with('status', 'Your account is ready.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home');
    }

    public function sendReset(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email:rfc', 'max:254']]);
        if (! in_array(config('mail.default'), ['array', 'log'], true)) {
            try {
                Password::sendResetLink(['email' => Str::lower($data['email'])]);
            } catch (Throwable $failure) {
                report($failure);
            }
        }

        return back()->with('status', 'If an account matches and email delivery is enabled, you’ll receive reset instructions.');
    }

    public function reset(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email:rfc', 'max:254'], 'token' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string', 'max:128', 'confirmed', PasswordRule::min(12)],
        ]);
        $data['email'] = Str::lower($data['email']);
        $result = Password::reset($data, function (User $user, string $password) {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            DB::table('sessions')->where('user_id', $user->id)->delete();
            event(new PasswordReset($user));
        });
        if ($result !== Password::PasswordReset) {
            throw ValidationException::withMessages(['email' => __($result)]);
        }

        return to_route('login')->with('status', 'Password updated. Sign in with your new password.');
    }

    public function account(Request $request)
    {
        return $this->page('Your Account', 'profile', ['customer' => $request->user()]);
    }

    public function update(Request $request)
    {
        $request->merge(['email' => Str::lower($request->string('email')->toString())]);
        BangladeshPhone::prepare($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:254', Rule::unique('users')->ignore($request->user()->id)],
            'phone' => ['nullable', 'string', 'regex:/^01[3-9][0-9]{8}$/D'],
            'current_password' => ['nullable', 'required_if:change_email,yes', 'current_password'],
        ]);
        if ($data['email'] !== $request->user()->email) {
            $request->validate(['current_password' => ['required', 'current_password']]);
            $data['email_verified_at'] = null;
        }
        unset($data['current_password']);
        $request->user()->forceFill($data)->save();

        return back()->with('status', 'Your profile was updated.');
    }

    public function orders(Request $request)
    {
        return $this->page('Order History', 'orders', ['records' => DB::table('orders')->where('user_id', $request->user()->id)->latest('id')->paginate(15)]);
    }

    public function order(Request $request, string $reference)
    {
        $order = DB::table('orders')->where('user_id', $request->user()->id)->where('reference', $reference)->first();
        abort_unless($order, 404);

        return app(CommerceController::class)->orderView($order, 'Order '.$order->reference);
    }

    public function vehicles(Request $request)
    {
        return $this->page('Saved Vehicles', 'vehicles', [
            'records' => $this->owned($request, 'customer_vehicles')->latest('id')->paginate(15),
            'variants' => DB::table('vehicle_variants as v')->join('vehicle_generations as g', 'g.id', '=', 'v.vehicle_generation_id')
                ->join('vehicle_models as m', 'm.id', '=', 'g.vehicle_model_id')->join('vehicle_makes as k', 'k.id', '=', 'm.vehicle_make_id')
                ->orderBy('k.name')->orderBy('m.name')->orderBy('g.year_from')->limit(200)
                ->get(['v.id', 'v.name as variant', 'g.name as generation', 'm.name as model', 'k.name as make']),
        ]);
    }

    public function saveVehicle(Request $request)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:120'], 'year' => ['nullable', 'integer', 'between:1886,'.(now()->year + 1)],
            'vehicle_variant_id' => ['nullable', 'integer', 'exists:vehicle_variants,id'],
        ]);
        $data['user_id'] = $request->user()->id;
        DB::table('customer_vehicles')->insert($data + ['created_at' => now(), 'updated_at' => now()]);

        return back()->with('status', 'Vehicle added.');
    }

    public function deleteVehicle(Request $request, int $id)
    {
        abort_unless($this->owned($request, 'customer_vehicles')->where('id', $id)->delete(), 404);

        return back()->with('status', 'Vehicle removed.');
    }

    public function addresses(Request $request)
    {
        return $this->page('Saved Addresses', 'addresses', ['records' => $this->owned($request, 'addresses')->latest('id')->paginate(15)]);
    }

    public function saveAddress(Request $request, ?int $id = null)
    {
        $data = $request->validate(['label' => ['required', 'string', 'max:40'], 'address' => ['required', 'string', 'min:8', 'max:2500']]);
        if ($id !== null) {
            $owned = $this->owned($request, 'addresses')->where('id', $id);
            abort_unless($owned->exists(), 404);
            $owned->update($data + ['updated_at' => now()]);
        } else {
            DB::table('addresses')->insert($data + ['user_id' => $request->user()->id, 'created_at' => now(), 'updated_at' => now()]);
        }

        return back()->with('status', 'Address saved.');
    }

    public function deleteAddress(Request $request, int $id)
    {
        abort_unless($this->owned($request, 'addresses')->where('id', $id)->delete(), 404);

        return back()->with('status', 'Address removed.');
    }

    private function owned(Request $request, string $table)
    {
        return DB::table($table)->where('user_id', $request->user()->id);
    }

    private function page(string $title, string $type, array $extra)
    {
        return response()->view('pages.account', ['title' => $title, 'type' => $type, 'noindex' => true] + $extra)
            ->header('Cache-Control', 'private, no-store');
    }
}
