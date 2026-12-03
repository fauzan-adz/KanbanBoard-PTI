@extends('layouts.app')

@section('title', 'Daftar - ' . config('app.name'))

@section('content')
<div class="container my-auto">
    <div class="row justify-content-center align-items-center">
        <div class="col-md-10 col-lg-8">
            <div class="card shadow-sm overflow-hidden">
                <div class="row g-0">
                    <div class="col-md-7 d-flex align-items-center">
                        <div class="card-body p-4 p-md-5 w-100">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="text-center mb-4">
                            <h2 class="fw-bold">{{ config('app.name') }}</h2>
                            <p class="text-muted">Buat akun baru</p>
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
                            <input id="username" type="text" class="form-control @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" placeholder="isi username disini..." required autocomplete="username">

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

                        <div class="mb-2">
                                <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                                <label for="password-confirm" class="form-label fw-semibold">Konfirmasi Kata Sandi</label>
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">Daftar</button>
                            <span class="text-muted small">
                                Sudah punya akun?
                                <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Masuk</a>
                            </span>
                        </div>
                    </form>
                </div>
                    </div>
                    <div class="col-md-5">
                        <img src="https://news.mit.edu/sites/default/files/styles/news_article__image_gallery/public/images/202403/MIT_Outdoor-Days-01_0.jpg?itok=wmQalbba" class="img-fluid w-100 h-100 object-fit-cover" style="min-height: 250px;" alt="Register illustration">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
