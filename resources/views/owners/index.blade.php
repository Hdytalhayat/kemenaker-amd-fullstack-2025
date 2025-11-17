@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Data Pemilik</h1>
        {{-- Tombol Tambah bisa ditambahkan di sini jika ada fitur create --}}
        {{-- <a href="{{ route('owners.create') }}" class="btn btn-primary">Tambah Pemilik</a> --}}
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>No. Telepon</th>
                        <th>Alamat</th>
                        <th>Status Verifikasi</th>
                        <th>Jumlah Hewan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($owners as $owner)
                        <tr>
                            <td>{{ $owner->name }}</td>
                            <td>{{ $owner->phone_number }}</td>
                            <td>{{ $owner->address }}</td>
                            <td>
                                @if($owner->phone_verified_at)
                                    <span class="badge bg-success">Terverifikasi</span>
                                @else
                                    <span class="badge bg-warning">Belum Verifikasi</span>
                                @endif
                            </td>
                            <td>{{ $owner->pets_count }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada data pemilik.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection