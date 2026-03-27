@extends('layouts.admin')

@section('title', 'Crear Quiz')
@section('header', 'Crear Quiz')

@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('admin.quizzes.store') }}" class="glass-card p-8 space-y-6">
        @csrf
        <div>
            <label for="title" class="block text-sm font-medium text-slate-300 mb-2">Título del Quiz</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" required
                class="input-field" placeholder="Ej: Quiz de Cultura General">
            @error('title') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="description" class="block text-sm font-medium text-slate-300 mb-2">Descripción (opcional)</label>
            <textarea id="description" name="description" rows="3"
                class="input-field" placeholder="Describe el tema del quiz">{{ old('description') }}</textarea>
            @error('description') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="time_per_question" class="block text-sm font-medium text-slate-300 mb-2">Tiempo por pregunta (segundos)</label>
            <input type="number" id="time_per_question" name="time_per_question" value="{{ old('time_per_question', 15) }}" min="5" max="60" required
                class="input-field w-32">
            @error('time_per_question') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="flex gap-3">
            <button type="submit" class="btn-primary">Crear Quiz</button>
            <a href="{{ route('admin.quizzes.index') }}" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
