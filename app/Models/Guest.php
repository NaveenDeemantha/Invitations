<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'phone',
        'custom_greeting',
        'guest_category',
        'max_guests',
        'status',
        'attending_count',
        'dietary_notes',
        'special_requests',
        'notes',
        'opened_at',
        'rsvp_at',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'rsvp_at' => 'datetime',
        'max_guests' => 'integer',
        'attending_count' => 'integer',
    ];

    protected $appends = [
        'invitation_url',
        'whatsapp_url',
        'whatsapp_url_si',
    ];

    protected static function booted(): void
    {
        static::creating(function (Guest $guest) {
            if (empty($guest->slug)) {
                $baseSlug = Str::slug($guest->name);
                $uniquePart = strtolower(Str::random(6));
                $slug = $baseSlug ? "{$baseSlug}-{$uniquePart}" : "guest-{$uniquePart}";
                while (static::where('slug', $slug)->exists()) {
                    $uniquePart = strtolower(Str::random(6));
                    $slug = $baseSlug ? "{$baseSlug}-{$uniquePart}" : "guest-{$uniquePart}";
                }
                $guest->slug = $slug;
            }
        });
    }

    public function wishes(): HasMany
    {
        return $this->hasMany(Wish::class);
    }

    public function getInvitationUrlAttribute(): string
    {
        return url("/invite/{$this->slug}");
    }

    public function getWhatsappUrlAttribute(): string
    {
        $phone = preg_replace('/[^0-9]/', '', (string)$this->phone);
        $settings = ConcertSetting::getAll();
        $greeting = $this->custom_greeting ?: $this->name;

        $template = $settings['whatsapp_template'] ?? ConcertSetting::defaults()['whatsapp_template'];
        $link = url("/invite/{$this->slug}?lang=en");

        $message = str_replace(
            [':greeting', ':name', ':academy', ':concert', ':date', ':time', ':venue', ':link'],
            [
                $greeting,
                $this->name,
                $settings['academy_name'] ?? 'Harmonious Academy of Music, Dance & Art',
                $settings['concert_title'] ?? 'HARMONIC GRACE 2026',
                '27th December 2026',
                $settings['concert_time'] ?? '2.00 P.M ONWARDS',
                $settings['venue_name'] ?? 'Hall De Galle',
                $link,
            ],
            $template
        );

        $encoded = urlencode($message);

        return $phone ? "https://wa.me/{$phone}?text={$encoded}" : "https://wa.me/?text={$encoded}";
    }

    public function getWhatsappUrlSiAttribute(): string
    {
        $phone = preg_replace('/[^0-9]/', '', (string)$this->phone);
        $settings = ConcertSetting::getAll();
        $greeting = $this->custom_greeting ?: $this->name;

        $template = $settings['whatsapp_template_si'] ?? ConcertSetting::defaults()['whatsapp_template_si'];
        $link = url("/invite/{$this->slug}?lang=si");

        $message = str_replace(
            [':greeting', ':name', ':academy', ':concert', ':date', ':time', ':venue', ':link'],
            [
                $greeting,
                $this->name,
                $settings['academy_name_si'] ?? 'හාමෝනියස් සංගීත, නර්තන හා කලා ඇකඩමිය',
                $settings['concert_title_si'] ?? 'හාමෝනික් ග්‍රේස් 2026',
                '2026 දෙසැම්බර් 27',
                $settings['concert_time'] ?? 'පස්වරු 2.00 සිට',
                $settings['venue_name'] ?? 'Hall De Galle',
                $link,
            ],
            $template
        );

        $encoded = urlencode($message);

        return $phone ? "https://wa.me/{$phone}?text={$encoded}" : "https://wa.me/?text={$encoded}";
    }
}
