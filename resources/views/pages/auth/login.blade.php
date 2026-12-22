@extends('layouts.guest')
@section('title', 'Login')

@section('content')
    <main class="auth">
        @include('layouts.partials.auth-preview')

        <section class="auth-form">
            <div class="auth-box">
                <h2>Halo, selamat datang!</h2>
                <p class="text-muted mb-4">Masuk dan cek kondisi warungmu hari ini.</p>

                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control"
                            required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>

                    <div class="d-flex justify-content-between mb-4">
                        <label><input type="checkbox" name="remember"> Ingat saya</label>
                        <label><input type="checkbox" id="show-password"> Lihat password</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Masuk ke warung</button>
                </form>

                <p class="text-center mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar warung</a></p>
            </div>
        </section>
    </main>
@endsection
