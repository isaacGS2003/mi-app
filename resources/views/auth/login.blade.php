@extends('layouts.auth')

@section('title', 'Iniciar Sesión')
@section('auth-subtitle', 'Inicia sesión para continuar')

@section('auth-content')
<form method="POST" action="{{ route('login') }}" class="space-y-5">
    @csrf
    <div>
        <label for="email" class="block text-sm font-medium text-slate-300 mb-2">Correo electrónico</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
            class="input-field" placeholder="tu@email.com">
    </div>
    <div>
        <label for="password" class="block text-sm font-medium text-slate-300 mb-2">Contraseña</label>
        <input type="password" id="password" name="password" required
            class="input-field" placeholder="••••••••">
    </div>
    <div class="flex items-center">
        <input type="checkbox" id="remember" name="remember" class="w-4 h-4 rounded bg-slate-800 border-slate-700 text-cyan-500 focus:ring-cyan-500/20">
        <label for="remember" class="ml-2 text-sm text-slate-400">Recordarme</label>
    </div>
    <button type="submit" class="btn-primary w-full">
        Iniciar Sesión
    </button>
</form>
<p class="text-center text-sm text-slate-400 mt-6">
    ¿No tienes cuenta? <a href="{{ route('register') }}" class="text-cyan-400 hover:text-cyan-300 font-medium transition-colors">Regístrate</a>
</p>
@endsection
