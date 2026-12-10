<?php

namespace App\Http\Controllers;

use App\Models\ConcertSetting;
use App\Models\Guest;
use App\Models\Wish;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InvitationController extends Controller
{
    /**
     * Show dedicated musical concert invitation card for a specific guest.
     */
    public function show(string $slug): Response
    {
        $guest = Guest::where('slug', $slug)->firstOrFail();

        if (is_null($guest->opened_at)) {
            $guest->update(['opened_at' => now()]);
        }

        $settings = ConcertSetting::getAll();
        $wishes = Wish::where('is_approved', true)
            ->latest()
            ->take(20)
            ->get();

        return Inertia::render('Invitation/Show', [
            'guest' => $guest,
            'settings' => $settings,
            'wishes' => $wishes,
            'isPreview' => false,
        ]);
    }

    /**
     * Preview mode for academy organizers / testing.
     */
    public function preview(): Response
    {
        $mockGuest = new Guest([
            'id' => 0,
            'name' => 'Honored Guest & Family',
            'slug' => 'sample-preview',
            'phone' => '+94771234567',
            'custom_greeting' => 'Distinguished Guest & Family',
            'guest_category' => 'VIP Guest',
            'max_guests' => 3,
            'status' => 'pending',
            'attending_count' => 0,
            'special_requests' => null,
        ]);

        $settings = ConcertSetting::getAll();
        $wishes = Wish::where('is_approved', true)
            ->latest()
            ->take(20)
            ->get();

        return Inertia::render('Invitation/Show', [
            'guest' => $mockGuest,
            'settings' => $settings,
            'wishes' => $wishes,
            'isPreview' => true,
        ]);
    }

    /**
     * Render the printable watercolor concert invitation card for physical print and PDF export.
     */
    public function printCard(?string $slug = null): Response
    {
        $guest = $slug ? Guest::where('slug', $slug)->first() : null;
        $settings = ConcertSetting::getAll();
        $invitationUrl = $guest
            ? route('invitation.show', ['slug' => $guest->slug])
            : route('invitation.preview');

        return Inertia::render('Invitation/PrintCard', [
            'settings' => $settings,
            'guest' => $guest,
            'invitationUrl' => $invitationUrl,
            'backUrl' => $guest ? route('invitation.show', ['slug' => $guest->slug]) : route('invitation.preview'),
        ]);
    }

    /**
     * Submit RSVP for the concert.
     */
    public function rsvp(Request $request, string $slug)
    {
        $guest = Guest::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'status' => 'required|in:attending,declined',
            'attending_count' => 'nullable|integer|min:0|max:20',
            'special_requests' => 'nullable|string|max:500',
            'dietary_notes' => 'nullable|string|max:500',
        ]);

        $maxAllowed = max(1, (int)($guest->max_guests ?? 1));
        $attendingCount = $validated['status'] === 'attending'
            ? min($maxAllowed, max(1, (int)($validated['attending_count'] ?? 1)))
            : 0;

        $requestsNote = $validated['special_requests'] ?? $validated['dietary_notes'] ?? null;

        $guest->update([
            'status' => $validated['status'],
            'attending_count' => $attendingCount,
            'special_requests' => $requestsNote,
            'dietary_notes' => $requestsNote,
            'rsvp_at' => now(),
        ]);

        return back()->with('success', 'Thank you! Your concert RSVP has been confirmed.');
    }

    /**
     * Leave an encouraging message or wish for the academy & performers.
     */
    public function wish(Request $request, string $slug)
    {
        $guest = Guest::where('slug', $slug)->first();

        $validated = $request->validate([
            'guest_name' => 'required|string|max:100',
            'message' => 'required|string|max:1000',
        ]);

        Wish::create([
            'guest_id' => $guest?->id,
            'guest_name' => $validated['guest_name'],
            'message' => $validated['message'],
            'is_approved' => true,
        ]);

        return back()->with('success', 'Thank you! Your message of encouragement has been posted to the concert guestbook.');
    }
}
