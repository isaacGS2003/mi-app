@extends('layouts.admin')

@section('title', 'Agregar Pregunta')
@section('header', 'Agregar Pregunta a: ' . $quiz->title)

@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('admin.questions.store', $quiz) }}" class="glass-card p-8 space-y-6">
        @csrf
        <div>
            <label for="question_text" class="block text-sm font-medium text-slate-300 mb-2">Pregunta</label>
            <textarea id="question_text" name="question_text" rows="3" required class="input-field" placeholder="Escribe la pregunta...">{{ old('question_text') }}</textarea>
            @error('question_text') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach(['a' => 'Opción A', 'b' => 'Opción B', 'c' => 'Opción C', 'd' => 'Opción D'] as $key => $label)
                <div>
                    <label for="option_{{ $key }}" class="block text-sm font-medium text-slate-300 mb-2">{{ $label }}</label>
                    <input type="text" id="option_{{ $key }}" name="option_{{ $key }}" value="{{ old('option_'.$key) }}" required class="input-field" placeholder="{{ $label }}">
                    @error('option_'.$key) <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            @endforeach
        </div>
        <div>
            <label for="correct_option" class="block text-sm font-medium text-slate-300 mb-2">Respuesta Correcta</label>
            <select id="correct_option" name="correct_option" required class="input-field w-48">
                <option value="">Seleccionar...</option>
                <option value="a" {{ old('correct_option') === 'a' ? 'selected' : '' }}>A</option>
                <option value="b" {{ old('correct_option') === 'b' ? 'selected' : '' }}>B</option>
                <option value="c" {{ old('correct_option') === 'c' ? 'selected' : '' }}>C</option>
                <option value="d" {{ old('correct_option') === 'd' ? 'selected' : '' }}>D</option>
            </select>
            @error('correct_option') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="flex gap-3">
            <button type="submit" class="btn-primary">Agregar Pregunta</button>
            <a href="{{ route('admin.quizzes.edit', $quiz) }}" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
