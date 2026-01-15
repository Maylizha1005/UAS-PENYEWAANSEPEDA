@extends('layouts.app')

@section('title', 'Edit Sepeda')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Sepeda</h3>
                    <div class="card-tools">
                        <a href="{{ route('sepeda.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <form action="{{ route('sepeda.update', $sepeda) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="kode_sepeda">Kode Sepeda *</label>
                            <input type="text" class="form-control @error('kode_sepeda') is-invalid @enderror"
                                   id="kode_sepeda" name="kode_sepeda" value="{{ old('kode_sepeda', $sepeda->kode_sepeda) }}" required>
                            @error('kode_sepeda')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="jenis_id">Jenis Sepeda *</label>
                            <select class="form-control @error('jenis_id') is-invalid @enderror"
                                    id="jenis_id" name="jenis_id" required>
                                <option value="">Pilih Jenis Sepeda</option>
                                @foreach($jenisSepedas as $jenisSepeda)
                                    <option value="{{ $jenisSepeda->id }}" {{ old('jenis_id', $sepeda->jenis_id) == $jenisSepeda->id ? 'selected' : '' }}>
                                        {{ $jenisSepeda->nama_jenis }}
                                    </option>
                                @endforeach
                            </select>
                            @error('jenis_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="merk">Merk</label>
                            <input type="text" class="form-control @error('merk') is-invalid @enderror"
                                   id="merk" name="merk" value="{{ old('merk', $sepeda->merk) }}">
                            @error('merk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="warna">Warna</label>
                            <input type="text" class="form-control @error('warna') is-invalid @enderror"
                                   id="warna" name="warna" value="{{ old('warna', $sepeda->warna) }}">
                            @error('warna')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="status">Status *</label>
                            <select class="form-control @error('status') is-invalid @enderror"
                                    id="status" name="status" required>
                                <option value="tersedia" {{ old('status', $sepeda->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="disewa" {{ old('status', $sepeda->status) == 'disewa' ? 'selected' : '' }}>Disewa</option>
                                <option value="perbaikan" {{ old('status', $sepeda->status) == 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="stok">Stok *</label>
                            <input type="number" class="form-control @error('stok') is-invalid @enderror"
                                   id="stok" name="stok" value="{{ old('stok', $sepeda->stok) }}" min="1" required>
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update
                        </button>
                        <a href="{{ route('sepeda.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
