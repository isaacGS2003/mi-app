@extends('layouts.admin')

@section('title', 'Quizzes')
@section('header', 'Quizzes')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-slate-400">Gestiona tus quizzes y preguntas</p>
    <a href="{{ route('admin.quizzes.create') }}" class="btn-primary">
        <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Nuevo Quiz
    </a>
</div>

@if($quizzes->isEmpty())
    <div class="glass-card p-12 text-center">
        <svg class="w-16 h-16 mx-auto mb-4 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        <h3 class="text-lg font-outfit font-bold mb-2">No hay quizzes</h3>
        <p class="text-slate-400 mb-4">Crea tu primer quiz para empezar</p>
        <a href="{{ route('admin.quizzes.create') }}" class="btn-primary inline-flex">Crear Quiz</a>
    </div>
@else
    <div class="grid gap-4">
        @foreach($quizzes as $quiz)
            <div class="glass-card p-6 hover:border-cyan-500/30 transition-all duration-300 group">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <h3 class="text-lg font-outfit font-bold group-hover:text-cyan-400 transition-colors">{{ $quiz->title }}</h3>
                        @if($quiz->description)
                            <p class="text-sm text-slate-400 mt-1">{{ $quiz->description }}</p>
                        @endif
                        <div class="flex items-center gap-4 mt-3">
                            <span class="text-xs text-slate-500 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $quiz->questions_count }} preguntas
                            </span>
                            <span class="text-xs text-slate-500 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $quiz->time_per_question }}s por pregunta
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <form action="{{ route('admin.game.create', $quiz) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="btn-success" title="Iniciar Juego">
                                <svg class="w-5 h-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/></svg>
                                Jugar
                            </button>
                        </form>
                        <a href="{{ route('admin.quizzes.edit', $quiz) }}" class="btn-secondary" title="Editar">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>
                        <form action="{{ route('admin.quizzes.destroy', $quiz) }}" method="POST" class="inline" onsubmit="return confirm('¿Estás seguro de eliminar este quiz?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger" title="Eliminar">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
