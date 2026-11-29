<?php

namespace Tests\Feature;

use App\Domain\Administration;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

final class CommerceTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_locks_stock_rejects_changed_price_and_preserves_order_snapshots(): void
    {
        config(['autocare.shipping_minor' => 10000]);
        $part = DB::table('products')->insertGetId(['name' => 'Fixture Part', 'sku' => 'FIX-1', 'slug' => 'fixture-part',
            'price_minor' => 53050, 'stock' => 3, 'published_at' => now()->subSecond()]);
        $this->postJson('/api/v1/cart/'.$part, ['quantity' => 0])->assertUnprocessable()->assertJsonValidationErrors('quantity');
        $this->postJson('/api/v1/cart/'.$part, ['quantity' => 4])->assertUnprocessable();
        $this->postJson('/api/v1/cart/'.$part, ['quantity' => 2])->assertOk()->assertJsonPath('data.count', 2)
            ->assertJsonPath('data.subtotal_minor', 106100);
        $token = $this->getJson('/api/v1/forms/checkout')->json('data.form_key');
        $quote = $this->getJson('/api/v1/cart')->json('data.quote_key');
        $order = ['form_key' => $token, 'quote_key' => $quote, 'name' => 'Fixture Buyer',
            'phone' => '01711111111', 'address' => 'Fixture street, Dhaka', 'total_minor' => 1];
        DB::table('products')->where('id', $part)->update(['price_minor' => 54050]);
        $this->postJson('/api/v1/checkout', $order)->assertUnprocessable()->assertJsonValidationErrors('form');
        $order['quote_key'] = $this->getJson('/api/v1/cart')->json('data.quote_key');
        $result = $this->postJson('/api/v1/checkout', $order)->assertCreated()->assertJsonPath('data.total_minor', 118100);
        $ref = $result->json('data.reference');
        $this->postJson('/api/v1/checkout', $order)->assertOk()->assertJsonPath('data.reference', $ref);
        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseHas('products', ['id' => $part, 'stock' => 1]);
        $this->assertDatabaseHas('order_items', ['sku' => 'FIX-1', 'unit_price_minor' => 54050, 'quantity' => 2]);
        $this->assertDatabaseHas('payments', ['status' => 'pending', 'amount_minor' => 118100]);
        $this->withHeader('Accept', 'text/html')->get('/checkout/receipt/'.$ref)->assertOk()->assertSee('Fixture Part');
        $this->post('/track-order', ['reference' => $ref, 'phone' => '01722222222'])->assertSessionHasErrors('form');
        $this->post('/track-order', ['reference' => $ref, 'phone' => '01711111111'])->assertOk()->assertSee($ref)->assertDontSee('Fixture street');
        $this->flushSession();
        $this->get('/checkout/receipt/'.$ref)->assertNotFound();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        $record = Order::query()->where('reference', $ref)->firstOrFail();
        app(Administration::class)->edit($record, ['status' => 'cancelled']);
        app(Administration::class)->edit($record, ['status' => 'cancelled']);
        $this->assertDatabaseHas('products', ['id' => $part, 'stock' => 3]);
        $this->assertDatabaseHas('payments', ['status' => 'void', 'amount_minor' => 118100]);
        $this->assertDatabaseCount('inventory_movements', 2);
    }

    public function test_purchase_event_is_emitted_once_after_successful_checkout(): void
    {
        $part = DB::table('products')->insertGetId(['name' => 'Fixture Part', 'sku' => 'FIX-EVENT', 'slug' => 'fixture-event',
            'price_minor' => 12300, 'stock' => 2, 'published_at' => now()->subSecond()]);
        $this->post('/cart/'.$part, ['quantity' => 1])->assertRedirect('/cart')
            ->assertSessionHas('marketing_event.name', 'AddToCart');
        $this->get('/checkout')->assertOk()->assertViewHas('marketingEvent', fn ($event) => $event['name'] === 'InitiateCheckout');
        $key = $this->getJson('/api/v1/forms/checkout')->json('data.form_key');
        $quote = $this->getJson('/api/v1/cart')->json('data.quote_key');
        $data = ['form_key' => $key, 'quote_key' => $quote, 'name' => 'Fixture Buyer',
            'phone' => '01711111111', 'address' => 'Fixture street, Dhaka'];
        $this->post('/checkout', $data)->assertRedirect()->assertSessionHas('marketing_event.name', 'Purchase')
            ->assertSessionHas('marketing_event.params.items.0.item_id', 'FIX-EVENT');
        $this->post('/checkout', $data)->assertRedirect()->assertSessionMissing('marketing_event');
        $this->assertDatabaseCount('orders', 1);
    }

    public function test_register_merges_cart_and_protects_customer_records(): void
    {
        $part = DB::table('products')->insertGetId(['name' => 'Fixture Part', 'sku' => 'FIX-2', 'slug' => 'fixture-part',
            'price_minor' => 80000, 'stock' => 1, 'published_at' => now()->subSecond()]);
        $this->post('/cart/'.$part, ['quantity' => 1])->assertRedirect('/cart');
        $this->post('/register', ['name' => 'Fixture Buyer', 'email' => 'fixture@example.test', 'password' => 'example-password-123',
            'password_confirmation' => 'example-password-123', 'role' => 'admin'])->assertRedirect('/account');
        $user = User::query()->where('email', 'fixture@example.test')->firstOrFail();
        $this->assertSame('customer', $user->role);
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->actingAs($user, 'admin')->get('/admin')->assertForbidden();
        $this->actingAs($user, 'web')->get('/account')->assertOk();
        $this->getJson('/api/v1/cart')->assertJsonPath('data.count', 1);
        $this->assertDatabaseCount('carts', 1);
        $this->post('/wishlist/'.$part)->assertRedirect('/wishlist');
        $this->get('/wishlist')->assertOk()->assertSee('Fixture Part');
        $this->post('/account/vehicles', ['label' => 'Fixture model', 'year' => 2018])->assertRedirect();
        $this->post('/account/addresses', ['label' => 'Home', 'address' => 'Fixture Street no. 1'])->assertRedirect();
        $address = DB::table('addresses')->where('user_id', $user->id)->value('id');
        $vehicle = DB::table('customer_vehicles')->where('user_id', $user->id)->value('id');
        $otherUser = User::factory()->create();
        $this->actingAs($otherUser)->delete('/account/vehicles/'.$vehicle)->assertNotFound();
        $this->patch('/account/addresses/'.$address, ['label' => 'Mine', 'address' => 'Fixture Test Street'])->assertNotFound();
        $this->get('/account/vehicles')->assertOk()->assertDontSee('Fixture model');
        $this->assertDatabaseHas('addresses', ['id' => $address, 'user_id' => $user->id, 'label' => 'Home']);
        $this->post('/logout')->assertRedirect('/');
        $this->get('/account')->assertRedirect('/login');

        Notification::fake();
        config(['mail.default' => 'smtp']);
        $this->post('/forgot-password', ['email' => $user->email])->assertRedirect();
        Notification::assertSentTo($user, ResetPassword::class);
        $reset = Password::createToken($user);
        $this->post('/reset-password', ['email' => $user->email, 'token' => $reset, 'password' => 'updated-password-456',
            'password_confirmation' => 'updated-password-456'])->assertRedirect('/login');
        $this->post('/login', ['email' => $user->email, 'password' => 'updated-password-456'])->assertRedirect('/account');
    }

    public function test_checkout_rejects_zero_saved_address_and_guards_collected_payment_cancellation(): void
    {
        $part = DB::table('products')->insertGetId(['name' => 'Fixture Part', 'sku' => 'FIX-GUARD', 'slug' => 'fixture-guard',
            'price_minor' => 25000, 'stock' => 2, 'published_at' => now()->subSecond()]);
        $this->postJson('/api/v1/cart/'.$part, ['quantity' => 1])->assertOk();
        $token = $this->getJson('/api/v1/forms/checkout')->json('data.form_key');
        $quote = $this->getJson('/api/v1/cart')->json('data.quote_key');

        $this->postJson('/api/v1/checkout', [
            'form_key' => $token, 'quote_key' => $quote, 'name' => 'Fixture Buyer',
            'phone' => '01711111111', 'saved_address' => 0,
        ])->assertUnprocessable()->assertJsonValidationErrors('saved_address');

        $ref = $this->postJson('/api/v1/checkout', [
            'form_key' => $token, 'quote_key' => $quote, 'name' => 'Fixture Buyer',
            'phone' => '01711111111', 'address' => 'Fixture street, Dhaka',
        ])->assertCreated()->json('data.reference');

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        $order = Order::query()->where('reference', $ref)->firstOrFail();
        $payment = Payment::query()->where('order_id', $order->id)->firstOrFail();

        app(Administration::class)->edit($payment, ['status' => 'collected']);
        try {
            app(Administration::class)->edit($order, ['status' => 'cancelled']);
            $this->fail('Cancelling an order with a collected payment should be blocked.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('status', $exception->errors());
        }

        app(Administration::class)->edit($payment, ['status' => 'refunded']);
        app(Administration::class)->edit($order, ['status' => 'cancelled']);
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'cancelled']);
    }
}
