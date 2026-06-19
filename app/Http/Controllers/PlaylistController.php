<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use App\Models\PlaylistItem;
use App\Models\BibleBook;
use App\Models\BibleVerse;
use App\Models\Hymn;
use App\Models\Media;
use App\Models\LiveDisplay;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    public function index()
    {
        $playlists = Playlist::with(['creator', 'items'])
            ->latest()
            ->paginate(12);

        return view('playlist.index', compact('playlists'));
    }

    public function create()
    {
        $bibleBooks = BibleBook::orderBy('book_order')->get();
        $hymns      = Hymn::orderBy('title')->get();
        $media      = Media::where('mime_type', 'like', 'image/%')->get();

        return view('playlist.create', compact('bibleBooks', 'hymns', 'media'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'service_date' => 'nullable|date',
            'status'       => 'required|in:draft,active,archived',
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

        return redirect()->route('playlist.index')
            ->with('success', 'Playlist created successfully!');
    }

    public function show(Playlist $playlist)
    {
        $playlist->load('items');
        return view('playlist.show', compact('playlist'));
    }

    public function destroy(Playlist $playlist)
    {
        $playlist->delete();
        return redirect()->route('playlist.index')
            ->with('success', 'Playlist deleted successfully!');
    }

    public function reorder(Request $request, Playlist $playlist)
    {
        foreach ($request->items as $index => $itemId) {
            PlaylistItem::where('id', $itemId)
                ->where('playlist_id', $playlist->id)
                ->update(['order_position' => $index]);
        }
        return response()->json(['success' => true]);
    }

    public function removeItem(Playlist $playlist, PlaylistItem $item)
    {
        $item->delete();
        return response()->json(['success' => true]);
    }

    public function sendItem(Request $request)
    {
        $live = LiveDisplay::current();
        $live->update([
            'content_type'      => $request->item_type,
            'content_main'      => $request->item_content,
            'content_reference' => $request->item_reference,
            'content_label'     => $request->item_label,
            'is_live'           => true,
        ]);

        return response()->json(['success' => true]);
    }

    public function getHymnSections(Hymn $hymn)
    {
        $sections = [];
        foreach ($hymn->sections as $label => $content) {
            $sections[] = ['label' => $label, 'content' => $content];
        }
        return response()->json($sections);
    }
}