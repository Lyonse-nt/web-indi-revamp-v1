<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatbotWALog;
use Illuminate\Http\Request;

class ChatbotWAController extends Controller
{
    public function index(Request $request)
    {
        $query = ChatbotWALog::query();

        if ($request->search) {
            $query->search($request->search);
        }

        if ($request->status) {
            $query->status($request->status);
        }

        if ($request->start_date && $request->end_date) {
            $query->dateRange($request->start_date, $request->end_date);
        }

        $logs = $query->latest()->paginate(25);

        return view('admin.chatbot.wa.index', compact('logs'));
    }

    public function show(ChatbotWALog $log)
    {
        return view('admin.chatbot.wa.show', compact('log'));
    }

    public function destroy(ChatbotWALog $log)
    {
        $log->delete();

        return redirect()->route('admin.chatbot.wa')
            ->with('success', 'Log berhasil dihapus');
    }
}
