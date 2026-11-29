<?php

namespace App\Http\Controllers;

use App\Domain\BangladeshPhone;
use App\Domain\Catalogue;
use App\Domain\Commerce;
use App\Domain\FormKey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class CommerceController
{
    public function __construct(private Commerce $commerce, private Catalogue $catalogue) {}

    public function cart(Request $request)
    {
        $items = $this->commerce->items($request);
        $subtotal = $this->commerce->subtotal($items);
        $request->session()->put('cart_count', (int) $items->sum('quantity'));

        if ($request->routeIs('api.cart') || $request->expectsJson()) {
            return $this->cartResponse($request, $items);
        }

        return view('pages.cart', ['title' => 'Shopping Cart', 'noindex' => true, 'items' => $items, 'subtotal' => $subtotal]);
    }

    public function add(Request $request, int $product)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'between:1,99'], 'intent' => ['nullable', 'in:cart,checkout']]);
        $part = $this->commerce->change($request, $product, (int) $data['quantity'], 'add');
        if ($request->is('api/*') || $request->expectsJson()) {
            return $this->cartResponse($request, $this->commerce->items($request));
        }

        return to_route(($data['intent'] ?? '') === 'checkout' ? 'checkout' : 'cart')
            ->with('status', 'Part added to your cart.')
            ->with('marketing_event', Commerce::productEvent('AddToCart', $part, (int) $data['quantity']));
    }

    public function update(Request $request, int $product)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'between:1,99']]);
        $this->commerce->change($request, $product, (int) $data['quantity'], 'update');

        return $request->is('api/*') || $request->expectsJson()
            ? $this->cartResponse($request, $this->commerce->items($request))
            : to_route('cart')->with('status', 'Cart updated.');
    }

    public function remove(Request $request, int $product)
    {
        $this->commerce->change($request, $product, 0, 'remove');

        return $request->is('api/*') || $request->expectsJson()
            ? $this->cartResponse($request, $this->commerce->items($request))
            : to_route('cart')->with('status', 'Part removed.');
    }

    public function checkout(Request $request)
    {
        $items = $this->commerce->items($request);
        if ($items->contains('available', false)) {
            return to_route('cart')->withErrors(['form' => 'Review unavailable items before checking out.']);
        }

        $subtotal = $this->commerce->subtotal($items);
        $shipping = $this->commerce->shipping();
        $addresses = $request->user() ? DB::table('addresses')->where('user_id', $request->user()->id)->orderBy('id')->get() : collect();

        return view('pages.checkout', [
            'title' => 'Checkout', 'noindex' => true, 'items' => $items, 'subtotal' => $subtotal,
            'shipping' => $shipping, 'addresses' => $addresses, 'formKey' => FormKey::issue($request, 'checkout'),
            'quoteKey' => $this->commerce->quote($items),
            'marketingEvent' => $items->isEmpty() ? null : ['name' => 'InitiateCheckout', 'params' => [
                'currency' => 'BDT', 'value' => ($subtotal + $shipping) / 100, 'content_ids' => $items->pluck('sku')->all(),
            ]],
        ]);
    }

    public function place(Request $request)
    {
        BangladeshPhone::prepare($request);
        $data = $request->validate([
            'form_key' => ['required', 'string', 'max:97'],
            'quote_key' => ['required', 'string', 'size:64'],
            'name' => ['required', 'string', 'max:120'],
            'phone' => BangladeshPhone::rules(),
            'email' => ['nullable', 'email:rfc', 'max:254'],
            'address' => ['required_without:saved_address', 'nullable', 'string', 'min:8', 'max:2500'],
            'saved_address' => ['nullable', 'integer', 'min:1'],
        ], ['phone.regex' => 'Enter a valid Bangladeshi mobile number.']);

        if (isset($data['saved_address'])) {
            $address = $request->user() ? DB::table('addresses')->where('user_id', $request->user()->id)
                ->where('id', $data['saved_address'])->value('address') : null;
            if (! $address) {
                throw ValidationException::withMessages(['saved_address' => 'Choose one of your saved addresses.']);
            }
            $data['address'] = $address;
        }

        $key = FormKey::verify($request, 'checkout', $data['form_key']);
        [$order, $created] = $this->commerce->checkout($request, $key, $data['quote_key'], [
            'name' => $data['name'], 'phone' => $data['phone'], 'email' => $data['email'] ?? null, 'address' => $data['address'],
        ]);

        $request->session()->put('order_receipt', $order->reference);
        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json(['data' => ['reference' => $order->reference, 'status' => $order->status, 'total_minor' => $order->total_minor, 'currency' => 'BDT']], $created ? 201 : 200);
        }

        $response = to_route('checkout.receipt', $order->reference);
        if ($created) {
            $items = DB::table('order_items')->where('order_id', $order->id)->get();
            $response->with('marketing_event', ['name' => 'Purchase', 'id' => $order->reference, 'params' => [
                'transaction_id' => $order->reference, 'content_ids' => $items->pluck('sku')->all(), 'currency' => 'BDT', 'value' => $order->total_minor / 100,
                'items' => $items->map(fn ($item) => ['item_id' => $item->sku, 'price' => $item->unit_price_minor / 100, 'quantity' => $item->quantity])->all(),
            ]]);
        }

        return $response;
    }

    public function receipt(Request $request, string $reference)
    {
        $order = DB::table('orders')->where('reference', $reference)->first();
        abort_unless($order && (($request->user() && $order->user_id === $request->user()->id)
            || hash_equals($request->session()->get('order_receipt', ''), $reference)), 404);

        return $this->orderView($order, 'Order Received');
    }

    public function track(Request $request)
    {
        $order = null;
        if ($request->isMethod('post')) {
            BangladeshPhone::prepare($request);
            $data = $request->validate([
                'reference' => ['required', 'string', 'max:40'],
                'phone' => BangladeshPhone::rules(),
            ], ['phone.regex' => 'Enter the mobile number used at checkout.']);
            $order = DB::table('orders')->where('reference', strtoupper($data['reference']))
                ->where('phone', $data['phone'])->first(['reference', 'status', 'created_at']);
            if (! $order) {
                throw ValidationException::withMessages(['form' => 'We couldn’t find an order with those details. Check the reference and mobile number.']);
            }
        }

        return response()->view('pages.track', ['title' => 'Track an Order', 'noindex' => true, 'order' => $order])
            ->header('Cache-Control', 'private, no-store');
    }

    public function wishlist(Request $request)
    {
        $id = $request->user() ? DB::table('wishlists')->where('user_id', $request->user()->id)->value('id') : null;
        $items = $id ? $this->catalogue->listings([])->whereExists(fn ($query) => $query->selectRaw('1')
            ->from('wishlist_items as w')->whereColumn('w.product_id', 'p.id')->where('w.wishlist_id', $id))->paginate(24) : null;

        return view('pages.wishlist', ['title' => 'Wishlist', 'items' => $items, 'noindex' => true]);
    }

    public function wish(Request $request, int $product)
    {
        abort_unless($this->catalogue->published()->where('p.id', $product)->exists(), 404);
        DB::transaction(function () use ($request, $product) {
            DB::table('wishlists')->insertOrIgnore(['user_id' => $request->user()->id]);
            $id = DB::table('wishlists')->where('user_id', $request->user()->id)->value('id');
            DB::table('wishlist_items')->insertOrIgnore(['wishlist_id' => $id, 'product_id' => $product]);
        }, 3);

        return to_route('wishlist')->with('status', 'Part saved to your wishlist.');
    }

    public function unwish(Request $request, int $product)
    {
        DB::table('wishlist_items')->where('wishlist_id', DB::table('wishlists')->where('user_id', $request->user()->id)->select('id'))
            ->where('product_id', $product)->delete();

        return to_route('wishlist')->with('status', 'Part removed from your wishlist.');
    }

    public function orderView(object $order, string $title)
    {
        return response()->view('pages.order', [
            'title' => $title, 'noindex' => true, 'order' => $order,
            'items' => DB::table('order_items')->where('order_id', $order->id)->get(),
            'payment' => DB::table('payments')->where('order_id', $order->id)->first(),
            'history' => DB::table('order_status_histories')->where('order_id', $order->id)->orderBy('id')->get(),
        ])->header('Cache-Control', 'private, no-store');
    }

    private function cartResponse(Request $request, $items)
    {
        return response()->json(['data' => [
            'items' => $items, 'subtotal_minor' => $this->commerce->subtotal($items),
            'shipping_minor' => $this->commerce->shipping(), 'currency' => 'BDT',
            'quote_key' => $this->commerce->quote($items), 'count' => (int) $items->sum('quantity'),
        ]])->header('Cache-Control', 'private, no-store');
    }
}
