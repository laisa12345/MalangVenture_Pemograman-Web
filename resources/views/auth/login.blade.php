@extends('layouts.app')
@section('title','Login')
@section('content')
<div class="auth-wrap"><div class="auth-card"><span class="eyebrow">WELCOME BACK</span><h1>Masuk ke <span class="text-blue">MalangVenture</span></h1><p class="muted">Lanjutkan rencana perjalanan Anda.</p>
<form method="POST" action="{{ route('login.submit') }}" class="stack-form">@csrf
<label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
<label>Password<input type="password" name="password" required></label>
<label class="check-line"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
<button class="btn btn-primary full" type="submit">Login</button></form>
<p class="form-hint">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
</div></div>
@endsection
