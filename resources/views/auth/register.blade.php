@extends('layouts.app')
@section('title','Daftar akun')
@section('eyebrow','DAFTAR')
@section('content')
<div class="auth-wrap"><div class="auth-card"><span class="eyebrow">MULAI BERMAIN</span><h1>Buat akun baru</h1><p class="muted">Daftar sebagai pelanggan Gaming House.</p>
<form method="POST" action="{{ route('register.post') }}" class="form-stack">@csrf
<label>Nama lengkap<input name="name" value="{{ old('name') }}" placeholder="Nama kamu" required></label>
<label>Email<input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required></label>
<label>Nomor telepon <span class="muted">(opsional)</span><input name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx"></label>
<label>Kata sandi<input type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter"></label>
<label>Konfirmasi kata sandi<input type="password" name="password_confirmation" required placeholder="Ulangi kata sandi"></label>
<button class="button full">Buat akun <span>→</span></button></form>
<p class="auth-foot">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p></div><div class="auth-aside"><span class="eyebrow">GAMING HOUSE</span><h2>Siap untuk<br>level berikutnya?</h2><p>Booking gaming station dengan mudah. Pilih kategori dan waktu bermain yang paling pas.</p></div></div>
@endsection
