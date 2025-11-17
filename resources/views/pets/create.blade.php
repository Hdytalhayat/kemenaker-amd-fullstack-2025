@extends('layouts.app')

@section('content')
    <h1>Tambah Data Hewan Baru</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('pets.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="owner_id" class="form-label">Pilih Pemilik</label>
                    <select class="form-select @error('owner_id') is-invalid @enderror" id="owner_id" name="owner_id" required>
                        <option value="">-- Pilih Pemilik Terverifikasi --</option>
                        @foreach($verifiedOwners as $owner)
                            <option value="{{ $owner->id }}" {{ old('owner_id') == $owner->id ? 'selected' : '' }}>
                                {{ $owner->name }} ({{ $owner->phone_number }})
                            </option>
                        @endforeach
                    </select>
                    @error('owner_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="pet_data" class="form-label">Data Hewan</label>
                    <input type="text" class="form-control @error('pet_data') is-invalid @enderror @if($errors->has('name') || $errors->has('age_in_years')) is-invalid @endif" 
                           id="pet_data" name="pet_data" value="{{ old('pet_data') }}" 
                           placeholder="Contoh: Milo Kucing 2Tahun 4.5kg" required>
                    <div class="form-text">
                        Format: NAMA_HEWAN[spasi]JENIS[spasi]USIA[spasi]BERAT
                    </div>
                    @error('pet_data')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @endif
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @endif
                     @error('age_in_years')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @endif
                     @error('weight_in_kg')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary">Simpan Data Hewan</button>
                <a href="{{ route('pets.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection