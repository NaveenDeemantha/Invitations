<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class GuestController extends Controller
{
    /**
     * Display a listing of concert invitees with search, filters & metrics.
     */
    public function index(Request $request): Response
    {
        $query = Guest::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('custom_greeting', 'like', "%{$search}%")
                  ->orWhere('guest_category', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->input('status') !== 'all') {
            $query->where('status', $request->input('status'));
        }

        $guests = $query->latest()->paginate(15)->withQueryString();

        $metrics = [
            'total_guests' => Guest::count(),
            'total_attending_people' => (int)Guest::where('status', 'attending')->sum('attending_count'),
            'attending_count' => Guest::where('status', 'attending')->count(),
            'declined_count' => Guest::where('status', 'declined')->count(),
            'pending_count' => Guest::where('status', 'pending')->count(),
            'opened_count' => Guest::whereNotNull('opened_at')->count(),
        ];

        return Inertia::render('Guests/Index', [
            'guests' => $guests,
            'filters' => $request->only(['search', 'status']),
            'metrics' => $metrics,
        ]);
    }

    /**
     * Store a newly created concert invitee.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'custom_greeting' => 'nullable|string|max:255',
            'guest_category' => 'nullable|string|max:100',
            'max_guests' => 'nullable|integer|min:1|max:20',
            'notes' => 'nullable|string|max:1000',
        ]);

        $validated['max_guests'] = $validated['max_guests'] ?? 2;

        Guest::create($validated);

        return back()->with('success', 'Concert invitation generated successfully!');
    }

    /**
     * Bulk store invitees from multiline input (Name, Phone, Seats, Category).
     */
    public function bulkStore(Request $request)
    {
        $validated = $request->validate([
            'raw_list' => 'required|string',
            'default_max_guests' => 'nullable|integer|min:1|max:10',
        ]);

        $lines = preg_split('/\r\n|\r|\n/', trim($validated['raw_list']));
        $defaultMax = $validated['default_max_guests'] ?? 2;
        $created = 0;

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) {
                continue;
            }

            $parts = array_map('trim', explode(',', $line));
            $name = $parts[0] ?? '';
            $phone = $parts[1] ?? null;
            $maxGuests = isset($parts[2]) && is_numeric($parts[2]) ? (int)$parts[2] : $defaultMax;
            $category = $parts[3] ?? null;

            if (!empty($name)) {
                Guest::create([
                    'name' => $name,
                    'phone' => $phone ?: null,
                    'custom_greeting' => $name,
                    'guest_category' => $category ?: null,
                    'max_guests' => $maxGuests,
                ]);
                $created++;
            }
        }

        return back()->with('success', "{$created} guests added with personal concert invitation links!");
    }

    /**
     * Update the specified invitee.
     */
    public function update(Request $request, Guest $guest)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'custom_greeting' => 'nullable|string|max:255',
            'guest_category' => 'nullable|string|max:100',
            'max_guests' => 'nullable|integer|min:1|max:20',
            'status' => 'required|in:pending,attending,declined',
            'attending_count' => 'nullable|integer|min:0|max:20',
            'special_requests' => 'nullable|string|max:500',
            'dietary_notes' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:1000',
        ]);

        $validated['max_guests'] = $validated['max_guests'] ?? $guest->max_guests ?? 2;

        if ($validated['status'] === 'attending') {
            $count = isset($validated['attending_count']) && $validated['attending_count'] > 0
                ? (int)$validated['attending_count']
                : ($guest->attending_count > 0 ? $guest->attending_count : 1);
            $validated['attending_count'] = min($validated['max_guests'], $count);
        } else {
            $validated['attending_count'] = 0;
        }

        if (isset($validated['special_requests'])) {
            $validated['dietary_notes'] = $validated['special_requests'];
        }

        $guest->update($validated);

        return back()->with('success', 'Guest details updated successfully!');
    }

    /**
     * Remove the specified invitee.
     */
    public function destroy(Guest $guest)
    {
        $guest->delete();

        return back()->with('success', 'Guest deleted successfully.');
    }
}
