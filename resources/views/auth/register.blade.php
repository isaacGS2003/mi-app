@extends('layouts.auth')

@section('title', 'Registro')
@section('auth-subtitle', 'Crea tu cuenta para jugar')

@section('auth-content')
<form method="POST" action="{{ route('register') }}" class="space-y-5">
    @csrf
    <div>
        <label for="name" class="block text-sm font-medium text-slate-300 mb-2">Nombre</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
            class="input-field" placeholder="Tu nombre">
    </div>
    <div>
        <label for="email" class="block text-sm font-medium text-slate-300 mb-2">Correo electrónico</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required
            class="input-field" placeholder="tu@email.com">
    </div>
    <div>
        <label for="password" class="block text-sm font-medium text-slate-300 mb-2">Contraseña</label>
        <input type="password" id="password" name="password" required
            class="input-field" placeholder="••••••••">
    </div>
    <div>
        <label for="password_confirmation" class="block text-sm font-medium text-slate-300 mb-2">Confirmar contraseña</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required
            class="input-field" placeholder="••••••••">
    </div>
    <button type="submit" class="btn-primary w-full">
        Crear Cuenta
    </button>
</form>
<p class="text-center text-sm text-slate-400 mt-6">
    ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="text-cyan-400 hover:text-cyan-300 font-medium transition-colors">Inicia sesión</a>
</p>
@endsection
