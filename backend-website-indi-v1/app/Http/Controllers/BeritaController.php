<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    /**
     * Display a listing of berita.
     */
    public function index(Request $request): View
    {
        $query = Berita::with('author');

        // Search filter
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Publication status filter
        if ($request->filled('published')) {
            if ($request->published === 'yes') {
                $query->published();
            } elseif ($request->published === 'no') {
                $query->whereNull('published_at');
            }
        }

        $berita = $query->orderBy('created_at', 'desc')->paginate(25);

        return view('admin.berita.index', compact('berita'));
    }

    /**
     * Show the form for creating a new berita.
     */
    public function create(): View
    {
        return view('admin.berita.create');
    }

    /**
     * Store a newly created berita.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|max:255',
            'slug' => 'required|unique:berita,slug|max:255',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'published_at' => 'nullable|date',
        ]);

        $data = $request->except('image');
        $data['author_id'] = auth()->id();

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('berita', 'public');
        }

        Berita::create($data);

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita created successfully');
    }

    /**
     * Show the form for editing berita.
     */
    public function edit(Berita $berita): View
    {
        return view('admin.berita.edit', compact('berita'));
    }

    /**
     * Update the specified berita.
     */
    public function update(Request $request, Berita $berita): RedirectResponse
    {
        $request->validate([
            'title' => 'required|max:255',
            'slug' => 'required|unique:berita,slug,' . $berita->id . '|max:255',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'published_at' => 'nullable|date',
        ]);

        $data = $request->except('image');

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($berita->image_path) {
                Storage::disk('public')->delete($berita->image_path);
            }
            $data['image_path'] = $request->file('image')->store('berita', 'public');
        }

        $berita->update($data);

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita updated successfully');
    }

    /**
     * Remove the specified berita.
     */
    public function destroy(Berita $berita): RedirectResponse
    {
        // Delete image file
        if ($berita->image_path) {
            Storage::disk('public')->delete($berita->image_path);
        }

        $berita->delete();

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita deleted successfully');
    }
}
