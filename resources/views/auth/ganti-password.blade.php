@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header text-white rounded-top-4" style="background-color: #2d6a4f;">
            <h3 class="mb-0">
                <i class="bi bi-key-fill me-2"></i> Ganti Password
            </h3>
        </div>
        <div class="card-body" style="background-color: #f6fff8;">

            {{-- Pesan Sukses --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert" style="background-color: #d8f3dc; color: #081c15;">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Form Ganti Password --}}
            <form action="{{ route('ganti-password') }}" method="POST">
                @csrf

                {{-- Password Lama --}}
                <div class="mb-3 row align-items-center">
                    <label for="password_lama" class="col-sm-3 col-form-label fw-semibold" style="color: #2d6a4f;">
                        <i class="bi bi-lock-fill me-1"></i> Password Lama
                    </label>
                    <div class="col-sm-6">
                        <input type="password" id="password_lama" name="password_lama" 
                               class="form-control form-control-lg border-success @error('password_lama') is-invalid @enderror"
                               placeholder="Masukkan Password Lama" required>
                        @error('password_lama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Password Baru --}}
                <div class="mb-3 row align-items-center">
                    <label for="password_baru" class="col-sm-3 col-form-label fw-semibold" style="color: #2d6a4f;">
                        <i class="bi bi-shield-lock-fill me-1"></i> Password Baru
                    </label>
                    <div class="col-sm-6">
                        <input type="password" id="password_baru" name="password_baru" 
                               class="form-control form-control-lg border-success @error('password_baru') is-invalid @enderror"
                               placeholder="Masukkan Password Baru" required>
                        @error('password_baru')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Konfirmasi Password Baru --}}
                <div class="mb-3 row align-items-center">
                    <label for="password_baru_confirmation" class="col-sm-3 col-form-label fw-semibold" style="color: #2d6a4f;">
                        <i class="bi bi-shield-check me-1"></i> Konfirmasi Password
                    </label>
                    <div class="col-sm-6">
                        <input type="password" id="password_baru_confirmation" name="password_baru_confirmation" 
                               class="form-control form-control-lg border-success" placeholder="Ulangi Password Baru" required>
                    </div>
                </div>

                {{-- Tombol Simpan --}}
                <div class="text-center mt-4">
                    <button type="submit" class="btn px-5 py-2 rounded-pill shadow-sm text-white" 
                            style="background-color: #2d6a4f; border: none;">
                        <i class="bi bi-save-fill me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
