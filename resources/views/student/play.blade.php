@extends('layouts.base')

@section('title', 'Juego en Vivo')

@section('body')
<div class="min-h-screen flex flex-col relative overflow-hidden" id="play-app">
    {{-- Background --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-gradient-to-b from-purple-600/10 to-transparent rounded-full blur-3xl"></div>
    </div>

    {{-- Header --}}
    <header class="relative z-10 flex items-center justify-between px-4 py-3 border-b border-slate-800/50">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-cyan-500 to-purple-600 flex items-center justify-center">
                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <span class="text-sm font-outfit font-bold text-slate-400">{{ $session->quiz->title }}</span>
        </div>
        <div class="flex items-center gap-2">
            <span id="my-score" class="text-sm font-bold text-cyan-400">0 pts</span>
            <span class="w-7 h-7 rounded-full bg-gradient-to-br from-cyan-500 to-purple-600 flex items-center justify-center text-xs font-bold">
                {{ substr(auth()->user()->name, 0, 1) }}
            </span>
        </div>
    </header>

    {{-- Content --}}
    <main class="relative z-10 flex-1 flex items-center justify-center p-4">
        {{-- Waiting --}}
        <div id="state-waiting" class="{{ $session->isPlaying() || $session->isFinished() ? 'hidden' : '' }} text-center">
            <div class="w-20 h-20 mx-auto mb-6 rounded-full border-4 border-cyan-500/30 border-t-cyan-500 animate-spin"></div>
            <h2 class="text-2xl font-outfit font-bold mb-2">¡Estás dentro!</h2>
            <p class="text-slate-400">Esperando que el admin inicie el juego...</p>
            <p class="text-sm text-slate-500 mt-4">{{ auth()->user()->name }}</p>
        </div>

        {{-- Question --}}
        <div id="state-question" class="hidden w-full max-w-lg">
            {{-- Timer --}}
            <div class="flex justify-center mb-6">
                <div class="relative w-20 h-20">
                    <svg class="w-20 h-20 -rotate-90" viewBox="0 0 120 120">
                        <circle cx="60" cy="60" r="54" fill="none" stroke="rgba(100,116,139,0.2)" stroke-width="8"/>
                        <circle id="s-timer-circle" cx="60" cy="60" r="54" fill="none" stroke="url(#s-timer-gradient)" stroke-width="8"
                            stroke-dasharray="339.292" stroke-dashoffset="0" stroke-linecap="round"/>
                        <defs>
                            <linearGradient id="s-timer-gradient" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#06b6d4"/>
                                <stop offset="100%" stop-color="#8b5cf6"/>
                            </linearGradient>
                        </defs>
                    </svg>
                    <span id="s-timer-text" class="absolute inset-0 flex items-center justify-center text-2xl font-outfit font-black text-white">--</span>
                </div>
            </div>

            <p class="text-center text-sm text-slate-400 mb-4">Pregunta <span id="s-q-index">1</span> / <span id="s-q-total">{{ $session->quiz->questions->count() }}</span></p>

            <h2 id="s-question-text" class="text-xl md:text-2xl font-outfit font-bold text-center mb-6 leading-tight"></h2>

            {{-- Option Buttons --}}
            <div id="s-options" class="grid grid-cols-1 gap-3">
            </div>
        </div>

        {{-- Feedback --}}
        <div id="state-feedback" class="hidden text-center w-full max-w-sm">
            <div id="feedback-icon" class="text-7xl mb-4"></div>
            <h2 id="feedback-text" class="text-3xl font-outfit font-bold mb-2"></h2>
            <p id="feedback-points" class="text-xl text-cyan-400 font-outfit font-bold"></p>
            <p class="text-slate-400 mt-4 text-sm">Esperando siguiente pregunta...</p>
        </div>

        {{-- Finished --}}
        <div id="state-finished" class="{{ $session->isFinished() ? '' : 'hidden' }} text-center w-full max-w-md">
            <div class="text-6xl mb-4">🏆</div>
            <h2 class="text-3xl font-outfit font-black bg-gradient-to-r from-amber-400 to-yellow-300 bg-clip-text text-transparent mb-2">¡Juego Terminado!</h2>
            <p id="final-score" class="text-xl text-cyan-400 font-bold mb-6"></p>
            <div id="final-ranking" class="space-y-2 mb-6"></div>
            <a href="{{ route('play.join') }}" class="btn-primary">Jugar Otro</a>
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
    const userName = @json(auth()->user()->name);

    const optionColors = [
        { bg: 'bg-gradient-to-r from-red-500/20 to-red-600/10', border: 'border-red-500/40', hover: 'hover:border-red-400', label: '🔴' },
        { bg: 'bg-gradient-to-r from-blue-500/20 to-blue-600/10', border: 'border-blue-500/40', hover: 'hover:border-blue-400', label: '🔵' },
        { bg: 'bg-gradient-to-r from-amber-500/20 to-amber-600/10', border: 'border-amber-500/40', hover: 'hover:border-amber-400', label: '🟡' },
        { bg: 'bg-gradient-to-r from-emerald-500/20 to-emerald-600/10', border: 'border-emerald-500/40', hover: 'hover:border-emerald-400', label: '🟢' },
    ];

    let currentQId = null;
    let answered = false;
    let questionStartTime = null;
    let myTotalScore = 0;
    let serverTimeRemainingMs = null;
    let lastPollTime = null;
    let localTimerInterval = null;
    let timeoutHandled = false;

    function showState(state) {
        ['waiting', 'question', 'feedback', 'finished'].forEach(s => {
            document.getElementById('state-' + s).classList.toggle('hidden', state !== s);
        });
    }

    function updateTimerDisplay(remainMs) {
        const secs = Math.max(0, Math.ceil(remainMs / 1000));
        document.getElementById('s-timer-text').textContent = secs;
        const offset = CIRCUMFERENCE * (1 - Math.max(0, remainMs) / (timeLimit * 1000));
        document.getElementById('s-timer-circle').setAttribute('stroke-dashoffset', Math.min(CIRCUMFERENCE, offset));
    }

    function startLocalTimer() {
        stopLocalTimer();
        localTimerInterval = setInterval(() => {
            if (serverTimeRemainingMs === null || lastPollTime === null) return;
            if (answered) return;

            const elapsed = Date.now() - lastPollTime;
            const currentRemain = serverTimeRemainingMs - elapsed;
            updateTimerDisplay(Math.max(0, currentRemain));

            // Auto-timeout on client side
            if (currentRemain <= 0 && !answered && !timeoutHandled) {
                timeoutHandled = true;
                answered = true;
                stopLocalTimer();
                showState('feedback');
                document.getElementById('feedback-icon').textContent = '⏰';
                document.getElementById('feedback-text').textContent = '¡Tiempo agotado!';
                document.getElementById('feedback-text').className = 'text-3xl font-outfit font-bold mb-2 text-amber-400';
                document.getElementById('feedback-points').textContent = '';
            }
        }, 200);
    }

    function stopLocalTimer() {
        if (localTimerInterval) {
            clearInterval(localTimerInterval);
            localTimerInterval = null;
        }
    }

    function renderOptions(q) {
        const opts = document.getElementById('s-options');
        const keys = ['a','b','c','d'];
        opts.innerHTML = keys.map((key, i) => `
            <button onclick="window.selectOption('${key}')" data-option="${key}"
                class="option-btn ${optionColors[i].bg} border ${optionColors[i].border} ${optionColors[i].hover} rounded-2xl p-5 flex items-center gap-3 text-left transition-all active:scale-95 cursor-pointer">
                <span class="text-2xl">${optionColors[i].label}</span>
                <span class="text-lg font-semibold flex-1">${q['option_' + key]}</span>
            </button>
        `).join('');
    }

    window.selectOption = function(option) {
        if (answered) return;
        answered = true;
        stopLocalTimer();

        const timeTaken = Date.now() - questionStartTime;

        // Disable all buttons
        document.querySelectorAll('.option-btn').forEach(btn => {
            btn.classList.add('opacity-50', 'pointer-events-none');
            if (btn.dataset.option === option) {
                btn.classList.remove('opacity-50');
                btn.classList.add('ring-2', 'ring-white/50', 'scale-105');
            }
        });

        fetch(`/api/game/${sessionId}/answer`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                question_id: currentQId,
                selected_option: option,
                time_taken_ms: timeTaken
            })
        })
        .then(r => r.json())
        .then(data => {
            if (data.is_correct) {
                myTotalScore += data.points_earned;
            }
            document.getElementById('my-score').textContent = myTotalScore.toLocaleString() + ' pts';

            showState('feedback');
            document.getElementById('feedback-icon').textContent = data.is_correct ? '✅' : '❌';
            document.getElementById('feedback-text').textContent = data.is_correct ? '¡Correcto!' : 'Incorrecto';
            document.getElementById('feedback-text').className = 'text-3xl font-outfit font-bold mb-2 ' + (data.is_correct ? 'text-emerald-400' : 'text-red-400');
            document.getElementById('feedback-points').textContent = data.is_correct ? '+' + data.points_earned + ' puntos' : 'Respuesta: ' + data.correct_option.toUpperCase();
        });
    };

    function poll() {
        fetch(`/api/game/${sessionId}/status`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        })
        .then(r => r.json())
        .then(data => {
            if (data.status === 'waiting') {
                stopLocalTimer();
                showState('waiting');
                return;
            }

            if (data.status === 'finished') {
                stopLocalTimer();
                showState('finished');
                loadFinalRanking();
                return;
            }

            if (data.status === 'playing' && data.question) {
                // New question detected
                if (currentQId !== data.question.id) {
                    currentQId = data.question.id;
                    answered = false;
                    timeoutHandled = false;
                    questionStartTime = Date.now();
                    document.getElementById('s-q-index').textContent = data.current_question_index + 1;
                    document.getElementById('s-question-text').textContent = data.question.text;
                    renderOptions(data.question);
                    showState('question');
                }

                // Sync server time
                serverTimeRemainingMs = data.time_remaining_ms;
                lastPollTime = Date.now();

                if (!answered) {
                    updateTimerDisplay(serverTimeRemainingMs);
                    startLocalTimer();
                }
            }
        })
        .catch(() => {});
    }

    function loadFinalRanking() {
        fetch(`/api/game/${sessionId}/ranking`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        })
        .then(r => r.json())
        .then(data => {
            const medals = ['🥇', '🥈', '🥉'];
            const me = data.ranking.find(p => p.name === userName);
            if (me) {
                document.getElementById('final-score').textContent = 'Tu posición: #' + me.position + ' — ' + me.score.toLocaleString() + ' pts';
            }
            document.getElementById('final-ranking').innerHTML = data.ranking.slice(0, 5).map((p, i) => `
                <div class="glass-card p-3 flex items-center gap-3 text-sm ${p.name === userName ? 'ring-1 ring-cyan-500/40' : ''}">
                    <span class="text-xl w-8">${medals[i] || (i+1)+'.'}</span>
                    <span class="flex-1 text-left font-medium">${p.name}</span>
                    <span class="font-bold text-cyan-400">${p.score.toLocaleString()}</span>
                </div>
            `).join('');
        });
    }

    setInterval(poll, 2000);
    poll();
})();
</script>
@endpush
@endsection
