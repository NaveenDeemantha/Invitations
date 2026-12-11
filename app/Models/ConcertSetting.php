<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConcertSetting extends Model
{
    use HasFactory;

    protected $table = 'concert_settings';

    protected $fillable = [
        'key',
        'value',
    ];

    public static function get(string $key, mixed $default = null): mixed
    {
        $setting = static::where('key', $key)->first();
        if (!$setting || $setting->value === null) {
            return $default;
        }

        $decoded = json_decode($setting->value, true);
        return (json_last_error() === JSON_ERROR_NONE) ? $decoded : $setting->value;
    }

    public static function set(string $key, mixed $value): void
    {
        $encoded = is_array($value) || is_object($value) ? json_encode($value) : (string)$value;
        static::updateOrCreate(['key' => $key], ['value' => $encoded]);
    }

    public static function defaults(): array
    {
        return [
            'academy_name' => 'Harmonious Academy of Music, Dance & Art',
            'concert_title' => 'HARMONIC GRACE 2026',
            'concert_tagline' => 'Artistry in every note & gesture',
            'concert_date' => '2026-12-27 14:00:00',
            'concert_time' => '2.00 P.M ONWARDS',
            'venue_name' => 'Hall De Galle',
            'venue_address' => 'Galle, Sri Lanka',
            'venue_map_url' => 'https://maps.google.com/?q=Hall+De+Galle+Galle+Sri+Lanka',
            'rsvp_phone' => '+94 77 123 4567',
            'rsvp_contact_name' => 'Academy Secretariat',
            'rsvp_deadline' => '20th December 2026',
            'about_concert' => 'Harmonious Academy of Music, Dance & Art warmly welcomes you to an enchanting afternoon celebrating classical and contemporary music, expressive dance, and fine artistry. Join us at Hall De Galle as our gifted students and faculty take the stage.',
            'music_url' => '/music/concert.mp3',
            'events' => [
                [
                    'name' => 'DOORS OPEN & GUEST RECEPTION',
                    'date' => '27th December 2026',
                    'time' => '1:30 PM',
                    'venue' => 'Hall De Galle Foyer',
                    'dress_code' => 'Smart Formal / Cultural Attire',
                    'tag' => 'Arrival & Seating',
                    'icon' => 'reception',
                ],
                [
                    'name' => 'OPENING OVERTURE & MUSICAL RECITAL',
                    'date' => '27th December 2026',
                    'time' => '2:00 PM',
                    'venue' => 'Main Auditorium, Hall De Galle',
                    'dress_code' => 'Piano, Violin, Vocal & Classical Ensembles',
                    'tag' => 'Act I · Music',
                    'icon' => 'music',
                ],
                [
                    'name' => 'RHYTHM & GESTURE: DANCE SHOWCASE',
                    'date' => '27th December 2026',
                    'time' => '3:30 PM',
                    'venue' => 'Main Auditorium, Hall De Galle',
                    'dress_code' => 'Traditional & Contemporary Choreography',
                    'tag' => 'Act II · Dance',
                    'icon' => 'dance',
                ],
                [
                    'name' => 'GRAND FINALE & APPRECIATION',
                    'date' => '27th December 2026',
                    'time' => '5:00 PM',
                    'venue' => 'Main Auditorium, Hall De Galle',
                    'dress_code' => 'Academy Orchestra, Choir & Curtain Call',
                    'tag' => 'Finale',
                    'icon' => 'finale',
                ],
            ],
            'whatsapp_template' => "Dear :greeting,\n\nWith great pleasure, *:academy* cordially invites you to our annual showcase of music, dance, and the performing arts.\n\n*:concert*\n_\":tagline\"_\n\n*Event Details*\nDate: :date\nTime: :time (Doors open at 1.30 P.M.)\nVenue: :venue, :address\n\n*Personal Digital Invitation & RSVP*\nPlease open your personalized invitation below to view venue directions, confirm your attendance, and share a note with the academy:\n:link\n\nYour gracious presence will be a wonderful encouragement to our students, performers, and faculty. We look forward to welcoming you.\n\nWarm regards,\n*:academy*",
        ];
    }

    public static function getAll(): array
    {
        $defaults = static::defaults();
        $stored = static::pluck('value', 'key')->toArray();

        foreach ($stored as $k => $v) {
            $decoded = json_decode($v, true);
            $stored[$k] = (json_last_error() === JSON_ERROR_NONE) ? $decoded : $v;
        }

        return array_merge($defaults, $stored);
    }
}
