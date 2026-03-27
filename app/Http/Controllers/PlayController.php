<?php

namespace App\Http\Controllers;

use App\Models\GameSession;
use App\Models\GameSessionPlayer;
use Illuminate\Http\Request;

class PlayController extends Controller
{
    public function joinForm()
    {
        return view('student.join');
    }

    public function join(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ]);

        $session = GameSession::query()
            ->where('code', $validated['code'])
            ->where('status', '!=', 'finished')
            ->first();

        if (! $session) {
            return back()->withErrors(['code' => 'Código de juego no válido o ya finalizado.']);
        }

        // Add player to session if not already joined
        GameSessionPlayer::firstOrCreate([
            'game_session_id' => $session->id,
            'user_id' => auth()->id(),
        ], [
            'total_score' => 0,
        ]);

        return redirect()->route('play.game', $session);
    }

    public function game(GameSession $session)
    {
        $session->load(['quiz.questions', 'players.user']);

        // Verify player is in this session
        $isPlayer = $session->players()->where('user_id', auth()->id())->exists();

        if (! $isPlayer) {
            return redirect()->route('play.join')
                ->withErrors(['code' => 'No estás registrado en esta sesión.']);
        }

        return view('student.play', compact('session'));
    }
}
