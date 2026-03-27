<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GameSession;
use App\Models\Quiz;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_quizzes' => Quiz::query()->count(),
            'total_questions' => \App\Models\Question::query()->count(),
            'total_students' => User::query()->where('role', 'student')->count(),
            'total_sessions' => GameSession::query()->count(),
        ];

        $recentSessions = GameSession::query()
            ->with('quiz')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentSessions'));
    }
}
