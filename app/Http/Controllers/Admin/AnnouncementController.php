<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $announcements = Announcement::latest()->paginate(10);
        $totalAnnouncements = Announcement::count();
        $ongoingCount = Announcement::ongoing()->count();
        $endedCount = Announcement::ended()->count();

        return view('admin.announcements.index', compact(
            'announcements',
            'totalAnnouncements',
            'ongoingCount',
            'endedCount'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // This is fine if you have a separate create view
        return view('admin.announcements.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'in:active,inactive',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'image' => 'nullable|image|max:2048',
            'priority' => 'nullable|integer|min:0',
        ]);

        // Default status to 'active' when not provided by the form
        $validated['status'] = $validated['status'] ?? 'active';

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('announcements', 'public');
        }

        $validated['created_by'] = auth()->id(); // This line now targets the new column

        $announcement = Announcement::create($validated);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Announcement $announcement)
    {
        // Redirect to index since we are using a modal for viewing details
        return redirect()->route('admin.announcements.index');
    }

    /**
     * Show the form for editing the specified resource.
     * FIX: Redirects to the index page because editing is handled by a modal there.
     * NOTE: The actual edit button in the index view must now call a JavaScript function,
     * not this route directly.
     */
    public function edit(Announcement $announcement)
    {
        // 🚀 FIX: Prevent the "View [admin.announcements.edit] not found." error.
        // Since you are using a modal on the index page, we redirect back to the index.
        // The modal logic must be handled client-side (JavaScript).
        return redirect()->route('admin.announcements.index')->with('edit_id', $announcement->id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Announcement $announcement)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'in:active,inactive',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'image' => 'nullable|image|max:2048',
            'priority' => 'nullable|integer|min:0',
        ]);

        // Preserve existing status or default to 'active' if not provided
        $validated['status'] = $validated['status'] ?? $announcement->status ?? 'active';

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($announcement->image) {
                Storage::disk('public')->delete($announcement->image);
            }
            $validated['image'] = $request->file('image')->store('announcements', 'public');
        }

        $announcement->update($validated);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Announcement $announcement)
    {
        // Delete image if exists
        if ($announcement->image) {
            Storage::disk('public')->delete($announcement->image);
        }

        $announcement->delete();

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement deleted successfully.');
    }
}