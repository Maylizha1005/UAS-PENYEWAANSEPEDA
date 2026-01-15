@extends('layouts.app')

@section('title', 'Daftar Penyewaan')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Penyewaan Saya</h3>
                    <div class="card-tools">
                        <a href="{{ route('penyewaan.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Sewa Sepeda
                        </a>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>Kode Transaksi</th>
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
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('penyewaan.show', $item) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                    @if($item->status == 'sewa')
                                    <a href="{{ route('penyewaan.return', $item) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-undo"></i> Kembalikan
                                    </a>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">Belum ada data penyewaan</td>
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
