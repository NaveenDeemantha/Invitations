<?php

namespace Tests\Feature;

use App\Models\ConcertSetting;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvitationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (ConcertSetting::defaults() as $k => $v) {
            ConcertSetting::set($k, $v);
        }
    }

    public function test_home_page_shows_hoomans_digital_company_site(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Hoomans Digital');
    }

    public function test_general_hamda_invitation_pages_are_accessible(): void
    {
        $this->get('/HAMDA')->assertStatus(200);
        $this->get('/hamda')->assertStatus(200);
        $this->get('/HAMDA/print')->assertStatus(200);
        $this->get('/invite')->assertRedirect('/HAMDA');
    }

    public function test_guest_invitation_works_under_hamda_path(): void
    {
        $guest = Guest::create([
            'name' => 'Prof. Ananda Wijesekera',
            'slug' => 'prof-ananda-hamda',
            'guest_category' => 'Chief Guest',
            'max_guests' => 2,
        ]);

        $this->get("/HAMDA/{$guest->slug}")->assertStatus(200);
        $this->get("/HAMDA/{$guest->slug}/print")->assertStatus(200);
        $this->assertStringEndsWith("/HAMDA/{$guest->slug}", $guest->invitation_url);
    }

    public function test_preview_page_is_accessible(): void
    {
        $response = $this->get('/preview');
        $response->assertStatus(200);
    }

    public function test_print_card_page_is_accessible(): void
    {
        $response = $this->get('/print/card');
        $response->assertStatus(200);
    }

    public function test_guest_specific_print_card_page_is_accessible(): void
    {
        $guest = Guest::create([
            'name' => 'Prof. Ananda Wijesekera',
            'slug' => 'prof-ananda',
            'guest_category' => 'Chief Guest',
            'max_guests' => 2,
        ]);

        $response = $this->get("/invite/{$guest->slug}/print");
        $response->assertStatus(200);
    }

    public function test_guest_invitation_page_can_be_viewed(): void
    {
        $guest = Guest::create([
            'name' => 'Mr. & Mrs. Dilshan Perera',
            'slug' => 'dilshan-perera',
            'custom_greeting' => 'Mr. & Mrs. Dilshan Perera & Family',
            'guest_category' => 'Parent',
            'max_guests' => 4,
        ]);

        $response = $this->get("/invite/{$guest->slug}");
        $response->assertStatus(200);

        $this->assertNotNull($guest->fresh()->opened_at);
    }

    public function test_guest_can_submit_rsvp(): void
    {
        $guest = Guest::create([
            'name' => 'Ms. Kavindi Jayasuriya',
            'slug' => 'kavindi-j',
            'max_guests' => 3,
            'status' => 'pending',
        ]);

        $response = $this->post("/invite/{$guest->slug}/rsvp", [
            'status' => 'attending',
            'attending_count' => 2,
            'special_requests' => 'Aisle seating preferred',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertEquals('attending', $guest->fresh()->status);
        $this->assertEquals(2, $guest->fresh()->attending_count);
        $this->assertEquals('Aisle seating preferred', $guest->fresh()->special_requests);
        $this->assertNotNull($guest->fresh()->rsvp_at);
    }

    public function test_guest_can_leave_concert_wish(): void
    {
        $guest = Guest::create([
            'name' => 'Dr. Ruwantha',
            'slug' => 'dr-ruwantha',
        ]);

        $response = $this->post("/invite/{$guest->slug}/wish", [
            'guest_name' => 'Dr. Ruwantha',
            'message' => 'Bravo to Harmonious Academy for Harmonic Grace 2026!',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('wishes', [
            'guest_name' => 'Dr. Ruwantha',
            'message' => 'Bravo to Harmonious Academy for Harmonic Grace 2026!',
        ]);
    }

    public function test_admin_dashboard_requires_auth(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_admin_can_access_dashboard_guests_and_settings(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')->assertStatus(200);
        $this->actingAs($user)->get('/guests')->assertStatus(200);
        $this->actingAs($user)->get('/settings')->assertStatus(200);
    }

    public function test_authenticated_admin_can_update_concert_settings(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/settings', [
            'academy_name' => 'Harmonious Academy of Music, Dance & Art',
            'concert_title' => 'HARMONIC GRACE 2026',
            'concert_tagline' => 'Artistry in every note & gesture',
            'concert_date' => '2026-12-27 14:00:00',
            'concert_time' => '2.00 P.M ONWARDS',
            'venue_name' => 'Hall De Galle',
            'venue_address' => 'Galle, Sri Lanka',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertEquals('Hall De Galle', ConcertSetting::get('venue_name'));
    }
}
