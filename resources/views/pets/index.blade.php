@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Data Hewan</h1>
        <a href="{{ route('pets.create') }}" class="btn btn-primary">Tambah Hewan Baru</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Kode Reg.</th>
                        <th>Nama Hewan</th>
                        <th>Jenis</th>
                        <th>Usia</th>
                        <th>Berat</th>
                        <th>Pemilik</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pets as $pet)
                        <tr>
                            <td>{{ $pet->registration_code }}</td>
                            <td>{{ $pet->name }}</td>
                            <td>{{ $pet->type }}</td>
                            <td>{{ $pet->age_in_years }} Tahun</td>
                            <td>{{ $pet->weight_in_kg }} Kg</td>
                            <td>{{ $pet->owner->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data hewan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection