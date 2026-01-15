@extends('layouts.app')

@section('title', 'Pengembalian Sepeda')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Pengembalian Sepeda</h3>
                    <div class="card-tools">
                        <a href="{{ route('penyewaan.show', $penyewaan) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h5>Detail Penyewaan</h5>
                        <p><strong>Kode Transaksi:</strong> {{ $penyewaan->kode_transaksi }}</p>
                        <p><strong>Sepeda:</strong> {{ $penyewaan->sepeda->kode_sepeda }} - {{ $penyewaan->sepeda->jenisSepeda->nama_jenis }}</p>
                        <p><strong>Tanggal Sewa:</strong> {{ $penyewaan->tanggal_sewa }} {{ $penyewaan->jam_sewa }}</p>
                        <p><strong>Durasi:</strong> {{ $penyewaan->durasi_jam }} jam</p>
                        <p><strong>Total Bayar:</strong> Rp {{ number_format($penyewaan->total_bayar, 0, ',', '.') }}</p>
                    </div>

                    <form action="{{ route('penyewaan.return-bike', $penyewaan) }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal_kembali">Tanggal Pengembalian</label>
                                    <input type="date" name="tanggal_kembali" id="tanggal_kembali"
                                           class="form-control @error('tanggal_kembali') is-invalid @enderror"
                                           value="{{ old('tanggal_kembali', date('Y-m-d')) }}" required>
                                    @error('tanggal_kembali')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="jam_kembali">Jam Pengembalian</label>
                                    <input type="time" name="jam_kembali" id="jam_kembali"
                                           class="form-control @error('jam_kembali') is-invalid @enderror"
                                           value="{{ old('jam_kembali', date('H:i')) }}" required>
                                    @error('jam_kembali')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning">
                            <strong>Perhatian:</strong> Denda akan dikenakan jika pengembalian terlambat (50% dari tarif per jam untuk setiap jam keterlambatan).
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check"></i> Kembalikan Sepeda
                            </button>
                            <a href="{{ route('penyewaan.show', $penyewaan) }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
