<?php

namespace Tests\Feature;

use App\Mail\MeetingBooked;
use App\Mail\MeetingCancelled;
use App\Mail\MeetingConfirmed;
use App\Models\Meeting;
use App\Models\User;
use App\Support\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_page_lists_free_slots(): void
    {
        $this->get('/book-a-call')->assertOk()
            ->assertSee('Schedule a free', false)
            ->assertSee('id="booking-slots"', false);
        $this->assertNotEmpty(Booking::availableSlots());
    }

    public function test_slots_respect_working_hours_and_notice(): void
    {
        foreach (Booking::availableSlots() as $slot) {
            $local = $slot->copy()->setTimezone('Asia/Karachi');
            $this->assertTrue($slot->gte(now()->addHours(12)));
            $this->assertContains($local->dayOfWeekIso, [1, 2, 3, 4, 5, 6]);
            $this->assertGreaterThanOrEqual('09:00', $local->format('H:i'));
            $this->assertLessThanOrEqual('18:45', $local->format('H:i'));
        }
    }

    public function test_visitor_can_book_and_everyone_is_notified(): void
    {
        Mail::fake();
        Http::fake();
        config(['booking.whatsapp_alert' => ['url' => 'https://gw.example.test', 'session' => 'abc', 'token' => 't', 'to' => '923000000000']]);
        $slot = Booking::availableSlots()[0];

        $this->post('/book-a-call', [
            'slot' => $slot->toIso8601ZuluString(),
            'timezone' => 'Australia/Sydney',
            'name' => 'Jane Client',
            'email' => 'jane@example.com',
            'country' => 'Australia',
            'service' => 'white-label-laravel-development',
        ])->assertRedirect('/book-a-call?booked=1#booking');

        $this->assertDatabaseHas('meetings', ['email' => 'jane@example.com', 'timezone' => 'Australia/Sydney', 'status' => 'booked']);
        Mail::assertSent(MeetingBooked::class, fn ($m) => $m->hasTo('younisofficial2566@gmail.com') && $m->hasTo('hello@growmiotech.com'));
        Mail::assertSent(MeetingConfirmed::class, fn ($m) => $m->hasTo('jane@example.com'));
        Http::assertSent(fn ($r) => str_contains($r->url(), '/sessions/abc/send') && $r->hasHeader('X-Gateway-Token', 't'));

        // The same slot can't be booked twice
        $this->post('/book-a-call', ['slot' => $slot->toIso8601ZuluString(), 'name' => 'Other', 'email' => 'o@example.com'])
            ->assertSessionHasErrors('slot');
        $this->assertNotContains($slot->toIso8601ZuluString(), collect(Booking::availableSlots())->map->toIso8601ZuluString()->all());
    }

    public function test_calendar_invite_is_valid(): void
    {
        $m = Meeting::create(['token' => 'tok', 'starts_at' => now()->addDay(), 'ends_at' => now()->addDay()->addMinutes(15), 'timezone' => 'Asia/Dubai', 'name' => 'A', 'email' => 'a@example.com']);
        $ics = Booking::ics($m, 'Call');
        $this->assertStringContainsString('BEGIN:VEVENT', $ics);
        $this->assertStringContainsString('UID:tok@growmiotech.com', $ics);
    }

    public function test_admin_sees_and_cancels_meetings(): void
    {
        Mail::fake();
        $admin = User::create(['name' => 'Admin', 'email' => 'younisofficial2566@gmail.com', 'password' => 'secret-password-1']);
        $m = Meeting::create(['token' => 'tok2', 'starts_at' => now()->addDay(), 'ends_at' => now()->addDay()->addMinutes(15), 'timezone' => 'Asia/Dubai', 'name' => 'Ali Buyer', 'email' => 'ali@example.com']);

        $this->get('/admin/meetings')->assertRedirect();
        $this->actingAs($admin)->get('/admin/meetings')->assertOk()->assertSee('Ali Buyer');
        $this->actingAs($admin)->post("/admin/meetings/{$m->id}/status", ['status' => 'cancelled', 'notify' => 1])->assertRedirect();
        $this->assertSame('cancelled', $m->fresh()->status);
        Mail::assertSent(MeetingCancelled::class, fn ($mail) => $mail->hasTo('ali@example.com'));
    }

    public function test_privacy_policy_page(): void
    {
        $this->get('/privacy-policy')->assertOk()->assertSee('Privacy policy')->assertSee('Privacy Act 1988');
    }
}
