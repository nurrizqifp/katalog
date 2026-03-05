@extends('layouts.app')

@section('title', 'Daftar | Katalog')
@section('meta_description', 'Mendaftar ke Katalog')

@section('content')
<div class="container">
    <div class="auth-card">
        <h1 class="auth-title">Daftar</h1>

        @if($errors->any())
            <div class="alert alert-error">
                <ul style="margin:0; padding-left: 1rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label class="form-label" for="name">Nama Lengkap</label>
                <input
                    id="name"
                    class="form-input"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label class="form-label" for="username">Username</label>
                <input
                    id="username"
                    class="form-input"
                    type="text"
                    name="username"
                    value="{{ old('username') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input
                    id="email"
                    class="form-input"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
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
                >
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                <input
                    id="password_confirmation"
                    class="form-input"
                    type="password"
                    name="password_confirmation"
                    required
                >
            </div>

            <button id="register-submit" type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:0.5rem;">
                Daftar
            </button>
            
            <div style="text-align:center; margin-top: 1rem;">
                <p>Sudah punya akun? <a href="{{ route('login') }}" style="color: var(--primary);">Masuk disini</a></p>
            </div>
        </form>
    </div>
</div>
@endsection
