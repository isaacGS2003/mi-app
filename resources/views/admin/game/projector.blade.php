@extends('layouts.base')

@section('title', 'Proyector — QuizBattle')

@section('body')
<div class="min-h-screen flex flex-col relative overflow-hidden" id="projector-app">
    {{-- Background --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[400px] bg-gradient-to-b from-cyan-600/10 to-transparent rounded-full blur-3xl"></div>
    </div>

    {{-- Header --}}
    <header class="relative z-10 flex items-center justify-between px-8 py-4 border-b border-slate-800/50">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-500 to-purple-600 flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <span class="text-xl font-outfit font-bold text-slate-300">{{ $session->quiz->title }}</span>
        </div>
        <div class="flex items-center gap-4">
            <span class="text-sm text-slate-400">Pregunta <span id="q-index" class="text-cyan-400 font-bold">{{ $session->current_question_index + 1 }}</span> / <span id="q-total">{{ $session->quiz->questions->count() }}</span></span>
            <span id="status-badge" class="status-badge status-{{ $session->status }}">{{ ucfirst($session->status) }}</span>
        </div>
    </header>

    {{-- Content --}}
    <main class="relative z-10 flex-1 flex items-center justify-center p-8">
        {{-- Waiting State --}}
        <div id="state-waiting" class="{{ $session->status !== 'waiting' ? 'hidden' : '' }} text-center">
            <div class="text-8xl font-outfit font-black tracking-[0.3em] bg-gradient-to-r from-cyan-400 to-purple-400 bg-clip-text text-transparent mb-4">
                {{ $session->code }}
            </div>
            <p class="text-xl text-slate-400 mb-8">Esperando jugadores...</p>
            <div id="waiting-players" class="flex flex-wrap justify-center gap-3 mb-8 max-w-3xl mx-auto"></div>
            <form action="{{ route('admin.game.start', $session) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="btn-primary text-xl px-12 py-4 animate-pulse" id="btn-start">
                    🚀 ¡COMENZAR JUEGO!
                </button>
            </form>
        </div>

        {{-- Playing State --}}
        <div id="state-playing" class="{{ $session->status !== 'playing' ? 'hidden' : '' }} w-full max-w-4xl">
            {{-- Timer --}}
            <div class="flex justify-center mb-8">
                <div class="relative w-28 h-28">
                    <svg class="w-28 h-28 -rotate-90" viewBox="0 0 120 120">
                        <circle cx="60" cy="60" r="54" fill="none" stroke="rgba(100,116,139,0.2)" stroke-width="8"/>
                        <circle id="timer-circle" cx="60" cy="60" r="54" fill="none" stroke="url(#timer-gradient)" stroke-width="8"
                            stroke-dasharray="339.292" stroke-dashoffset="0" stroke-linecap="round"/>
                        <defs>
                            <linearGradient id="timer-gradient" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#06b6d4"/>
                                <stop offset="100%" stop-color="#8b5cf6"/>
                            </linearGradient>
                        </defs>
                    </svg>
                    <span id="timer-text" class="absolute inset-0 flex items-center justify-center text-4xl font-outfit font-black text-white">
                        {{ $session->quiz->time_per_question }}
                    </span>
                </div>
            </div>

            {{-- Question --}}
            <div class="text-center mb-10">
                <h2 id="question-text" class="text-3xl md:text-4xl font-outfit font-bold leading-tight"></h2>
            </div>

            {{-- Options --}}
            <div id="options-grid" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
            </div>

            {{-- Answer count --}}
            <div class="text-center mb-6">
                <span class="text-slate-400">Respuestas: <span id="answer-count" class="text-cyan-400 font-bold text-2xl">0</span> / <span id="player-total">0</span></span>
            </div>

            {{-- Next Button --}}
            <div class="text-center">
                <form action="{{ route('admin.game.next', $session) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="btn-primary text-lg px-8 py-3" id="btn-next">
                        Siguiente Pregunta →
                    </button>
                </form>
                <form action="{{ route('admin.game.end', $session) }}" method="POST" class="inline ml-4">
                    @csrf
                    <button type="submit" class="btn-danger text-lg px-8 py-3">Terminar</button>
                </form>
            </div>
        </div>

        {{-- Finished State --}}
        <div id="state-finished" class="{{ $session->status !== 'finished' ? 'hidden' : '' }} w-full max-w-2xl text-center">
            <div class="text-6xl mb-4">🏆</div>
            <h2 class="text-4xl font-outfit font-black bg-gradient-to-r from-amber-400 via-yellow-300 to-amber-400 bg-clip-text text-transparent mb-8">¡RANKING FINAL!</h2>
            <div id="ranking-list" class="space-y-3"></div>
            <div class="mt-8">
                <a href="{{ route('admin.game.results', $session) }}" class="btn-primary text-lg px-8 py-3">Ver Resultados Detallados</a>
                <a href="{{ route('admin.quizzes.index') }}" class="btn-secondary text-lg px-8 py-3 ml-4">Volver a Quizzes</a>
            </div>
        </div>
    </main>
</div>

@push('scripts')
<script>
(function() {
    const sessionId = {{ $session->id }};
    const timeLimit = {{ $session->quiz->time_per_question }};
    const CIRCUMFERENCE = 2 * Math.PI * 54;
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    const optionColors = [
        { bg: 'from-red-500/20 to-red-600/20', border: 'border-red-500/40', icon: '🔴' },
        { bg: 'from-blue-500/20 to-blue-600/20', border: 'border-blue-500/40', icon: '🔵' },
        { bg: 'from-amber-500/20 to-amber-600/20', border: 'border-amber-500/40', icon: '🟡' },
        { bg: 'from-emerald-500/20 to-emerald-600/20', border: 'border-emerald-500/40', icon: '🟢' },
    ];

    let currentQId = null;
    let serverTimeRemainingMs = null;   // Last value from server
    let lastPollTime = null;            // When we last received server data
    let localTimerInterval = null;      // Client-side 1s countdown

    function showState(state) {
        document.getElementById('state-waiting').classList.toggle('hidden', state !== 'waiting');
        document.getElementById('state-playing').classList.toggle('hidden', state !== 'playing');
        document.getElementById('state-finished').classList.toggle('hidden', state !== 'finished');
    }

    function updateTimerDisplay(remainMs) {
        const secs = Math.max(0, Math.ceil(remainMs / 1000));
        document.getElementById('timer-text').textContent = secs;
        const offset = CIRCUMFERENCE * (1 - Math.max(0, remainMs) / (timeLimit * 1000));
        document.getElementById('timer-circle').setAttribute('stroke-dashoffset', Math.min(CIRCUMFERENCE, offset));

        const circle = document.getElementById('timer-circle');
        if (secs <= 3) {
            circle.style.stroke = '#ef4444';
            document.getElementById('timer-text').classList.add('text-red-400');
        } else {
            circle.style.stroke = '';
            document.getElementById('timer-text').classList.remove('text-red-400');
        }
    }

    // Client-side countdown that runs every second between polls
    function startLocalTimer() {
        stopLocalTimer();
        localTimerInterval = setInterval(() => {
            if (serverTimeRemainingMs === null || lastPollTime === null) return;
            const elapsed = Date.now() - lastPollTime;
            const currentRemain = serverTimeRemainingMs - elapsed;
            updateTimerDisplay(Math.max(0, currentRemain));
        }, 200); // Update 5x/sec for smooth animation
    }

    function stopLocalTimer() {
        if (localTimerInterval) {
            clearInterval(localTimerInterval);
            localTimerInterval = null;
        }
    }

    function renderQuestion(q) {
        document.getElementById('question-text').textContent = q.text;
        const grid = document.getElementById('options-grid');
        const opts = ['a','b','c','d'];
        grid.innerHTML = opts.map((key, i) => `
            <div class="bg-gradient-to-r ${optionColors[i].bg} border ${optionColors[i].border} rounded-2xl p-6 flex items-center gap-4">
                <span class="text-3xl">${optionColors[i].icon}</span>
                <span class="text-xl font-semibold">${q['option_' + key]}</span>
            </div>
        `).join('');
    }

    function renderRanking(ranking) {
        const list = document.getElementById('ranking-list');
        const medals = ['🥇', '🥈', '🥉'];
        list.innerHTML = ranking.map((p, i) => `
            <div class="glass-card p-4 flex items-center gap-4 ${i < 3 ? 'ring-1 ring-amber-500/30' : ''}" style="animation: slideUp 0.5s ease-out ${i * 0.1}s both;">
                <span class="text-3xl w-12 text-center">${medals[i] || (i + 1)}</span>
                <span class="flex-1 text-left text-lg font-semibold">${p.name}</span>
                <span class="text-2xl font-outfit font-bold text-cyan-400">${p.score.toLocaleString()}</span>
                <span class="text-sm text-slate-400">pts</span>
            </div>
        `).join('');
    }

    function poll() {
        fetch(`/api/game/${sessionId}/status`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        })
        .then(r => r.json())
        .then(data => {
            showState(data.status);
            document.getElementById('q-index').textContent = data.current_question_index + 1;
            document.getElementById('status-badge').textContent = data.status.charAt(0).toUpperCase() + data.status.slice(1);
            document.getElementById('status-badge').className = 'status-badge status-' + data.status;

            if (data.status === 'playing' && data.question) {
                if (currentQId !== data.question.id) {
                    currentQId = data.question.id;
                    renderQuestion(data.question);
                }
                // Sync server time and start local countdown
                serverTimeRemainingMs = data.time_remaining_ms;
                lastPollTime = Date.now();
                updateTimerDisplay(serverTimeRemainingMs);
                startLocalTimer();
                pollAnswerCount();
            } else {
                stopLocalTimer();
            }

            if (data.status === 'waiting') {
                pollPlayersWaiting();
            }

            if (data.status === 'finished') {
                pollRanking();
            }
        })
        .catch(() => {});
    }

    function pollPlayersWaiting() {
        fetch(`/api/game/${sessionId}/players`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        })
        .then(r => r.json())
        .then(data => {
            const container = document.getElementById('waiting-players');
            container.innerHTML = data.players.map(p => `
                <div class="player-badge animate-fade-in">
                    <span class="w-8 h-8 rounded-full bg-gradient-to-br from-cyan-500 to-purple-600 flex items-center justify-center text-sm font-bold">${p.name.charAt(0)}</span>
                    <span class="text-sm">${p.name}</span>
                </div>
            `).join('');
        });
    }

    function pollAnswerCount() {
        fetch(`/api/game/${sessionId}/answers-count`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        })
        .then(r => r.json())
        .then(data => {
            document.getElementById('answer-count').textContent = data.total_answered;
            document.getElementById('player-total').textContent = data.total_players;
        });
    }

    function pollRanking() {
        fetch(`/api/game/${sessionId}/ranking`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        })
        .then(r => r.json())
        .then(data => {
            renderRanking(data.ranking);
        });
    }

    setInterval(poll, 2000);
    poll();
})();
</script>
<style>
@keyframes slideUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
@endpush
@endsection
