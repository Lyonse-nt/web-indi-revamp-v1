<?php

namespace App\Http\Controllers;

use App\Models\LandingPage;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Str;

class LandingPageController extends Controller
{
    /**
     * Display a listing of landing pages.
     */
    public function index(Request $request): View
    {
        $query = LandingPage::query();

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $landingPages = $query->orderBy('created_at', 'desc')->paginate(25);

        return view('admin.landing-pages.index', compact('landingPages'));
    }

    /**
     * Show the form for creating a new landing page.
     */
    public function create(): View
    {
        return view('admin.landing-pages.create');
    }

    /**
     * Store a newly created landing page.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|max:255',
            'slug' => 'required|unique:landing_pages,slug|max:255',
            'content' => 'required',
            'meta_description' => 'nullable|max:500',
            'published_at' => 'nullable|date',
        ]);

        LandingPage::create($request->all());

        return redirect()->route('admin.landing-pages.index')
            ->with('success', 'Landing page created successfully');
    }

    /**
     * Show the form for editing a landing page.
     */
    public function edit(LandingPage $landingPage): View
    {
        return view('admin.landing-pages.edit', compact('landingPage'));
    }

    /**
     * Update the specified landing page.
     */
    public function update(Request $request, LandingPage $landingPage): RedirectResponse
    {
        $request->validate([
            'title' => 'required|max:255',
            'slug' => 'required|unique:landing_pages,slug,' . $landingPage->id . '|max:255',
            'content' => 'required',
            'meta_description' => 'nullable|max:500',
            'published_at' => 'nullable|date',
        ]);

        $landingPage->update($request->all());

        return redirect()->route('admin.landing-pages.index')
            ->with('success', 'Landing page updated successfully');
    }

    /**
     * Remove the specified landing page.
     */
    public function destroy(LandingPage $landingPage): RedirectResponse
    {
        $landingPage->delete();

        return redirect()->route('admin.landing-pages.index')
            ->with('success', 'Landing page deleted successfully');
    }
}
