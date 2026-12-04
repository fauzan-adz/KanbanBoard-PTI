@extends('layouts.app')

@section('title', 'Reset Kata Sandi - KanbanUs')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card bg-white border-0 shadow-sm overflow-hidden">
                <div class="card-header bg-primary text-white border-bottom border-3 border-warning fw-semibold py-3">Reset Kata Sandi</div>

                <div class="card-body p-4">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <p class="text-muted small mb-3">
                        Masukkan alamat email akun Anda. Kami akan mengirimkan link untuk membuat kata sandi baru.
                    </p>

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Alamat Email</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Kirim Link Reset</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
