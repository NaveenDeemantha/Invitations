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
            'academy_name_si' => 'හාමෝනියස් සංගීත, නර්තන හා කලා ඇකඩමිය',
            'concert_title' => 'HARMONIC GRACE 2026',
            'concert_title_si' => 'හාමෝනික් ග්‍රේස් 2026',
            'concert_tagline' => 'Artistry in every note & gesture',
            'concert_tagline_si' => 'සෑම ස්වරයකම සහ චලනයකම කලාත්මක බව',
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
            'whatsapp_template' => "Dear :greeting,\n\n:academy cordially invites you to our annual musical & performing arts showcase:\n\n✨ *:concert*\n_\"Artistry in every note & gesture\"_\n\n📅 Date: Sunday, 27th December 2026\n🕑 Time: :time\n📍 Venue: :venue, Galle\n\nPlease open your personalized digital invitation and confirm your attendance here:\n:link\n\nWe look forward to sharing an unforgettable afternoon of music, dance, and art with you!\n\nWarm regards,\n:academy",
            'whatsapp_template_si' => "හිතවත් :greeting,\n\nහාමෝනියස් සංගීත, නර්තන හා කලා ඇකඩමිය විසින් සංවිධානය කරනු ලබන වාර්ෂික සංගීත හා කලා ප්‍රසංගය සඳහා ඔබට සාදරයෙන් ආරාධනා කරමු.\n\n✨ *:concert*\n_\"සෑම ස්වරයකම සහ චලනයකම කලාත්මක බව\"_\n\n📅 දිනය: 2026 දෙසැම්බර් 27 ඉරිදා\n🕑 වේලාව: පස්වරු 2.00 සිට\n📍 ස්ථානය: හෝල් ඩි ගෝල් (Hall De Galle), ගාල්ල\n\nඔබ වෙනුවෙන්ම වෙන් කළ ඩිජිටල් ආරාධනා පත්‍රය මෙතැනින් විවෘත කර ඔබගේ පැමිණීම තහවුරු කරන්න:\n:link\n\nසංගීතය, නර්තනය සහ කලාවෙන් පිරි මෙම සුන්දර සැන්දෑවට ඔබගේ පැමිණීම ඉමහත් සතුටින් අපේක්ෂා කරමු!\n\nමෙයට,\nහාමෝනියස් සංගීත, නර්තන හා කලා ඇකඩමිය",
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
