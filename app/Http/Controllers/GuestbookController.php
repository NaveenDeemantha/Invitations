<?php

namespace App\Http\Controllers;

use App\Models\Wish;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class GuestbookController extends Controller
{
    /**
     * Display all private concert guestbook messages and feedbacks.
     */
    public function index(Request $request): Response
    {
        $query = Wish::with('guest:id,name,guest_category,slug');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('guest_name', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $wishes = $query->latest()->paginate(16)->withQueryString();

        $metrics = [
            'total_notes' => Wish::count(),
            'today_count' => Wish::whereDate('created_at', today())->count(),
            'unique_senders' => Wish::distinct('guest_name')->count('guest_name'),
        ];

        return Inertia::render('Guestbook/Index', [
            'wishes' => $wishes,
            'filters' => $request->only(['search']),
            'metrics' => $metrics,
            'generalUrl' => route('invitation.general'),
        ]);
    }

    /**
     * Export all concert guestbook feedbacks to UTF-8 CSV.
     */
    public function export()
    {
        $wishes = Wish::with('guest:id,name,guest_category')->latest()->get();
        $filename = 'harmonic-grace-2026-guestbook.csv';

        return response()->streamDownload(function () use ($wishes) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Date', 'Guest Name', 'Category', 'Source', 'Feedback / Message']);

            foreach ($wishes as $w) {
                fputcsv($out, [
                    $w->created_at ? $w->created_at->format('Y-m-d H:i') : '',
                    $w->guest_name,
                    $w->guest?->guest_category ?? 'General',
                    $w->guest ? 'Personal Invite' : 'General /HAMDA',
                    $w->message,
                ]);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Delete a feedback/wish entry.
     */
    public function destroy(Wish $wish)
    {
        $wish->delete();

        return back()->with('success', 'Guestbook entry deleted.');
    }
}
