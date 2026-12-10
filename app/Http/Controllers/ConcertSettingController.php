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
            'academy_name_si' => 'nullable|string|max:250',
            'concert_title' => 'required|string|max:150',
            'concert_title_si' => 'nullable|string|max:200',
            'concert_tagline' => 'nullable|string|max:250',
            'concert_tagline_si' => 'nullable|string|max:250',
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
            'whatsapp_template_si' => 'nullable|string|max:3000',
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
            ConcertSetting::set($key, $value);
        }

        return back()->with('success', 'Concert details, programme schedule, and templates updated successfully!');
    }
}
