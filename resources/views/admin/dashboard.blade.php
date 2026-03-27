@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
{{-- Stats Grid --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="stat-card">
        <div class="stat-icon bg-cyan-500/10 text-cyan-400">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        </div>
        <div>
            <p class="text-2xl font-outfit font-bold">{{ $stats['total_quizzes'] }}</p>
            <p class="text-sm text-slate-400">Quizzes</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-purple-500/10 text-purple-400">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p class="text-2xl font-outfit font-bold">{{ $stats['total_questions'] }}</p>
            <p class="text-sm text-slate-400">Preguntas</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-emerald-500/10 text-emerald-400">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        </div>
        <div>
            <p class="text-2xl font-outfit font-bold">{{ $stats['total_students'] }}</p>
            <p class="text-sm text-slate-400">Estudiantes</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-amber-500/10 text-amber-400">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
        </div>
        <div>
            <p class="text-2xl font-outfit font-bold">{{ $stats['total_sessions'] }}</p>
            <p class="text-sm text-slate-400">Sesiones</p>
        </div>
    </div>
</div>

{{-- Recent Sessions --}}
<div class="glass-card p-6">
    <h2 class="text-lg font-outfit font-bold mb-4">Sesiones Recientes</h2>
    @if($recentSessions->isEmpty())
        <div class="text-center py-8 text-slate-400">
            <svg class="w-12 h-12 mx-auto mb-3 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            <p>No hay sesiones aún. ¡Crea un quiz e inicia un juego!</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-slate-800">
                        <th class="text-left py-3 px-4 text-sm font-medium text-slate-400">Quiz</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-slate-400">Código</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-slate-400">Estado</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-slate-400">Fecha</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/50">
                    @foreach($recentSessions as $s)
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="py-3 px-4 font-medium">{{ $s->quiz->title }}</td>
                            <td class="py-3 px-4"><code class="px-2 py-1 rounded bg-slate-800 text-cyan-400 text-sm font-mono">{{ $s->code }}</code></td>
                            <td class="py-3 px-4">
                                <span class="status-badge status-{{ $s->status }}">{{ ucfirst($s->status) }}</span>
                            </td>
                            <td class="py-3 px-4 text-sm text-slate-400">{{ $s->created_at->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
