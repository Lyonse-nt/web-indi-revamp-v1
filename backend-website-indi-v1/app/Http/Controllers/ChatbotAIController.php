<?php

namespace App\Http\Controllers;

use App\Models\ChatbotAILog;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ChatbotAIController extends Controller
{
    /**
     * Display a listing of chatbot AI logs.
     */
    public function index(Request $request): View
    {
        $query = ChatbotAILog::query();

        // Date range filter
        if ($request->filled('start_date')) {
            $query->where('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->where('created_at', '<=', $request->end_date . ' 23:59:59');
        }

        // Search filter
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('user_identifier', 'like', "%{$request->search}%")
                  ->orWhere('query', 'like', "%{$request->search}%")
                  ->orWhere('response', 'like', "%{$request->search}%");
            });
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(25);

        return view('admin.chatbot.ai.index', compact('logs'));
    }

    /**
     * Display the specified log.
     */
    public function show(ChatbotAILog $log): View
    {
        return view('admin.chatbot.ai.show', compact('log'));
    }

    /**
     * Remove the specified log (admin only).
     */
    public function destroy(ChatbotAILog $log): RedirectResponse
    {
        $log->delete();

        return redirect()->route('admin.chatbot.ai.index')
            ->with('success', 'Log deleted successfully');
    }
}
