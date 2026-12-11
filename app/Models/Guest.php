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
        return url("/HAMDA/{$this->slug}");
    }

    public function getWhatsappUrlAttribute(): string
    {
        $phone = preg_replace('/[^0-9]/', '', (string)$this->phone);
        $settings = ConcertSetting::getAll();
        $greeting = $this->custom_greeting ?: $this->name;

        $template = $settings['whatsapp_template'] ?? ConcertSetting::defaults()['whatsapp_template'];
        $link = url("/HAMDA/{$this->slug}");

        $formattedDate = 'Sunday, 27th December 2026';
        if (!empty($settings['concert_date'])) {
            try {
                $formattedDate = \Carbon\Carbon::parse($settings['concert_date'])->format('l, jS F Y');
            } catch (\Throwable) {
                $formattedDate = 'Sunday, 27th December 2026';
            }
        }

        $message = str_replace(
            [':greeting', ':name', ':academy', ':concert', ':tagline', ':date', ':time', ':venue', ':address', ':link'],
            [
                $greeting,
                $this->name,
                $settings['academy_name'] ?? 'Harmonious Academy of Music, Dance & Art',
                $settings['concert_title'] ?? 'HARMONIC GRACE 2026',
                $settings['concert_tagline'] ?? 'Artistry in every note & gesture',
                $formattedDate,
                $settings['concert_time'] ?? '2.00 P.M ONWARDS',
                $settings['venue_name'] ?? 'Hall De Galle',
                $settings['venue_address'] ?? 'Galle, Sri Lanka',
                $link,
            ],
            $template
        );

        $encoded = rawurlencode($message);

        return $phone ? "https://wa.me/{$phone}?text={$encoded}" : "https://wa.me/?text={$encoded}";
    }
}
