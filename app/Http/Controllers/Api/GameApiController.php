<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\GameSession;
use App\Models\GameSessionPlayer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GameApiController extends Controller
{
    public function status(GameSession $session): JsonResponse
    {
        $session->load('quiz.questions');

        $currentQuestion = $session->currentQuestion();

        $data = [
            'status' => $session->status,
            'current_question_index' => $session->current_question_index,
            'total_questions' => $session->totalQuestions(),
            'question_started_at' => $session->question_started_at?->toIso8601String(),
            'time_per_question' => $session->quiz->time_per_question,
        ];

        if ($currentQuestion && $session->isPlaying()) {
            $data['question'] = [
                'id' => $currentQuestion->id,
                'text' => $currentQuestion->question_text,
                'option_a' => $currentQuestion->option_a,
                'option_b' => $currentQuestion->option_b,
                'option_c' => $currentQuestion->option_c,
                'option_d' => $currentQuestion->option_d,
            ];

            $nowMs = (int) (now()->getTimestamp() * 1000);
            $startedMs = (int) ($session->question_started_at->getTimestamp() * 1000);
            $elapsed = $nowMs - $startedMs;
            $data['time_remaining_ms'] = max(0, ($session->quiz->time_per_question * 1000) - $elapsed);
        }

        return response()->json($data);
    }

    public function players(GameSession $session): JsonResponse
    {
        $players = $session->players()
            ->with('user:id,name')
            ->get()
            ->map(fn ($p) => [
                'id' => $p->user_id,
                'name' => $p->user->name,
                'score' => $p->total_score,
            ]);

        return response()->json(['players' => $players]);
    }

    public function ranking(GameSession $session): JsonResponse
    {
        $ranking = $session->players()
            ->with('user:id,name')
            ->orderByDesc('total_score')
            ->get()
            ->map(fn ($p, $i) => [
                'position' => $i + 1,
                'name' => $p->user->name,
                'score' => $p->total_score,
            ]);

        return response()->json(['ranking' => $ranking]);
    }

    public function answersCount(GameSession $session): JsonResponse
    {
        $session->load('quiz.questions');
        $currentQuestion = $session->currentQuestion();

        if (! $currentQuestion) {
            return response()->json(['counts' => [], 'total_players' => 0, 'total_answered' => 0]);
        }

        $answers = Answer::query()
            ->where('game_session_id', $session->id)
            ->where('question_id', $currentQuestion->id)
            ->get();

        $counts = [
            'a' => $answers->where('selected_option', 'a')->count(),
            'b' => $answers->where('selected_option', 'b')->count(),
            'c' => $answers->where('selected_option', 'c')->count(),
            'd' => $answers->where('selected_option', 'd')->count(),
        ];

        return response()->json([
            'counts' => $counts,
            'total_players' => $session->players()->count(),
            'total_answered' => $answers->count(),
        ]);
    }

    public function submitAnswer(Request $request, GameSession $session): JsonResponse
    {
        $validated = $request->validate([
            'question_id' => ['required', 'exists:questions,id'],
            'selected_option' => ['required', 'in:a,b,c,d'],
            'time_taken_ms' => ['required', 'integer', 'min:0'],
        ]);

        $user = $request->user();

        // Check if already answered
        $existing = Answer::query()
            ->where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->where('question_id', $validated['question_id'])
            ->first();

        if ($existing) {
            return response()->json([
                'already_answered' => true,
                'is_correct' => $existing->is_correct,
                'points_earned' => $existing->points_earned,
            ]);
        }

        $question = $session->quiz->questions()->findOrFail($validated['question_id']);
        $isCorrect = $validated['selected_option'] === $question->correct_option;
        $points = Answer::calculatePoints($isCorrect, $validated['time_taken_ms'], $session->quiz->time_per_question);

        $answer = Answer::create([
            'game_session_id' => $session->id,
            'user_id' => $user->id,
            'question_id' => $validated['question_id'],
            'selected_option' => $validated['selected_option'],
            'time_taken_ms' => $validated['time_taken_ms'],
            'is_correct' => $isCorrect,
            'points_earned' => $points,
        ]);

        // Update player total score
        GameSessionPlayer::query()
            ->where('game_session_id', $session->id)
            ->where('user_id', $user->id)
            ->increment('total_score', $points);

        return response()->json([
            'is_correct' => $isCorrect,
            'correct_option' => $question->correct_option,
            'points_earned' => $points,
            'already_answered' => false,
        ]);
    }
}
