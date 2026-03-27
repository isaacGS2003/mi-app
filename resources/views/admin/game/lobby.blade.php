@extends('layouts.base')

@section('title', 'Lobby — ' . $session->quiz->title)

@section('body')
<div class="min-h-screen flex flex-col items-center justify-center p-8 relative overflow-hidden">
    {{-- Background effects --}}
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-1/4 -right-20 w-96 h-96 bg-cyan-600/10 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-1/4 -left-20 w-96 h-96 bg-purple-600/10 rounded-full blur-3xl animate-pulse" style="animation-delay:1s;"></div>
    </div>

    <div class="relative text-center max-w-2xl w-full">
        {{-- Code Display --}}
        <div class="mb-8">
            <p class="text-slate-400 text-sm mb-2 uppercase tracking-widest">Código del Juego</p>
            <div class="text-7xl md:text-8xl font-outfit font-black tracking-[0.3em] bg-gradient-to-r from-cyan-400 via-purple-400 to-pink-400 bg-clip-text text-transparent animate-pulse" id="game-code">
                {{ $session->code }}
            </div>
            <p class="text-slate-500 mt-4">Los jugadores deben ingresar en <span class="text-cyan-400 font-mono">/play</span></p>
        </div>

        {{-- Quiz Info --}}
        <div class="glass-card p-6 mb-8">
            <h2 class="text-xl font-outfit font-bold">{{ $session->quiz->title }}</h2>
            <p class="text-slate-400 mt-1">{{ $session->quiz->questions->count() }} preguntas · {{ $session->quiz->time_per_question }}s cada una</p>
        </div>

        {{-- Players List --}}
        <div class="glass-card p-6 mb-8">
            <h3 class="text-lg font-outfit font-semibold mb-4">
                Jugadores conectados: <span id="player-count" class="text-cyan-400">{{ $session->players->count() }}</span>
            </h3>
            <div id="players-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                @foreach($session->players as $player)
                    <div class="player-badge">
                        <span class="w-8 h-8 rounded-full bg-gradient-to-br from-cyan-500 to-purple-600 flex items-center justify-center text-sm font-bold shrink-0">
                            {{ substr($player->user->name, 0, 1) }}
                        </span>
                        <span class="truncate text-sm">{{ $player->user->name }}</span>
                    </div>
                @endforeach
            </div>
            <div id="no-players" class="{{ $session->players->count() > 0 ? 'hidden' : '' }} text-slate-500 py-4">
                Esperando jugadores...
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex gap-4 justify-center">
            <a href="{{ route('admin.game.projector', $session) }}" class="btn-primary text-lg px-8 py-3">
                <svg class="w-6 h-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Abrir Proyector
            </a>
            <a href="{{ route('admin.quizzes.index') }}" class="btn-secondary text-lg px-8 py-3">Volver</a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const sessionId = {{ $session->id }};
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    function pollPlayers() {
        fetch(`/api/game/${sessionId}/players`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        })
        .then(r => r.json())
        .then(data => {
            const grid = document.getElementById('players-grid');
            const count = document.getElementById('player-count');
            const noPlayers = document.getElementById('no-players');

            count.textContent = data.players.length;

            if (data.players.length > 0) {
                noPlayers.classList.add('hidden');
                grid.innerHTML = data.players.map(p => `
                    <div class="player-badge animate-fade-in">
                        <span class="w-8 h-8 rounded-full bg-gradient-to-br from-cyan-500 to-purple-600 flex items-center justify-center text-sm font-bold shrink-0">${p.name.charAt(0)}</span>
                        <span class="truncate text-sm">${p.name}</span>
                    </div>
                `).join('');
            } else {
                noPlayers.classList.remove('hidden');
            }
        })
        .catch(() => {});
    }

    setInterval(pollPlayers, 2000);
</script>
@endpush
@endsection
