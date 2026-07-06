<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingPage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LandingPageController extends Controller
{
    public function index(Request $request)
    {
        $query = LandingPage::query();

        if ($request->search) {
            $query->search($request->search);
        }

        $pages = $query->latest()->paginate(25);

        return view('admin.landing-pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.landing-pages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'slug' => 'required|unique:landing_pages,slug|max:255',
            'content' => 'required',
            'meta_description' => 'nullable|max:160',
            'published_at' => 'nullable|date',
        ]);

        LandingPage::create($request->all());

        return redirect()->route('admin.landing-pages.index')
            ->with('success', 'Landing page berhasil dibuat');
    }

    public function edit(LandingPage $landingPage)
    {
        return view('admin.landing-pages.edit', compact('landingPage'));
    }

    public function update(Request $request, LandingPage $landingPage)
    {
        $request->validate([
            'title' => 'required|max:255',
            'slug' => 'required|unique:landing_pages,slug,' . $landingPage->id . '|max:255',
            'content' => 'required',
            'meta_description' => 'nullable|max:160',
            'published_at' => 'nullable|date',
        ]);

        $landingPage->update($request->all());

        return redirect()->route('admin.landing-pages.index')
            ->with('success', 'Landing page berhasil diupdate');
    }

    public function destroy(LandingPage $landingPage)
    {
        $landingPage->delete();

        return redirect()->route('admin.landing-pages.index')
            ->with('success', 'Landing page berhasil dihapus');
    }
}
