@extends('layouts.app')

@section('title', 'Login | Katalog')
@section('meta_description', 'Login ke Katalog')

@section('content')
<div class="container">
    <div class="auth-card">
        <h1 class="auth-title">Masuk</h1>

        @if($errors->any())
            <div class="alert alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <input type="hidden" name="redirect_to" value="{{ $redirect }}">

            <div class="form-group">
                <label class="form-label" for="username">Username</label>
                <input
                    id="username"
                    class="form-input"
                    type="text"
                    name="username"
                    value="{{ old('username') }}"
                    required
                    autocomplete="username"
                    autofocus
                >
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input
                    id="password"
                    class="form-input"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                >
            </div>

            <button id="login-submit" type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:0.5rem;">
                Masuk
            </button>

            <div style="text-align:center; margin-top: 1rem;">
                <p>Belum punya akun? <a href="{{ route('register') }}" style="color: var(--primary);">Daftar disini</a></p>
            </div>
        </form>
    </div>
</div>
@endsection
