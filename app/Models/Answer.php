<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['game_session_id', 'user_id', 'question_id', 'selected_option', 'time_taken_ms', 'is_correct', 'points_earned'])]
class Answer extends Model
{
    protected function casts(): array
    {
        return [
            'is_correct' => 'boolean',
        ];
    }

    public function gameSession(): BelongsTo
    {
        return $this->belongsTo(GameSession::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public static function calculatePoints(bool $isCorrect, int $timeTakenMs, int $timeLimitSeconds): int
    {
        if (! $isCorrect) {
            return 0;
        }

        $timeLimitMs = $timeLimitSeconds * 1000;
        $base = 1000;
        $bonus = (int) max(0, ($timeLimitMs - $timeTakenMs) / $timeLimitMs * 500);

        return $base + $bonus;
    }
}
