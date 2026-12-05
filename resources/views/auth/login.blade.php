@extends('layouts.app')
@section('title','Masuk')
@section('eyebrow','MASUK')
@section('content')
<div class="auth-wrap"><div class="auth-card"><span class="eyebrow">SELAMAT DATANG KEMBALI</span><h1>Masuk ke akunmu</h1><p class="muted">Lanjutkan pengalaman bermain di Gaming House.</p>
<form method="POST" action="{{ route('login.post') }}" class="form-stack">@csrf
<label>Email<input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus></label>
<label>Kata sandi<input type="password" name="password" placeholder="Masukkan kata sandi" required></label>
<label class="check"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
<button class="button full">Masuk ke akun <span>→</span></button></form>
<p class="auth-foot">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p></div><div class="auth-aside"><span class="eyebrow">YOUR NEXT GAME STARTS HERE</span><h2>Waktu bermain<br>lebih berkesan.</h2><p>Temukan station favoritmu, atur jadwal, dan nikmati pengalaman gaming yang nyaman.</p></div></div>
@endsection
