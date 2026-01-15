@extends('layouts.app')

@section('title', 'Edit Jenis Sepeda')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Jenis Sepeda</h3>
                    <div class="card-tools">
                        <a href="{{ route('jenis-sepeda.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <form action="{{ route('jenis-sepeda.update', $jenisSepeda) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="nama_jenis">Nama Jenis Sepeda *</label>
                            <input type="text" class="form-control @error('nama_jenis') is-invalid @enderror"
                                   id="nama_jenis" name="nama_jenis" value="{{ old('nama_jenis', $jenisSepeda->nama_jenis) }}" required>
                            @error('nama_jenis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="tarif_per_jam">Tarif per Jam (Rp) *</label>
                            <input type="number" class="form-control @error('tarif_per_jam') is-invalid @enderror"
                                   id="tarif_per_jam" name="tarif_per_jam" value="{{ old('tarif_per_jam', $jenisSepeda->tarif_per_jam) }}"
                                   step="0.01" min="0" required>
                            @error('tarif_per_jam')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="deskripsi">Deskripsi</label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                                      id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $jenisSepeda->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update
                        </button>
                        <a href="{{ route('jenis-sepeda.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
