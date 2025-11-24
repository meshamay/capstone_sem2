<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AnnouncementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('check.admin');
    }

    /**
     * Display the Announcement Page with Stats and Table.
     */
    public function index(Request $request)
    {
        $now = Carbon::today();

        // 1. Calculate Stats
        $stats = [
            'total' => Announcement::count(),
            'ended' => Announcement::where('end_date', '<', $now)->count(),
            'ongoing' => Announcement::where('status', 'active')
                                     ->where('start_date', '<=', $now)
                                     ->where('end_date', '>=', $now)
                                     ->count(),
        ];

        // 2. Fetch Announcements
        $query = Announcement::query();

        // Optional Search Logic (Server-side)
        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'LIKE', "%{$request->search}%");
        }

        $announcements = $query->latest()->paginate(10);

        // 3. Pass data to the view
        return view('admin.announcements.index', compact('announcements', 'stats'));
    }

    /**
     * Store a new announcement (Standard POST).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            // Validate as a URL string for the image
            'image_path' => 'nullable|url|max:255', 
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        Announcement::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'image_path' => $validated['image_path'] ?? null, // Save the URL
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'status' => 'active',
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.announcements.index')
                         ->with('success', 'Announcement posted successfully!');
    }

    /**
     * Delete announcement (Standard DELETE).
     */
    public function destroy($id)
    {
        $announcement = Announcement::findOrFail($id);
        $announcement->delete();

        return redirect()->route('admin.announcements.index')
                         ->with('success', 'Announcement deleted successfully.');
    }
}