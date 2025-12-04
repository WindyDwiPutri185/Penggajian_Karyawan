@extends('templates.app')

@section('content')
<div class="container mt-4">
    <a href="{{ route('staff.dashboard') }}" class="btn btn-danger ms-2">Kembali ke Dashboard</a>
    <h3 class="text-center mb-4">Profil Saya</h3>

    {{-- Alert Success --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">

        {{-- Update Profil --}}
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Informasi Pribadi</h5>
                </div>
                <div class="card-body">

                    <form action="{{ route('staff.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="name" class="form-control" value="{{ $staff->name }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ $staff->email }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No. HP</label>
                            <input type="text" name="phone" class="form-control" value="{{ $staff->phone }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="address" class="form-control" rows="3">{{ $staff->address }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            Simpan Perubahan
                        </button>
                    </form>

                </div>
            </div>
        </div>

        {{-- Update Password --}}
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning">
                    <h5 class="mb-0">Ganti Password</h5>
                </div>

                <div class="card-body">

                    <form action="{{ route('staff.profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="password" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-warning w-100 text-white">
                            Ubah Password
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
