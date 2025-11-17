@extends('layouts.app')

@section('content')
    <h1>Form Pemeriksaan Baru</h1>
    <p class="text-muted">Lengkapi form di bawah ini untuk mencatat data pemeriksaan hewan.</p>
    <hr>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('checkups.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="pet_id" class="form-label">Pilih Hewan</label>
                        <select class="form-select @error('pet_id') is-invalid @enderror" id="pet_id" name="pet_id" required>
                            <option value="" disabled selected>-- Pilih Hewan --</option>
                            @foreach($pets as $pet)
                                <option value="{{ $pet->id }}" {{ old('pet_id') == $pet->id ? 'selected' : '' }}>
                                    {{ $pet->registration_code }} - {{ $pet->name }} (Pemilik: {{ $pet->owner->name }})
                                </option>
                            @endforeach
                        </select>
                        @error('pet_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="treatment_id" class="form-label">Jenis Perawatan</label>
                        <select class="form-select @error('treatment_id') is-invalid @enderror" id="treatment_id" name="treatment_id" required>
                            <option value="" disabled selected>-- Pilih Perawatan --</option>
                            @foreach($treatments as $treatment)
                                <option value="{{ $treatment->id }}" {{ old('treatment_id') == $treatment->id ? 'selected' : '' }}>
                                    {{ $treatment->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('treatment_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="checkup_date" class="form-label">Tanggal Pemeriksaan</label>
                    <input type="date" class="form-control @error('checkup_date') is-invalid @enderror" 
                           id="checkup_date" name="checkup_date" value="{{ old('checkup_date', now()->format('Y-m-d')) }}" required>
                    @error('checkup_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label">Catatan Dokter (Opsional)</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="4" placeholder="Contoh: Hewan dalam kondisi sehat, nafsu makan baik. Diberikan vitamin tambahan.">{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Simpan Catatan</button>
                    <a href="{{ route('checkups.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection