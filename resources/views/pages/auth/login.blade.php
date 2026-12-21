@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    <main class="auth">
        <section class="auth-preview">
            <div class="auth-logo">🍜 WarungStock</div>
            <h1>Warung ramai, stok tetap terkendali.</h1>
            <p>Dari bahan di dapur sampai menu di meja, semuanya tercatat di satu tempat.</p>

            <div class="preview-grid">
                <div class="preview-card"><span>Total bahan</span><strong>24</strong></div>
                <div class="preview-card danger"><span>Stok menipis</span><strong>3</strong></div>
            </div>
            <div class="preview-card">
                <span>Penjualan 7 hari</span>
                <div class="preview-bars" aria-hidden="true">
                    <i style="height:40%"></i><i style="height:65%"></i><i style="height:50%"></i><i style="height:75%"></i>
                    <i style="height:60%"></i><i style="height:90%"></i><i style="height:80%"></i>
                </div>
            </div>
            <small>Ilustrasi tampilan, bukan data asli.</small>
        </section>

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
                            placeholder="nama@email.com" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="Masukkan password" required>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <label><input type="checkbox" name="remember"> Ingat saya</label>
                        <label><input type="checkbox"
                                onclick="document.getElementById('password').type = this.checked ? 'text' : 'password'">
                            Lihat password</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Masuk ke warung</button>
                </form>
            </div>
        </section>
    </main>
@endsection
