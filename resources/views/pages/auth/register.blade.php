@extends('layouts.guest')
@section('title', 'Daftar')

@section('content')
    <main class="auth">
        @include('layouts.partials.auth-preview')

        <section class="auth-form">
            <div class="auth-box">
                <h2>Buka warung digitalmu</h2>
                <p class="text-muted mb-4">Daftar sekali, langsung bisa kelola stok.</p>

                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="nama_warung" class="form-label">Nama warung</label>
                        <input type="text" id="nama_warung" name="nama_warung" value="{{ old('nama_warung') }}"
                            class="form-control" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama kamu</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Ulangi password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
                            required>
                    </div>

                    <div class="mb-4">
                        <label><input type="checkbox" id="show-password"> Lihat password</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Daftar warung</button>
                </form>

                <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
            </div>
        </section>
    </main>
@endsection
