@extends('templates.app')

@section('content')
<div class="container py-5">
    <div class="text-center">
        <h1 class="fw-bold mb-3">Sistem Penggajian Karyawan</h1>
        <p class="lead text-muted">Selamat datang di sistem penggajian. Silakan login untuk melanjutkan.</p>
    </div>

    <div class="mt-5 text-center text-muted">
        <small>&copy; {{ date('Y') }} Sistem Penggajian Karyawan</small>
    </div>
</div>
@endsection
