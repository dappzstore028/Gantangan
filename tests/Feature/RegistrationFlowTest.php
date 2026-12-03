<?php

namespace Tests\Feature;

use App\Enums\RegistrationStatus;
use App\Models\BirdClass;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_peserta_can_register_bird_in_open_event(): void
    {
        $peserta = User::factory()->create();
        $event = Event::factory()->create();
        $class = BirdClass::factory()->create();

        $this->actingAs($peserta)
            ->post(route('registrations.store', $event), ['bird_name' => 'Si Jago', 'bird_class_id' => $class->id])
            ->assertRedirect(route('registrations.index'));

        $this->assertDatabaseHas('registrations', [
            'event_id' => $event->id, 'user_id' => $peserta->id, 'status' => 'pending',
        ]);
    }

    public function test_cannot_register_after_deadline(): void
    {
        $peserta = User::factory()->create();
        $event = Event::factory()->expired()->create();
        $class = BirdClass::factory()->create();

        $this->actingAs($peserta)
            ->post(route('registrations.store', $event), ['bird_name' => 'Terlambat', 'bird_class_id' => $class->id])
            ->assertSessionHasErrors('bird_name');

        $this->assertDatabaseCount('registrations', 0);
    }

    public function test_same_bird_name_cannot_be_registered_twice_by_same_owner(): void
    {
        $peserta = User::factory()->create();
        $event = Event::factory()->create();
        $class = BirdClass::factory()->create();
        $payload = ['bird_name' => 'Kembar', 'bird_class_id' => $class->id];

        $this->actingAs($peserta)->post(route('registrations.store', $event), $payload);
        $this->actingAs($peserta)->post(route('registrations.store', $event), $payload)
            ->assertSessionHasErrors('bird_name');

        $this->assertDatabaseCount('registrations', 1);
    }

    public function test_juri_cannot_register_a_bird(): void
    {
        $event = Event::factory()->create();
        $class = BirdClass::factory()->create();

        $this->actingAs(User::factory()->juri()->create())
            ->post(route('registrations.store', $event), ['bird_name' => 'X', 'bird_class_id' => $class->id])
            ->assertForbidden();
    }

    public function test_admin_approval_assigns_sequential_gantangan_numbers(): void
    {
        $admin = User::factory()->admin()->create();
        $event = Event::factory()->create();
        $first = Registration::factory()->create(['event_id' => $event->id]);
        $second = Registration::factory()->create(['event_id' => $event->id]);

        $this->actingAs($admin)->patch(route('admin.registrations.approve', $first));
        $this->actingAs($admin)->patch(route('admin.registrations.approve', $second));

        $this->assertSame(1, $first->fresh()->gantangan_number);
        $this->assertSame(2, $second->fresh()->gantangan_number);
        $this->assertSame(RegistrationStatus::Approved, $second->fresh()->status);
    }

    public function test_peserta_cannot_approve_registrations(): void
    {
        $registration = Registration::factory()->create();

        $this->actingAs(User::factory()->create())
            ->patch(route('admin.registrations.approve', $registration))
            ->assertForbidden();
    }

    public function test_close_registrations_command_moves_expired_events_to_judging(): void
    {
        $expired = Event::factory()->expired()->create();
        $active = Event::factory()->create();

        $this->artisan('gantangan:close-registrations')->assertSuccessful();

        $this->assertSame('judging', $expired->fresh()->status->value);
        $this->assertSame('open', $active->fresh()->status->value);
    }
}
