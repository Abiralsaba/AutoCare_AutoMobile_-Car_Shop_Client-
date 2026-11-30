<?php

namespace App\Http\Controllers;

use App\Domain\BangladeshPhone;
use App\Domain\FormKey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Throwable;

final class WorkshopController
{
    public function index()
    {
        return view('pages.workshop', [
            'title' => 'Auto Care Workshop', 'description' => 'Vehicle repair, customization, detailing and car wash in Baridhara, Dhaka.',
            'services' => $this->services()->get(),
            'structured' => [
                '@context' => 'https://schema.org',
                '@graph' => [
                    [
                        '@type' => 'AutoRepair',
                        'name' => 'Auto Care Workshop',
                        'url' => route('workshop'),
                        'image' => asset('images/workshop-hero.webp'),
                        'telephone' => '+88'.config('autocare.phone'),
                        'hasMap' => config('autocare.map_url'),
                        'geo' => ['@type' => 'GeoCoordinates', 'latitude' => config('autocare.map_lat'), 'longitude' => config('autocare.map_lng')],
                        'address' => ['@type' => 'PostalAddress', 'streetAddress' => config('autocare.address'), 'addressLocality' => 'Dhaka', 'addressCountry' => 'BD'],
                    ],
                    [
                        '@type' => 'FAQPage',
                        'mainEntity' => [
                            ['@type' => 'Question', 'name' => 'Is my requested time confirmed?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Your booking reference confirms we received the request. The workshop will contact you about availability.']],
                            ['@type' => 'Question', 'name' => 'How do I ask about a customization?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Include your vehicle details, the work you have in mind and optional photos in the quote form.']],
                        ],
                    ],
                    SiteController::breadcrumb('Workshop'),
                ],
            ],
        ]);
    }

    public function serviceList()
    {
        return view('pages.services', [
            'title' => 'Workshop Services', 'description' => 'Explore repair, customization, detailing and car wash services.',
            'services' => $this->services()->get(),
            'structured' => ['@context' => 'https://schema.org'] + SiteController::breadcrumb('Services', ['Workshop' => route('workshop')]),
        ]);
    }

    public function service(string $slug)
    {
        $service = $this->services()->where('slug', $slug)->first();
        abort_unless($service, 404);
        $parents = ['Workshop' => route('workshop'), 'Services' => route('services')];

        return view('pages.info', [
            'title' => $service->name, 'description' => $service->description,
            'heading' => 'Request '.$service->name, 'body' => 'Enter your vehicle details and preferred date. The workshop will review your request and contact you about availability.',
            'link' => route('booking', ['service' => $service->slug]), 'linkLabel' => 'Request an Appointment',
            'parents' => $parents,
            'structured' => [
                '@context' => 'https://schema.org',
                '@graph' => [
                    [
                        '@type' => 'Service',
                        'name' => $service->name,
                        'description' => $service->description,
                        'serviceType' => $service->name,
                        'areaServed' => ['@type' => 'City', 'name' => 'Dhaka'],
                        'provider' => ['@type' => 'AutoRepair', 'name' => 'Autocare Automobile Workshop', 'url' => route('workshop')],
                    ],
                    SiteController::breadcrumb($service->name, $parents),
                ],
            ],
        ]);
    }

    public function form(Request $request)
    {
        $booking = $request->routeIs('booking');
        $purpose = $booking ? 'booking' : 'quote';

        return view('pages.workshop-form', [
            'title' => $booking ? 'Book a Service' : 'Request a Quote',
            'description' => $booking ? 'Share your vehicle and preferred date. The workshop will contact you to confirm availability.' : 'Tell the workshop about your repair or customization project.',
            'booking' => $booking, 'services' => $booking ? $this->services()->get() : collect(),
            'selected' => $request->string('service')->toString(), 'formKey' => FormKey::issue($request, $purpose),
            'parents' => ['Workshop' => route('workshop')], 'noindex' => true,
        ]);
    }

    public function projects(Request $request)
    {
        $projects = DB::table('workshop_projects')->whereNotNull('published_at')->where('published_at', '<=', now())
            ->orderByDesc('published_at')->paginate(12);
        $images = DB::table('project_images')->whereIn('workshop_project_id', $projects->pluck('id'))->orderBy('position')->get()->groupBy('workshop_project_id');
        $parents = ['Workshop' => route('workshop')];

        return view('pages.projects', [
            'title' => 'Workshop Projects', 'description' => 'Explore completed Auto Care workshop projects as they are published.',
            'projects' => $projects, 'paginator' => $projects, 'images' => $images, 'parents' => $parents,
            'noindex' => $request->query() !== [],
            'structured' => ['@context' => 'https://schema.org'] + SiteController::breadcrumb('Workshop Projects', $parents),
        ]);
    }

    public function submit(Request $request)
    {
        $booking = $request->routeIs('booking.submit', 'api.bookings');
        $purpose = $booking ? 'booking' : 'quote';
        $table = $booking ? 'service_bookings' : 'quotation_requests';
        BangladeshPhone::prepare($request);
        $data = $request->validate([
            'form_key' => ['required', 'string', 'max:97'],
            'name' => ['required', 'string', 'max:120'],
            'phone' => BangladeshPhone::rules(),
            'email' => ['nullable', 'email:rfc', 'max:254'],
            'vehicle' => ['required', 'string', 'max:120'],
            'vehicle_year' => ['nullable', 'integer', 'between:1886,'.(now()->year + 1)],
            'notes' => [$booking ? 'nullable' : 'required', 'string', 'max:3000'],
            'consent' => ['nullable', 'boolean'],
        ] + ($booking ? [
            'workshop_service_id' => ['required', 'integer', Rule::exists('workshop_services', 'id')->where('active', true)],
            'preferred_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:'.now()->addYear()->toDateString()],
            'preferred_time' => ['nullable', 'date_format:H:i'],
        ] : [
            'photos' => ['nullable', 'array', 'max:3'],
            'photos.*' => ['bail', File::image()->max('4mb'), File::types(['jpg', 'jpeg', 'png', 'webp']), 'dimensions:max_width=7000,max_height=7000'],
        ]), ['phone.regex' => 'Enter a valid Bangladeshi mobile number.']);

        $requestKey = FormKey::verify($request, $purpose, $data['form_key']);
        $files = $booking ? [] : ($data['photos'] ?? []);
        unset($data['form_key'], $data['photos']);
        $data['consent'] = (bool) ($data['consent'] ?? false);
        $stored = [];
        try {
            [$reference, $created, $status] = DB::transaction(function () use ($booking, $table, $requestKey, $data, $files, &$stored) {
                $existing = DB::table($table)->where('request_key', $requestKey)->first(['reference', 'status']);
                if ($existing) {
                    return [$existing->reference, false, $existing->status];
                }
                $reference = ($booking ? 'AC-B-' : 'AC-Q-').Str::upper(Str::random(16));
                $result = DB::table($table)->insertOrIgnore($data + [
                    'reference' => $reference, 'request_key' => $requestKey, 'created_at' => now(), 'updated_at' => now(),
                ]);
                $record = DB::table($table)->where('request_key', $requestKey)->lockForUpdate()->first();
                if (! $record) {
                    throw new \RuntimeException('Unable to persist workshop request.');
                }
                if (! $result) {
                    return [$record->reference, false, $record->status];
                }

                if ($booking) {
                    DB::table('booking_status_histories')->insert([
                        'service_booking_id' => $record->id, 'status' => 'pending', 'created_at' => now(),
                    ]);
                }
                foreach ($files as $file) {
                    $path = $file->store('quotations', 'local');
                    if ($path === false) {
                        throw new \RuntimeException('Unable to store workshop attachment.');
                    }
                    $stored[] = $path;
                    DB::table('quotation_attachments')->insert([
                        'quotation_request_id' => $record->id, 'path' => $path,
                        'mime' => $file->getMimeType(), 'size' => $file->getSize(),
                    ]);
                }

                return [$reference, true, 'pending'];
            });
        } catch (Throwable $error) {
            Storage::disk('local')->delete($stored);
            throw $error;
        }

        if ($created && ($recipient = config('autocare.workshop_email')) && ! in_array(config('mail.default'), ['array', 'log'], true)) {
            try {
                Mail::raw('Review reference '.$reference.' in Auto Care Administration.', fn ($message) => $message
                    ->to($recipient)->subject('New Auto Care workshop request'));
            } catch (Throwable $failure) {
                report($failure);
            }
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json(['data' => ['reference' => $reference, 'status' => $status]], $created ? 201 : 200);
        }

        $response = to_route($purpose)->with('status', 'Request received. Your reference is '.$reference.'.');
        if ($created) {
            $response->with('marketing_event', ['name' => 'Lead', 'id' => $reference, 'params' => ['content_category' => $purpose]]);
        }

        return $response;
    }

    public function attachment(Request $request, int $attachment)
    {
        $staff = $request->user('admin');
        abort_unless($staff?->canManageWorkshop(), 403);
        abort_if((app()->isProduction() || config('autocare.require_admin_mfa')) && ! $staff->getAppAuthenticationSecret(), 403);
        $file = DB::table('quotation_attachments')->find($attachment);
        abort_unless($file && Storage::disk('local')->exists($file->path), 404);

        return Storage::disk('local')->download($file->path, 'enquiry-photo.'.pathinfo($file->path, PATHINFO_EXTENSION), [
            'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function services()
    {
        return DB::table('workshop_services')->where('active', true)->orderBy('id');
    }
}
