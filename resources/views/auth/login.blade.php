@extends('layouts.app')

@section('title', 'Masuk - ' . config('app.name'))

@section('content')
<div class="container my-auto">
    <div class="row justify-content-center align-items-center">
        <div class="col-md-10 col-lg-8">
            <div class="card shadow-sm overflow-hidden">
              <div class="row g-0">
                <div class="col-md-7 d-flex align-items-center">
                    <div class="card-body p-4 p-md-5 w-100">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="text-center mb-4">
                                <h2 class="fw-bold">{{ config('app.name') }}</h2>
                                <p class="text-muted">Masuk ke akun Anda</p>
                            </div>

                            <div class="mb-2">
                                <label for="email" class="form-label fw-medium">Alamat Email</label>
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
                                <button type="submit" class="btn btn-primary">Masuk</button>

                                @if (Route::has('password.request'))
                                    <a class="btn btn-link px-0" href="{{ route('password.request') }}">
                                        Lupa kata sandi?
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-md-5">
                  <img src="https://news.mit.edu/sites/default/files/styles/news_article__image_gallery/public/images/202403/MIT_Outdoor-Days-01_0.jpg?itok=wmQalbba" class="img-fluid w-100 h-100 object-fit-cover" style="min-height: 250px;" alt="Login illustration">
                </div>
              </div>
            </div>
        </div>
    </div>
</div>
@endsection
