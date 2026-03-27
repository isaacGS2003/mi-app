<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GameSession;
use App\Models\Quiz;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function create(Quiz $quiz)
    {
        $session = GameSession::create([
            'quiz_id' => $quiz->id,
            'code' => GameSession::generateCode(),
            'status' => 'waiting',
            'current_question_index' => 0,
        ]);

        return redirect()->route('admin.game.lobby', $session);
    }

    public function lobby(GameSession $session)
    {
        $session->load(['quiz.questions', 'players.user']);

        return view('admin.game.lobby', compact('session'));
    }

    public function projector(GameSession $session)
    {
        $session->load(['quiz.questions', 'players.user']);

        return view('admin.game.projector', compact('session'));
    }

    public function start(GameSession $session)
    {
        if (! $session->isWaiting()) {
            return redirect()->route('admin.game.projector', $session);
        }

        $session->update([
            'status' => 'playing',
            'current_question_index' => 0,
            'question_started_at' => now(),
        ]);

        return redirect()->route('admin.game.projector', $session);
    }

    public function nextQuestion(GameSession $session)
    {
        $session->load('quiz.questions');
        $nextIndex = $session->current_question_index + 1;

        if ($nextIndex >= $session->totalQuestions()) {
            $session->update(['status' => 'finished']);

            return redirect()->route('admin.game.projector', $session);
        }

        $session->update([
            'current_question_index' => $nextIndex,
            'question_started_at' => now(),
        ]);

        return redirect()->route('admin.game.projector', $session);
    }

    public function end(GameSession $session)
    {
        $session->update(['status' => 'finished']);

        return redirect()->route('admin.game.projector', $session);
    }

    public function results(GameSession $session)
    {
        $session->load(['quiz.questions', 'players.user']);

        $ranking = $session->players()
            ->with('user')
            ->orderByDesc('total_score')
            ->get();

        return view('admin.game.results', compact('session', 'ranking'));
    }
}
