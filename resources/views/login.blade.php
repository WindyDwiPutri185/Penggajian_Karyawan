@extends('templates.app')

@section('content')
    <div class="w-75 d-block mx-auto my-5">
        <div class="card shadow-lg">
            <div class="card-body p-5">
                <h3 class="text-center mb-4 fw-bold">Login Sistem Penggajian</h3>

                @if (Session::get('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ Session::get('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (Session::get('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ Session::get('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.auth') }}">
                    @csrf

                    <!-- Email input -->
                    <div class="mb-3">
                        @error('email')
                            <small class="text-danger d-block mb-1">{{ $message }}</small>
                        @enderror
                        <label class="form-label" for="email">Email address</label>
                        <input type="email"
                            id="email"
                            class="form-control @error('email') is-invalid @enderror"
                            name="email"
                            value="{{ old('email') }}"
                            required />
                    </div>

                    <!-- Password input -->
                    <div class="mb-3">
                        @error('password')
                            <small class="text-danger d-block mb-1">{{ $message }}</small>
                        @enderror
                        <label class="form-label" for="password">Password</label>
                        <input type="password"
                            id="password"
                            class="form-control @error('password') is-invalid @enderror"
                            name="password"
                            required />
                    </div>

                    <!-- Remember me -->
                    <div class="mb-3 form-check">
                        <input type="checkbox"
                            class="form-check-input"
                            id="remember"
                            name="remember" />
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>

                    <!-- Submit button -->
                    <button type="submit" class="btn btn-primary w-100 mb-3">Sign in</button>
                </form>
            </div>
        </div>
    </div>
@endsection
