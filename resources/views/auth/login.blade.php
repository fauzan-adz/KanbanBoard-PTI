@extends('layouts.app')

@section('title', 'Masuk - KanbanUs')

@section('content')
<div class="container my-auto">
    <div class="row justify-content-center align-items-center">
        <div class="col-md-10 col-lg-8">
            <div class="card bg-white border-0 border-top border-4 border-primary shadow-sm overflow-hidden">
                <div class="row g-0">
                    <div class="col-md-7 d-flex align-items-center">
                        <div class="card-body p-4 p-md-5 w-100">
                            <form method="POST" action="{{ route('login') }}">
                                @csrf

                                <div class="text-center mb-4">
                                    <h2 class="fw-bold text-primary mb-1">Kanban<span class="text-warning">Us</span></h2>
                                    <p class="text-muted mb-0">Masuk ke akun Anda</p>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold">Alamat Email</label>
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="remember">Ingat saya</label>
                                </div>

                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <button type="submit" class="btn btn-primary px-4">Masuk</button>

                                    @if (Route::has('password.request'))
                                        <a class="btn btn-link text-primary px-0 text-decoration-none" href="{{ route('password.request') }}">
                                            Lupa kata sandi?
                                        </a>
                                    @endif
                                </div>

                                @if (Route::has('register'))
                                    <div class="text-center text-muted small mt-4 pt-3 border-top">
                                        Belum punya akun?
                                        <a href="{{ route('register') }}" class="fw-semibold text-primary text-decoration-none">Daftar sekarang</a>
                                    </div>
                                @endif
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
