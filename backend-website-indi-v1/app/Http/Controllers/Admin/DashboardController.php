<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Berita;
use App\Models\LandingPage;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_leads' => Lead::count(),
            'pending_leads' => Lead::where('status', 'pending')->count(),
            'total_berita' => Berita::count(),
            'total_pages' => LandingPage::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
