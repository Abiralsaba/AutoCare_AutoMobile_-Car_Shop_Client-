<?php

namespace Tests\Feature;

use App\Filament\Pages\Lists\ListProductRecords;
use App\Models\Product;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

final class AdministrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_draft_and_audit_a_stock_adjustment(): void
    {
        $staff = User::factory()->create(['role' => 'admin']);
        $this->actingAs($staff, 'web')->get('/admin')->assertRedirect('/admin/login');
        $this->actingAs($staff, 'admin')->get('/admin/products')->assertOk();
        Livewire::test(ListProductRecords::class)->callAction(TestAction::make('create'), data: [
            'name' => 'Fixture Draft', 'slug' => 'fixture-draft', 'sku' => 'FIXTURE-ADMIN-1', 'price_minor' => 85000,
            'condition' => 'new', 'authenticity' => 'unverified',
        ])->assertHasNoFormErrors();
        $product = Product::query()->firstOrFail();
        $this->assertNull($product->published_at);
        Livewire::test(ListProductRecords::class)->callAction(TestAction::make('stock')->table($product), data: [
            'delta' => 4, 'reason' => 'Fixture adjustment',
        ])->assertHasNoFormErrors();
        $this->assertDatabaseHas('products', ['sku' => 'FIXTURE-ADMIN-1', 'stock' => 4]);
        $this->assertDatabaseHas('inventory_movements', ['product_id' => $product->id, 'delta' => 4]);
        $this->assertDatabaseHas('audit_logs', ['entity_id' => $product->id, 'entity' => 'products', 'action' => 'adjust_stock']);
        $this->get('/products/fixture-draft')->assertNotFound();
    }

    public function test_staff_cannot_use_customer_session_to_access_admin_and_mfa_data_is_private(): void
    {
        $staff = User::factory()->create(['role' => 'admin']);
        $staff->saveAppAuthenticationSecret('fixture-totp-secret');
        $staff->saveAppAuthenticationRecoveryCodes(['fixture-recovery-code']);
        $this->assertNotSame('fixture-totp-secret', DB::table('users')->where('id', $staff->id)->value('app_authentication_secret'));
        $this->assertSame('fixture-totp-secret', $staff->fresh()->getAppAuthenticationSecret());
        $this->assertArrayNotHasKey('app_authentication_secret', $staff->toArray());
        $this->assertArrayNotHasKey('app_authentication_recovery_codes', $staff->toArray());

        $this->actingAs($staff, 'web')->get('/admin')->assertRedirect('/admin/login');
        $this->actingAs($staff, 'admin')->get('/admin/profile')->assertOk();
    }
}
