@extends('layouts.admin')

@section('title', 'Resultados')
@section('header', 'Resultados: ' . $session->quiz->title)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="text-center mb-8">
        <div class="text-5xl mb-3">🏆</div>
        <h2 class="text-3xl font-outfit font-bold">Ranking Final</h2>
        <p class="text-slate-400 mt-1">Código: {{ $session->code }} · {{ $session->quiz->questions->count() }} preguntas</p>
    </div>

    <div class="space-y-3">
        @php $medals = ['🥇', '🥈', '🥉']; @endphp
        @foreach($ranking as $i => $player)
            <div class="glass-card p-5 flex items-center gap-4 {{ $i < 3 ? 'ring-1 ring-amber-500/20' : '' }}">
                <span class="text-3xl w-12 text-center">{{ $medals[$i] ?? ($i + 1) . '.' }}</span>
                <div class="flex-1">
                    <p class="font-semibold text-lg">{{ $player->user->name }}</p>
                    <p class="text-sm text-slate-400">{{ $player->user->email }}</p>
                </div>
                <div class="text-right">
                    <p class="text-2xl font-outfit font-bold text-cyan-400">{{ number_format($player->total_score) }}</p>
                    <p class="text-xs text-slate-400">puntos</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="text-center mt-8">
        <a href="{{ route('admin.quizzes.index') }}" class="btn-primary">Volver a Quizzes</a>
    </div>
</div>
@endsection
