<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::with('uploader');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('type')) {
            if ($request->type === 'image') {
                $query->where('mime_type', 'like', 'image/%');
            } elseif ($request->type === 'video') {
                $query->where('mime_type', 'like', 'video/%');
            }
        }

        $media      = $query->latest()->paginate(18);
        $categories = Media::distinct()->pluck('category');
        $totalSize  = Media::sum('file_size');
        $imageCount = Media::where('mime_type', 'like', 'image/%')->count();
        $videoCount = Media::where('mime_type', 'like', 'video/%')->count();

        return view('media.index', compact(
            'media', 'categories', 'totalSize', 'imageCount', 'videoCount'
        ));
    }

    public function create()
    {
        return view('media.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'      => 'required|string|max:255',
            'category'   => 'required|string',
            'usage_type' => 'nullable|string',
            'description'=> 'nullable|string',
            'files'      => 'required|array|min:1',
            'files.*'    => 'file|mimes:jpg,jpeg,png,gif,webp,mp4,mov,avi,mkv|max:102400',
        ]);

        $uploaded = 0;

        foreach ($request->file('files') as $file) {
            $originalName = $file->getClientOriginalName();
            $fileName     = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $filePath     = $file->storeAs('media', $fileName, 'public');

            Media::create([
                'title'       => count($request->file('files')) === 1
                                    ? $request->title
                                    : pathinfo($originalName, PATHINFO_FILENAME),
                'file_name'   => $originalName,
                'file_path'   => $filePath,
                'file_type'   => str_starts_with($file->getMimeType(), 'image/') ? 'image' : 'video',
                'mime_type'   => $file->getMimeType(),
                'file_size'   => $file->getSize(),
                'category'    => $request->category,
                'usage_type'  => $request->usage_type ?? 'background',
                'description' => $request->description,
                'uploaded_by' => auth()->id(),
            ]);

            $uploaded++;
        }

        return redirect()->route('media.index')
            ->with('success', $uploaded . ' file(s) uploaded successfully!');
    }

    public function show(Media $medium)
    {
        return view('media.show', compact('medium'));
    }

    public function destroy(Media $medium)
    {
        Storage::disk('public')->delete($medium->file_path);
        $medium->delete();
        return redirect()->route('media.index')
            ->with('success', 'Media deleted successfully!');
    }
}