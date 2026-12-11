<?php

namespace Database\Seeders;

use App\Models\ConcertSetting;
use App\Models\Guest;
use App\Models\User;
use App\Models\Wish;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database for Harmonic Grace 2026.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        // Admin User
        User::where('email', 'admin@harmoniousacademy.com')->delete();
        User::updateOrCreate(
            ['email' => 'hello@hoomansdigital.com'],
            [
                'name' => 'Academy Director',
                'password' => Hash::make('password'),
            ]
        );

        // Reset concert settings to Harmonic Grace 2026 defaults
        ConcertSetting::truncate();
        foreach (ConcertSetting::defaults() as $key => $val) {
            ConcertSetting::set($key, $val);
        }

        // Clean and reseed sample concert invitees & audience wishes
        Wish::truncate();
        Guest::truncate();

        Schema::enableForeignKeyConstraints();

        $guest1 = Guest::create([
            'name' => 'Prof. & Mrs. Ananda Wijesekera',
            'slug' => 'prof-ananda-wijesekera',
            'phone' => '+94771234567',
            'custom_greeting' => 'Chief Guest — Prof. & Mrs. Ananda Wijesekera',
            'guest_category' => 'Chief Guest',
            'max_guests' => 2,
            'status' => 'attending',
            'attending_count' => 2,
            'notes' => 'Front row reserved seating',
            'opened_at' => now()->subDays(1),
            'rsvp_at' => now()->subHours(10),
        ]);

        $guest2 = Guest::create([
            'name' => 'Mr. & Mrs. Dilshan Perera',
            'slug' => 'mr-mrs-dilshan-perera',
            'phone' => '+94719876543',
            'custom_greeting' => 'Mr. & Mrs. Dilshan Perera & Family',
            'guest_category' => 'Parent',
            'max_guests' => 4,
            'status' => 'pending',
            'attending_count' => 0,
            'notes' => 'Violin ensemble parent',
            'opened_at' => now()->subHours(3),
        ]);

        $guest3 = Guest::create([
            'name' => 'Ms. Kavindi Jayasuriya',
            'slug' => 'kavindi-jayasuriya',
            'phone' => '+94773344556',
            'custom_greeting' => 'Ms. Kavindi Jayasuriya',
            'guest_category' => 'VIP Guest',
            'max_guests' => 2,
            'status' => 'attending',
            'attending_count' => 2,
            'special_requests' => 'Aisle seating preferred',
            'notes' => 'Guest Choreographer & Alumni',
            'opened_at' => now()->subDays(2),
            'rsvp_at' => now()->subHours(6),
        ]);

        $guest4 = Guest::create([
            'name' => 'Dr. Ruwantha & Family',
            'slug' => 'dr-ruwantha-family',
            'phone' => '+94764455667',
            'custom_greeting' => 'Dr. Ruwantha & Family',
            'guest_category' => 'Patron',
            'max_guests' => 3,
            'status' => 'pending',
            'attending_count' => 0,
            'notes' => 'Academy Arts Patron',
        ]);

        // Sample audience wishes & applause
        Wish::create([
            'guest_id' => $guest1->id,
            'guest_name' => 'Prof. Ananda Wijesekera',
            'message' => 'Warmest congratulations to Harmonious Academy on Harmonic Grace 2026! Looking forward to a truly inspiring afternoon of music, dance, and artistry at Hall De Galle.',
            'is_approved' => true,
        ]);

        Wish::create([
            'guest_id' => $guest3->id,
            'guest_name' => 'Kavindi Jayasuriya',
            'message' => 'Bravo to all the dedicated students and teachers preparing for the big stage! May every note and gesture shine with grace and passion.',
            'is_approved' => true,
        ]);
    }
}
