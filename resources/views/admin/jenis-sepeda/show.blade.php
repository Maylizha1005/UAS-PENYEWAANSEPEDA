@extends('layouts.app')

@section('title', 'Detail Jenis Sepeda')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Detail Jenis Sepeda: {{ $jenisSepeda->nama_jenis }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('jenis-sepeda.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <a href="{{ route('jenis-sepeda.edit', $jenisSepeda) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Nama Jenis</dt>
                        <dd class="col-sm-9">{{ $jenisSepeda->nama_jenis }}</dd>

                        <dt class="col-sm-3">Tarif per Jam</dt>
                        <dd class="col-sm-9">Rp {{ number_format($jenisSepeda->tarif_per_jam, 0, ',', '.') }}</dd>

                        <dt class="col-sm-3">Deskripsi</dt>
                        <dd class="col-sm-9">{{ $jenisSepeda->deskripsi ?: '-' }}</dd>

                        <dt class="col-sm-3">Jumlah Sepeda</dt>
                        <dd class="col-sm-9">{{ $jenisSepeda->sepedas->count() }}</dd>
                    </dl>

                    @if($jenisSepeda->sepedas->count() > 0)
                    <h5 class="mt-4">Daftar Sepeda</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>Kode Sepeda</th>
                                    <th>Merk</th>
                                    <th>Warna</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($jenisSepeda->sepedas as $sepeda)
                                <tr>
                                    <td>{{ $sepeda->kode_sepeda }}</td>
                                    <td>{{ $sepeda->merk ?: '-' }}</td>
                                    <td>{{ $sepeda->warna ?: '-' }}</td>
                                    <td>
                                        @if($sepeda->status == 'tersedia')
                                            <span class="badge badge-success">Tersedia</span>
                                        @elseif($sepeda->status == 'disewa')
                                            <span class="badge badge-warning">Disewa</span>
                                        @else
                                            <span class="badge badge-danger">Perbaikan</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
