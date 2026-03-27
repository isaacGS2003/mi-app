@extends('layouts.admin')

@section('title', 'Editar Quiz')
@section('header', 'Editar: ' . $quiz->title)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    {{-- Quiz Form --}}
    <div>
        <form method="POST" action="{{ route('admin.quizzes.update', $quiz) }}" class="glass-card p-8 space-y-6">
            @csrf
            @method('PUT')
            <h2 class="text-lg font-outfit font-bold">Datos del Quiz</h2>
            <div>
                <label for="title" class="block text-sm font-medium text-slate-300 mb-2">Título</label>
                <input type="text" id="title" name="title" value="{{ old('title', $quiz->title) }}" required class="input-field">
                @error('title') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-slate-300 mb-2">Descripción</label>
                <textarea id="description" name="description" rows="3" class="input-field">{{ old('description', $quiz->description) }}</textarea>
            </div>
            <div>
                <label for="time_per_question" class="block text-sm font-medium text-slate-300 mb-2">Tiempo por pregunta (s)</label>
                <input type="number" id="time_per_question" name="time_per_question" value="{{ old('time_per_question', $quiz->time_per_question) }}" min="5" max="60" required class="input-field w-32">
            </div>
            <button type="submit" class="btn-primary">Guardar Cambios</button>
        </form>
    </div>

    {{-- Questions --}}
    <div>
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-outfit font-bold">Preguntas ({{ $quiz->questions->count() }})</h2>
            <a href="{{ route('admin.questions.create', $quiz) }}" class="btn-primary text-sm">
                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Agregar
            </a>
        </div>
        @if($quiz->questions->isEmpty())
            <div class="glass-card p-8 text-center">
                <p class="text-slate-400">No hay preguntas aún. ¡Agrega la primera!</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach($quiz->questions as $i => $question)
                    <div class="glass-card p-4 hover:border-cyan-500/30 transition-all group">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1">
                                <p class="font-medium">
                                    <span class="text-cyan-400 mr-2">#{{ $i + 1 }}</span>
                                    {{ $question->question_text }}
                                </p>
                                <div class="grid grid-cols-2 gap-2 mt-2">
                                    @foreach(['a', 'b', 'c', 'd'] as $opt)
                                        <span class="text-xs px-2 py-1 rounded {{ $question->correct_option === $opt ? 'bg-emerald-500/20 text-emerald-400 ring-1 ring-emerald-500/30' : 'bg-slate-800/50 text-slate-400' }}">
                                            {{ strtoupper($opt) }}. {{ $question->{'option_'.$opt} }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('admin.questions.edit', [$quiz, $question]) }}" class="p-2 rounded-lg hover:bg-slate-800 text-slate-400 hover:text-cyan-400 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form action="{{ route('admin.questions.destroy', [$quiz, $question]) }}" method="POST" onsubmit="return confirm('¿Eliminar esta pregunta?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="p-2 rounded-lg hover:bg-slate-800 text-slate-400 hover:text-red-400 transition-colors">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
