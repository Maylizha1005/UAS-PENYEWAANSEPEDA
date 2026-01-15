@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Selamat Datang, {{ Auth::user()->nama_lengkap }}!</h3>
                </div>
                <div class="card-body">
                    <p>Anda login sebagai: <strong>{{ Auth::user()->role == 'admin' ? 'Administrator' : 'User' }}</strong></p>

                    @if(Auth::user()->role == 'admin')
                        <div class="row">
                            <div class="col-md-4">
                                <div class="small-box bg-info">
                                    <div class="inner">
                                        <h3>{{ $totalSepeda ?? 0 }}</h3>
                                        <p>Total Sepeda</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-bicycle"></i>
                                    </div>
                                    <a href="{{ route('sepeda.index') }}" class="small-box-footer">
                                        Kelola Sepeda <i class="fas fa-arrow-circle-right"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="small-box bg-success">
                                    <div class="inner">
                                        <h3>{{ $totalJenisSepeda ?? 0 }}</h3>
                                        <p>Jenis Sepeda</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-tags"></i>
                                    </div>
                                    <a href="{{ route('jenis-sepeda.index') }}" class="small-box-footer">
                                        Kelola Jenis <i class="fas fa-arrow-circle-right"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="small-box bg-warning">
                                    <div class="inner">
                                        <h3>{{ $totalPenyewaan ?? 0 }}</h3>
                                        <p>Total Penyewaan</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-shopping-cart"></i>
                                    </div>
                                    <a href="{{ route('admin.penyewaan.index') }}" class="small-box-footer">
                                        Lihat Penyewaan <i class="fas fa-arrow-circle-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="row">
                            <div class="col-md-4">
                                <div class="small-box bg-primary">
                                    <div class="inner">
                                        <h3>{{ $penyewaanAktif ?? 0 }}</h3>
                                        <p>Penyewaan Aktif</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-bicycle"></i>
                                    </div>
                                    <a href="{{ route('penyewaan.index') }}" class="small-box-footer">
                                        Lihat Penyewaan <i class="fas fa-arrow-circle-right"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="small-box bg-info">
                                    <div class="inner">
                                        <h3>{{ $penyewaanDikembalikan ?? 0 }}</h3>
                                        <p>Penyewaan Dikembalikan</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <a href="{{ route('penyewaan.returned') }}" class="small-box-footer">
                                        Riwayat Pengembalian <i class="fas fa-arrow-circle-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('penyewaan.create') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-plus"></i> Sewa Sepeda Sekarang
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
