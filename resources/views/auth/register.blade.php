@extends('layouts.app')
@section('title','Daftar')
@section('content')
<div class="auth-wrap"><div class="auth-card"><span class="eyebrow">JOIN THE ADVENTURE</span><h1>Buat <span class="text-blue">Akun</span></h1>
<form method="POST" action="{{ route('register.submit') }}" class="stack-form">@csrf
<label>Nama lengkap<input type="text" name="name" value="{{ old('name') }}" required></label>
<label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
<label>Nomor telepon<input type="text" name="phone" value="{{ old('phone') }}"></label>
<label>Password<input type="password" name="password" required minlength="8"></label>
<label>Konfirmasi password<input type="password" name="password_confirmation" required></label>
<button class="btn btn-primary full" type="submit">Buat Akun</button></form>
<p class="form-hint">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
</div></div>
@endsection
