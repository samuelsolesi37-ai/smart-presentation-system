<?php

namespace App\Http\Controllers;

use App\Models\BibleBook;
use App\Models\BibleVerse;
use Illuminate\Http\Request;

class BibleController extends Controller
{
    public function index()
    {
        $oldTestament = BibleBook::where('testament', 'Old')->orderBy('book_order')->get();
        $newTestament = BibleBook::where('testament', 'New')->orderBy('book_order')->get();
        return view('bible.index', compact('oldTestament', 'newTestament'));
    }

    public function chapters(Request $request, $bookId)
    {
        $book = BibleBook::findOrFail($bookId);
        $version = $request->version ?? 'KJV';
        $chapters = BibleVerse::where('bible_book_id', $bookId)
            ->where('version', $version)
            ->distinct()
            ->orderBy('chapter')
            ->pluck('chapter');
        return view('bible.chapters', compact('book', 'chapters', 'version'));
    }

    public function verses(Request $request, $bookId, $chapter)
    {
        $book = BibleBook::findOrFail($bookId);
        $version = $request->version ?? 'KJV';
        $verses = BibleVerse::where('bible_book_id', $bookId)
            ->where('chapter', $chapter)
            ->where('version', $version)
            ->orderBy('verse')
            ->get();
        return view('bible.verses', compact('book', 'chapter', 'verses', 'version'));
    }

    public function search(Request $request)
    {
        $keyword = $request->keyword ?? '';
        $version = $request->version ?? 'KJV';
        $verses = collect();

        if ($keyword) {
            $verses = BibleVerse::with('book')
                ->where('content', 'like', '%' . $keyword . '%')
                ->where('version', $version)
                ->paginate(20);
        }

        return view('bible.search', compact('verses', 'keyword', 'version'));
    }
}