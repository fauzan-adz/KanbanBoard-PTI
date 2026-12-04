@extends('layouts.app')

@section('title', 'Daftar - KanbanUs')

@section('content')
<div class="container my-auto">
    <div class="row justify-content-center align-items-center">
        <div class="col-md-10 col-lg-8">
            <div class="card bg-white border-0 border-top border-4 border-primary shadow-sm overflow-hidden">
                <div class="row g-0">
                    <div class="col-md-7 d-flex align-items-center">
                        <div class="card-body p-4 p-md-5 w-100">
                            <form method="POST" action="{{ route('register') }}">
                                @csrf

                                <div class="text-center mb-4">
                                    <h2 class="fw-bold text-primary mb-1">Kanban<span class="text-warning">Us</span></h2>
                                    <p class="text-muted mb-0">Buat akun baru</p>
                                </div>

                                <div class="mb-3">
                                    <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="username" class="form-label fw-semibold">Username</label>
                                    <input id="username" type="text" class="form-control @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" placeholder="contoh: budi_kasir" required autocomplete="username">

                                    @error('username')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold">Alamat Email</label>
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="password-confirm" class="form-label fw-semibold">Konfirmasi Kata Sandi</label>
                                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                                </div>

                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4">
                                    <button type="submit" class="btn btn-primary px-4">Daftar</button>
                                    <span class="text-muted small">
                                        Sudah punya akun?
                                        <a href="{{ route('login') }}" class="fw-semibold text-primary text-decoration-none">Masuk</a>
                                    </span>
                                </div>
                            </form>
                        </div>
                    </div>

                    @include('auth.partials.brand-panel')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
