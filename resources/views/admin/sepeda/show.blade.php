@extends('layouts.app')

@section('title', 'Detail Sepeda')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Detail Sepeda: {{ $sepeda->kode_sepeda }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('sepeda.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <a href="{{ route('sepeda.edit', $sepeda) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Kode Sepeda</dt>
                        <dd class="col-sm-9">{{ $sepeda->kode_sepeda }}</dd>

                        <dt class="col-sm-3">Jenis Sepeda</dt>
                        <dd class="col-sm-9">{{ $sepeda->jenisSepeda->nama_jenis }}</dd>

                        <dt class="col-sm-3">Merk</dt>
                        <dd class="col-sm-9">{{ $sepeda->merk ?: '-' }}</dd>

                        <dt class="col-sm-3">Warna</dt>
                        <dd class="col-sm-9">{{ $sepeda->warna ?: '-' }}</dd>

                        <dt class="col-sm-3">Status</dt>
                        <dd class="col-sm-9">
                            @if($sepeda->status == 'tersedia')
                                <span class="badge badge-success">Tersedia</span>
                            @elseif($sepeda->status == 'disewa')
                                <span class="badge badge-warning">Disewa</span>
                            @else
                                <span class="badge badge-danger">Perbaikan</span>
                            @endif
                        </dd>

                        <dt class="col-sm-3">Stok</dt>
                        <dd class="col-sm-9">{{ $sepeda->stok }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
