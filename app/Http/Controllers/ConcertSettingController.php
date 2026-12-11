<?php

namespace App\Http\Controllers;

use App\Models\ConcertSetting;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ConcertSettingController extends Controller
{
    /**
     * Show the concert settings editor.
     */
    public function index(): Response
    {
        return Inertia::render('Settings/Index', [
            'settings' => ConcertSetting::getAll(),
        ]);
    }

    /**
     * Save updated concert settings.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'academy_name' => 'required|string|max:200',
            'concert_title' => 'required|string|max:150',
            'concert_tagline' => 'nullable|string|max:250',
            'concert_date' => 'required|string|max:100',
            'concert_time' => 'required|string|max:100',
            'venue_name' => 'required|string|max:200',
            'venue_address' => 'nullable|string|max:500',
            'venue_map_url' => 'nullable|string|max:500',
            'rsvp_phone' => 'nullable|string|max:50',
            'rsvp_contact_name' => 'nullable|string|max:150',
            'rsvp_deadline' => 'nullable|string|max:100',
            'about_concert' => 'nullable|string|max:2000',
            'music_url' => 'nullable|string|max:500',
            'whatsapp_template' => 'nullable|string|max:3000',
            'events' => 'nullable|array',
            'events.*.name' => 'nullable|string|max:120',
            'events.*.date' => 'nullable|string|max:60',
            'events.*.time' => 'nullable|string|max:60',
            'events.*.venue' => 'nullable|string|max:120',
            'events.*.dress_code' => 'nullable|string|max:150',
            'events.*.tag' => 'nullable|string|max:60',
            'events.*.icon' => 'nullable|string|max:30',
        ]);

        foreach ($validated as $key => $value) {
            ConcertSetting::set($key, $value ?? '');
        }

        return back()->with('success', 'Concert details and WhatsApp template updated successfully!');
    }

    /**
     * Upload a custom MP3/M4A/WAV/OGG background concert track directly to public/music.
     */
    public function uploadMusic(Request $request)
    {
        $request->validate([
            'music_file' => 'required|file|mimes:mp3,wav,m4a,aac,ogg,mp4|max:20480',
        ]);

        $musicDir = public_path('music');
        if (!is_dir($musicDir)) {
            mkdir($musicDir, 0755, true);
        }

        // Remove any previous custom uploaded tracks to keep storage clean
        foreach (glob($musicDir . DIRECTORY_SEPARATOR . 'concert-custom-*') ?: [] as $oldFile) {
            @unlink($oldFile);
        }

        $file = $request->file('music_file');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'mp3');
        $filename = 'concert-custom-' . time() . '.' . $ext;
        $file->move($musicDir, $filename);

        $publicPath = '/music/' . $filename;
        ConcertSetting::set('music_url', $publicPath);

        return back()->with('success', 'New concert music track uploaded and activated!');
    }

    /**
     * Remove custom uploaded track and switch back to the built-in classical concert theme.
     */
    public function resetMusic()
    {
        $musicDir = public_path('music');
        foreach (glob($musicDir . DIRECTORY_SEPARATOR . 'concert-custom-*') ?: [] as $oldFile) {
            @unlink($oldFile);
        }

        ConcertSetting::set('music_url', '');

        return back()->with('success', 'Restored the built-in classical chamber music track.');
    }
}
