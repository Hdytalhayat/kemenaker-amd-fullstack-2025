@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Riwayat Pemeriksaan Hewan</h1>
        <a href="{{ route('checkups.create') }}" class="btn btn-primary">Catat Pemeriksaan Baru</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Nama Hewan</th>
                        <th scope="col">Pemilik</th>
                        <th scope="col">Jenis Perawatan</th>
                        <th scope="col">Catatan Dokter</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($checkups as $checkup)
                        <tr>
                            <td>{{ $checkup->checkup_date->format('d F Y') }}</td>
                            <td>{{ $checkup->pet->name }} ({{ $checkup->pet->type }})</td>
                            <td>{{ $checkup->pet->owner->name }}</td>
                            <td>{{ $checkup->treatment->name }}</td>
                            <td>{{ $checkup->notes ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada riwayat pemeriksaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $checkups->links() }}
            </div>
        </div>
    </div>
@endsection