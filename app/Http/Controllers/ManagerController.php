<?php

namespace App\Http\Controllers;

use App\Models\BibleBook;
use App\Models\Hymn;
use App\Models\Media;
use App\Models\Playlist;
use App\Models\PlaylistItem;
use App\Models\LiveDisplay;
use Illuminate\Http\Request;

class ManagerController extends Controller
{
    public function index()
    {
        $bibleBooks    = BibleBook::orderBy('book_order')->get();
        $hymns         = Hymn::orderBy('title')->get();
        $media         = Media::where('mime_type', 'like', 'image/%')->get();
        $playlists     = Playlist::with('items')->latest()->get();
        $announcements = \App\Models\Announcement::latest()->get();
        $liveDisplay   = LiveDisplay::current();

        return view('manager.index', compact(
            'bibleBooks', 'hymns', 'media', 'playlists',
            'announcements', 'liveDisplay'
        ));
    }

    public function createHymn()
    {
        return view('manager.hymns.create');
    }

    public function storeHymn(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'author'   => 'nullable|string|max:255',
            'category' => 'required|string|max:100',
        ]);

        Hymn::create($request->all());

        return redirect()->route('manager.index')
            ->with('success', 'Hymn added successfully!');
    }

    public function editHymn(Hymn $hymn)
    {
        return view('manager.hymns.edit', compact('hymn'));
    }

    public function updateHymn(Request $request, Hymn $hymn)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'author'   => 'nullable|string|max:255',
            'category' => 'required|string|max:100',
        ]);

        $hymn->update($request->all());

        return redirect()->route('manager.index')
            ->with('success', 'Hymn updated successfully!');
    }

    public function destroyHymn(Hymn $hymn)
    {
        $hymn->delete();
        return redirect()->route('manager.index')
            ->with('success', 'Hymn deleted!');
    }

    public function createPlaylist()
    {
        return view('manager.playlist.create');
    }

    public function storePlaylist(Request $request)
    {
        $request->validate([
            'title'  => 'required|string|max:255',
            'status' => 'required|in:draft,active,archived',
        ]);

        $playlist = Playlist::create([
            'title'        => $request->title,
            'description'  => $request->description,
            'service_date' => $request->service_date,
            'status'       => $request->status,
            'created_by'   => auth()->id(),
        ]);

        if ($request->filled('items')) {
            $items = json_decode($request->items, true);
            foreach ($items as $index => $item) {
                PlaylistItem::create([
                    'playlist_id'    => $playlist->id,
                    'item_type'      => $item['type'],
                    'item_title'     => $item['title'],
                    'item_content'   => $item['content'] ?? null,
                    'item_reference' => $item['reference'] ?? null,
                    'item_label'     => $item['label'] ?? null,
                    'item_source_id' => $item['source_id'] ?? null,
                    'order_position' => $index,
                ]);
            }
        }

        return redirect()->route('manager.index')
            ->with('success', 'Playlist created successfully!');
    }
    public function createAnnouncement()
    {
        return view('manager.announcements.create');
    }

    public function storeAnnouncement(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            'category'=> 'required|string',
            'text_size'  => 'required|string',
            'bg_color'   => 'required|string',
            'text_color' => 'required|string',
        ]);

        \App\Models\Announcement::create([
            'title'      => $request->title,
            'content'    => $request->content,
            'category'   => $request->category,
            'text_size'  => $request->text_size,
            'bg_color'   => $request->bg_color,
            'text_color' => $request->text_color,
            'is_active'  => true,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('manager.index')
            ->with('success', 'Announcement created successfully!');
    }
}