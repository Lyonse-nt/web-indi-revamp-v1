<?php

namespace App\Http\Controllers;

use App\Models\ChatbotWALog;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ChatbotWAController extends Controller
{
    /**
     * Display a listing of chatbot WA logs.
     */
    public function index(Request $request): View
    {
        $query = ChatbotWALog::query();

        // Date range filter
        if ($request->filled('start_date')) {
            $query->where('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->where('created_at', '<=', $request->end_date . ' 23:59:59');
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search filter
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('phone_number', 'like', "%{$request->search}%")
                  ->orWhere('message', 'like', "%{$request->search}%")
                  ->orWhere('response', 'like', "%{$request->search}%");
            });
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(25);

        return view('admin.chatbot.wa.index', compact('logs'));
    }

    /**
     * Display the specified log.
     */
    public function show(ChatbotWALog $log): View
    {
        return view('admin.chatbot.wa.show', compact('log'));
    }

    /**
     * Remove the specified log (admin only).
     */
    public function destroy(ChatbotWALog $log): RedirectResponse
    {
        $log->delete();

        return redirect()->route('admin.chatbot.wa.index')
            ->with('success', 'Log deleted successfully');
    }
}
