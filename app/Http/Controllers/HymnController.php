<?php

namespace App\Http\Controllers;

use App\Models\Hymn;
use Illuminate\Http\Request;

class HymnController extends Controller
{
    public function index(Request $request)
    {
        $query = Hymn::query();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('author', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $hymns      = $query->orderBy('title')->paginate(15);
        $categories = Hymn::distinct()->pluck('category');

        return view('hymns.index', compact('hymns', 'categories'));
    }

    public function create()
    {
        return view('hymns.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'author'   => 'nullable|string|max:255',
            'category' => 'required|string|max:100',
        ]);

        Hymn::create($request->all());

        return redirect()->route('hymns.index')
            ->with('success', 'Hymn added successfully!');
    }

    public function show(Hymn $hymn)
    {
        return view('hymns.show', compact('hymn'));
    }

    public function edit(Hymn $hymn)
    {
        return view('hymns.edit', compact('hymn'));
    }

    public function update(Request $request, Hymn $hymn)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'author'   => 'nullable|string|max:255',
            'category' => 'required|string|max:100',
        ]);

        $hymn->update($request->all());

        return redirect()->route('hymns.index')
            ->with('success', 'Hymn updated successfully!');
    }

    public function destroy(Hymn $hymn)
    {
        $hymn->delete();
        return redirect()->route('hymns.index')
            ->with('success', 'Hymn deleted successfully!');
    }
}