@extends('layouts.admin')

@section('title', 'Editar Pregunta')
@section('header', 'Editar Pregunta')

@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('admin.questions.update', [$quiz, $question]) }}" class="glass-card p-8 space-y-6">
        @csrf
        @method('PUT')
        <div>
            <label for="question_text" class="block text-sm font-medium text-slate-300 mb-2">Pregunta</label>
            <textarea id="question_text" name="question_text" rows="3" required class="input-field">{{ old('question_text', $question->question_text) }}</textarea>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach(['a' => 'Opción A', 'b' => 'Opción B', 'c' => 'Opción C', 'd' => 'Opción D'] as $key => $label)
                <div>
                    <label for="option_{{ $key }}" class="block text-sm font-medium text-slate-300 mb-2">{{ $label }}</label>
                    <input type="text" id="option_{{ $key }}" name="option_{{ $key }}" value="{{ old('option_'.$key, $question->{'option_'.$key}) }}" required class="input-field">
                </div>
            @endforeach
        </div>
        <div>
            <label for="correct_option" class="block text-sm font-medium text-slate-300 mb-2">Respuesta Correcta</label>
            <select id="correct_option" name="correct_option" required class="input-field w-48">
                @foreach(['a', 'b', 'c', 'd'] as $opt)
                    <option value="{{ $opt }}" {{ old('correct_option', $question->correct_option) === $opt ? 'selected' : '' }}>{{ strtoupper($opt) }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="btn-primary">Guardar Cambios</button>
            <a href="{{ route('admin.quizzes.edit', $quiz) }}" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
