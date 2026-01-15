@extends('layouts.app')

@section('title', 'Kelola Penyewaan')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Semua Penyewaan</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>Kode Transaksi</th>
                                <th>Penyewa</th>
                                <th>Sepeda</th>
                                <th>Tanggal Sewa</th>
                                <th>Durasi</th>
                                <th>Total Bayar</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($penyewaan as $item)
                            <tr>
                                <td>{{ $item->kode_transaksi }}</td>
                                <td>{{ $item->user->nama_lengkap }}</td>
                                <td>
                                    {{ $item->sepeda->kode_sepeda }} -
                                    {{ $item->sepeda->jenisSepeda->nama_jenis }}
                                </td>
                                <td>{{ $item->tanggal_sewa }} {{ $item->jam_sewa }}</td>
                                <td>{{ $item->durasi_jam }} jam</td>
                                <td>Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</td>
                                <td>
                                    @if($item->status == 'sewa')
                                        <span class="badge badge-warning">Disewa</span>
                                    @else
                                        <span class="badge badge-success">Dikembalikan</span>
                                        @if($item->denda > 0)
                                            <br><small class="text-danger">Denda: Rp {{ number_format($item->denda, 0, ',', '.') }}</small>
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('penyewaan.show', $item) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">Belum ada data penyewaan</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
