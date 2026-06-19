<?php

namespace App\Http\Controllers;

use App\Models\BibleBook;
use App\Models\BibleVerse;
use App\Models\Hymn;
use App\Models\Media;
use App\Models\LiveDisplay;
use Illuminate\Http\Request;

class PresentationController extends Controller
{
    public function index()
    {
        $bibleBooks  = BibleBook::orderBy('book_order')->get();
        $hymns       = Hymn::orderBy('title')->get();
        $media       = Media::where('mime_type', 'like', 'image/%')->get();
        $liveDisplay = LiveDisplay::current();

        return view('presentation.index', compact(
            'bibleBooks', 'hymns', 'media', 'liveDisplay'
        ));
    }

    public function display()
    {
        $liveDisplay = LiveDisplay::current();
        return view('presentation.display', compact('liveDisplay'));
    }

    public function getState()
    {
        $liveDisplay = LiveDisplay::current();
        $data        = $liveDisplay->toArray();

        if ($liveDisplay->content_type === 'announcement') {
            $announcement = \App\Models\Announcement::where(
                'content', $liveDisplay->content_main
            )->first();
            if ($announcement) {
                $data['bg_color']   = $announcement->bg_color;
                $data['text_color'] = $announcement->text_color;
            }
        }

        return response()->json($data);
    }

    public function sendToDisplay(Request $request)
    {
        $request->validate([
            'content_type'       => 'required|in:bible,hymn,media,announcement,blank',
            'content_main'       => 'nullable|string',
            'content_reference'  => 'nullable|string',
            'content_label'      => 'nullable|string',
            'media_background_id'=> 'nullable|integer',
        ]);

        $live = LiveDisplay::current();
        $live->update([
            'content_type'        => $request->content_type,
            'content_main'        => $request->content_main,
            'content_reference'   => $request->content_reference,
            'content_label'       => $request->content_label,
            'media_background_id' => $request->media_background_id,
            'is_live'             => true,
        ]);

        return response()->json(['success' => true, 'display' => $live]);
    }

    public function clearDisplay()
    {
        $live = LiveDisplay::current();
        $live->update([
            'content_type'        => 'blank',
            'content_main'        => null,
            'content_reference'   => null,
            'content_label'       => null,
            'media_background_id' => null,
        ]);

        return response()->json(['success' => true]);
    }

    public function updateHeadline(Request $request)
    {
        $live = LiveDisplay::current();
        $live->update([
            'headline'         => $request->headline,
            'headline_visible' => $request->headline_visible ?? false,
            'headline_color'   => $request->headline_color ?? '#ffffff',
            'headline_bg'      => $request->headline_bg ?? 'rgba(0,0,0,0.6)',
        ]);

        return response()->json(['success' => true, 'display' => $live]);
    }

    public function updateBackground(Request $request)
    {
        $live = LiveDisplay::current();
        $live->update([
            'media_background_id' => $request->media_background_id,
        ]);

        return response()->json(['success' => true, 'display' => $live]);
    }

    public function getVerses(Request $request)
    {
        $verses = BibleVerse::with('book')
            ->where('bible_book_id', $request->book_id)
            ->where('chapter', $request->chapter)
            ->where('version', $request->version ?? 'KJV')
            ->orderBy('verse')
            ->get()
            ->map(fn($v) => [
                'id'        => $v->id,
                'verse'     => $v->verse,
                'content'   => $v->content,
                'reference' => $v->book->name . ' ' . $v->chapter . ':' . $v->verse,
            ]);

        return response()->json($verses);
    }

    public function getChapters(Request $request)
    {
        $chapters = BibleVerse::where('bible_book_id', $request->book_id)
            ->where('version', $request->version ?? 'KJV')
            ->distinct()
            ->orderBy('chapter')
            ->pluck('chapter');

        return response()->json($chapters);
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