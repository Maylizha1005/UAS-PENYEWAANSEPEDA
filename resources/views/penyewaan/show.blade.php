@extends('layouts.app')

@section('title', 'Detail Penyewaan')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Detail Penyewaan</h3>
                    <div class="card-tools">
                        <a href="{{ route('penyewaan.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Informasi Penyewaan</h5>
                            <table class="table table-sm">
                                <tr>
                                    <th>Kode Transaksi:</th>
                                    <td>{{ $penyewaan->kode_transaksi }}</td>
                                </tr>
                                <tr>
                                    <th>Sepeda:</th>
                                    <td>{{ $penyewaan->sepeda->kode_sepeda }} - {{ $penyewaan->sepeda->jenisSepeda->nama_jenis }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Sewa:</th>
                                    <td>{{ $penyewaan->tanggal_sewa }} {{ $penyewaan->jam_sewa }}</td>
                                </tr>
                                <tr>
                                    <th>Durasi:</th>
                                    <td>{{ $penyewaan->durasi_jam }} jam</td>
                                </tr>
                                <tr>
                                    <th>Total Bayar:</th>
                                    <td>Rp {{ number_format($penyewaan->total_bayar, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td>
                                        @if($penyewaan->status == 'sewa')
                                            <span class="badge badge-warning">Disewa</span>
                                        @else
                                            <span class="badge badge-success">Dikembalikan</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Informasi Pengembalian</h5>
                            @if($penyewaan->status == 'kembali')
                                <table class="table table-sm">
                                    <tr>
                                        <th>Tanggal Kembali:</th>
                                        <td>{{ $penyewaan->tanggal_kembali }} {{ $penyewaan->jam_kembali }}</td>
                                    </tr>
                                    <tr>
                                        <th>Denda:</th>
                                        <td>Rp {{ number_format($penyewaan->denda, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Total Pembayaran:</th>
                                        <td>Rp {{ number_format($penyewaan->total_bayar + $penyewaan->denda, 0, ',', '.') }}</td>
                                    </tr>
                                </table>
                            @else
                                <p class="text-muted">Sepeda belum dikembalikan</p>
                                <a href="{{ route('penyewaan.return', $penyewaan) }}" class="btn btn-warning">
                                    <i class="fas fa-undo"></i> Kembalikan Sekarang
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
