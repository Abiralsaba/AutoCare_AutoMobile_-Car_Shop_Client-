<?php

namespace Tests\Feature;

use App\Filament\Pages\Lists\ListServiceBookingRecords;
use App\Models\ServiceBooking;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

final class WorkshopTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_validation_idempotency_and_staff_status_change(): void
    {
        $this->seed();
        $service = DB::table('workshop_services')->value('id');
        $token = $this->getJson('/api/v1/forms/booking')->assertOk()->json('data.form_key');
        $form = [
            'form_key' => $token, 'name' => 'Test Customer', 'phone' => '+880 1711-111111',
            'vehicle' => 'Test Vehicle', 'vehicle_year' => 2015, 'workshop_service_id' => $service,
            'preferred_date' => now()->addDays(2)->toDateString(), 'preferred_time' => '11:30',
        ];
        $this->postJson('/api/v1/workshop/bookings', array_replace($form, ['preferred_date' => '2000-01-01', 'phone' => '123']))
            ->assertUnprocessable()->assertJsonValidationErrors(['preferred_date', 'phone']);
        $reply = $this->postJson('/api/v1/workshop/bookings', $form)->assertCreated()->assertJsonPath('data.status', 'pending');
        $reference = $reply->json('data.reference');
        $this->postJson('/api/v1/workshop/bookings', $form)->assertOk()->assertJsonPath('data.reference', $reference);
        $this->assertDatabaseCount('service_bookings', 1);
        $this->assertDatabaseHas('service_bookings', ['reference' => $reference, 'phone' => '01711111111']);
        $this->assertDatabaseCount('booking_status_histories', 1);

        $staff = User::factory()->create(['role' => 'workshop']);
        $this->actingAs($staff, 'admin')->get('/admin/service-bookings')->assertOk()->assertSee($reference);
        $this->get('/admin/orders')->assertForbidden();
        $booking = ServiceBooking::query()->firstOrFail();
        Livewire::test(ListServiceBookingRecords::class)
            ->callAction(TestAction::make('edit')->table($booking), data: ['status' => 'confirmed'])
            ->assertHasNoFormErrors();
        $this->assertDatabaseHas('service_bookings', ['id' => $booking->id, 'status' => 'confirmed']);
        $this->assertDatabaseHas('booking_status_histories', ['service_booking_id' => $booking->id, 'status' => 'confirmed', 'user_id' => $staff->id]);
        $this->assertDatabaseHas('audit_logs', ['entity' => 'service_bookings', 'entity_id' => $booking->id, 'user_id' => $staff->id]);
    }

    public function test_quote_uses_private_validated_uploads_and_authorization(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $token = $this->getJson('/api/v1/forms/quote')->assertOk()->json('data.form_key');
        $form = ['form_key' => $token, 'name' => 'Test User', 'phone' => '01711111111', 'vehicle' => 'Test Vehicle', 'notes' => 'Fixture request'];
        $this->withHeader('Accept', 'application/json')->post('/api/v1/workshop/quotations', $form + ['photos' => [UploadedFile::fake()->create('invalid.txt', 4)]])
            ->assertUnprocessable()->assertJsonValidationErrors('photos.0');
        $this->post('/api/v1/workshop/quotations', $form + ['photos' => [UploadedFile::fake()->image('fixture.jpg', 12, 12)]])->assertCreated();
        $attachment = DB::table('quotation_attachments')->first();
        Storage::disk('local')->assertExists($attachment->path);
        Storage::disk('public')->assertMissing($attachment->path);
        $this->get('/workshop/enquiry-attachment/'.$attachment->id)->assertUnauthorized();
        $this->actingAs(User::factory()->create())->get('/workshop/enquiry-attachment/'.$attachment->id)->assertUnauthorized();
        $this->actingAs(User::factory()->create(['role' => 'workshop']), 'admin')->get('/workshop/enquiry-attachment/'.$attachment->id)
            ->assertOk()->assertDownload('enquiry-photo.jpg');
    }
}
