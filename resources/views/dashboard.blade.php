@extends('layouts.app')

@section('content')
    <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container-fluid py-5">
            <h1 class="display-5 fw-bold">Selamat Datang di PetCare+</h1>
            <p class="col-md-8 fs-4">
                Aplikasi Manajemen Klinik Hewan. Silakan gunakan navigasi di atas untuk mengelola data hewan,
                pemilik, dan catatan pemeriksaan.
            </p>
        </div>
    </div>

    <div class="row align-items-md-stretch">
        <div class="col-md-6">
            <div class="h-100 p-5 text-bg-dark rounded-3">
                <h2>Kelola Data Hewan</h2>
                <p>Tambah, lihat, dan kelola semua data hewan peliharaan yang terdaftar di klinik.</p>
                <a href="{{ route('pets.index') }}" class="btn btn-outline-light" type="button">Lihat Data Hewan</a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="h-100 p-5 bg-light border rounded-3">
                <h2>Kelola Pemilik</h2>
                <p>Lihat dan kelola data pemilik hewan. Pastikan nomor telepon terverifikasi agar bisa mendaftarkan hewan.</p>
                <a href="{{ route('owners.index') }}" class="btn btn-outline-secondary" type="button">Lihat Data Pemilik</a>
            </div>
        </div>
    </div>
@endsection