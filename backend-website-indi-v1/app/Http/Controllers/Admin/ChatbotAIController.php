<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatbotAILog;
use Illuminate\Http\Request;

class ChatbotAIController extends Controller
{
    public function index(Request $request)
    {
        $query = ChatbotAILog::query();

        if ($request->search) {
            $query->search($request->search);
        }

        if ($request->start_date && $request->end_date) {
            $query->dateRange($request->start_date, $request->end_date);
        }

        $logs = $query->latest()->paginate(25);

        return view('admin.chatbot.ai.index', compact('logs'));
    }

    public function show(ChatbotAILog $log)
    {
        return view('admin.chatbot.ai.show', compact('log'));
    }

    public function destroy(ChatbotAILog $log)
    {
        $log->delete();

        return redirect()->route('admin.chatbot.ai')
            ->with('success', 'Log berhasil dihapus');
    }
}
