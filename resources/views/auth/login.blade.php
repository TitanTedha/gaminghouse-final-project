@extends('layouts.app')

@section('title', 'Login — GamingHouse')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-1">Masuk ke Akun</h4>
                <p class="text-muted small mb-4">Kelola atau pesan station gaming favorit Anda.</p>

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label small" for="remember">Ingat saya</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>

                <p class="text-center small mt-3 mb-0">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
                </p>
            </div>
        </div>

        <div class="card border-0 bg-white shadow-sm mt-3">
            <div class="card-body small text-muted">
                <strong>Akun Demo Seeder (Password: <code>password123</code>):</strong>
                <ul class="mb-0 mt-1">
                    <li>Superadmin: <code>superadmin@gaminghouse.com</code></li>
                    <li>Admin: <code>admin@gaminghouse.com</code></li>
                    <li>User: <code>user@gaminghouse.com</code></li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
