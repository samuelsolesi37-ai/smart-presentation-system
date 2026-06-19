<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\LiveDisplay;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::latest()->paginate(15);
        return view('announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('announcements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'      => 'required|string|max:255',
            'content'    => 'required|string',
            'category'   => 'required|string',
            'text_size'  => 'required|in:small,medium,large,xlarge',
            'bg_color'   => 'required|string',
            'text_color' => 'required|string',
        ]);

        Announcement::create([
            'title'      => $request->title,
            'content'    => $request->content,
            'category'   => $request->category,
            'text_size'  => $request->text_size,
            'bg_color'   => $request->bg_color,
            'text_color' => $request->text_color,
            'is_active'  => true,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement created successfully!');
    }

    public function edit(Announcement $announcement)
    {
        return view('announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $request->validate([
            'title'      => 'required|string|max:255',
            'content'    => 'required|string',
            'category'   => 'required|string',
            'text_size'  => 'required|in:small,medium,large,xlarge',
            'bg_color'   => 'required|string',
            'text_color' => 'required|string',
        ]);

        $announcement->update($request->all());

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement updated successfully!');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();
        return redirect()->route('announcements.index')
            ->with('success', 'Announcement deleted successfully!');
    }

    public function display(Announcement $announcement)
    {
        $live = LiveDisplay::current();
        $live->update([
            'content_type'      => 'announcement',
            'content_main'      => $announcement->content,
            'content_reference' => $announcement->title,
            'content_label'     => $announcement->category,
            'is_live'           => true,
        ]);

        return response()->json(['success' => true]);
    }
}