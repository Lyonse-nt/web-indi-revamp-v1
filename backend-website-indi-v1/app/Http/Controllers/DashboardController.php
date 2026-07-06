<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Berita;
use App\Models\LandingPage;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with statistics.
     */
    public function index(): View
    {
        $stats = [
            'total_leads' => Lead::count(),
            'pending_leads' => Lead::where('status', 'pending')->count(),
            'accepted_leads' => Lead::where('status', 'accepted')->count(),
            'rejected_leads' => Lead::where('status', 'rejected')->count(),
            'total_berita' => Berita::count(),
            'published_berita' => Berita::published()->count(),
            'total_landing_pages' => LandingPage::count(),
        ];

        $recent_leads = Lead::orderBy('created_at', 'desc')->limit(5)->get();
        $recent_berita = Berita::orderBy('created_at', 'desc')->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_leads', 'recent_berita'));
    }
}
