@extends('layouts.base')

@section('title', 'Unirse al Juego')

@section('body')
<div class="min-h-screen flex flex-col items-center justify-center p-4 relative overflow-hidden">
    {{-- Background --}}
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-purple-600/20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-cyan-600/20 rounded-full blur-3xl animate-pulse" style="animation-delay:1s;"></div>
    </div>

    <div class="relative w-full max-w-sm text-center">
        <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-gradient-to-br from-cyan-500 to-purple-600 mb-6">
            <svg class="w-10 h-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
        </div>
        <h1 class="text-4xl font-outfit font-black bg-gradient-to-r from-cyan-400 to-purple-400 bg-clip-text text-transparent mb-2">QuizBattle</h1>
        <p class="text-slate-400 mb-8">Ingresa el código del juego</p>

        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm">
                @foreach($errors->all() as $e) <p>{{ $e }}</p> @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('play.join.submit') }}">
            @csrf
            <input type="text" name="code" maxlength="6" required autofocus
                class="w-full text-center text-4xl font-outfit font-black tracking-[0.4em] bg-slate-900/50 border border-slate-700 rounded-2xl px-6 py-5 text-white placeholder-slate-600 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 outline-none transition-all"
                placeholder="000000" value="{{ old('code') }}" inputmode="numeric" pattern="[0-9]{6}">
            <button type="submit" class="btn-primary w-full text-xl py-4 mt-4">
                🎮 ¡ENTRAR!
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-slate-800 flex justify-between items-center text-sm text-slate-500">
            <span>{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="text-slate-400 hover:text-red-400 transition-colors">Salir</button>
            </form>
        </div>
    </div>
</div>
@endsection
