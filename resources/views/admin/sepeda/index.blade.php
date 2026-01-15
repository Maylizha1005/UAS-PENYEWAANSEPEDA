@extends('layouts.app')

@section('title', 'Manajemen Sepeda')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Sepeda</h3>
                    <div class="card-tools">
                        <a href="{{ route('sepeda.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Sepeda
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Sepeda</th>
                                    <th>Jenis Sepeda</th>
                                    <th>Merk</th>
                                    <th>Warna</th>
                                    <th>Status</th>
                                    <th>Stok</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sepedas as $index => $sepeda)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $sepeda->kode_sepeda }}</td>
                                        <td>{{ $sepeda->jenisSepeda->nama_jenis }}</td>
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
                                        <td>{{ $sepeda->stok }}</td>
                                        <td>
                                            <a href="{{ route('sepeda.show', $sepeda) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('sepeda.edit', $sepeda) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('sepeda.destroy', $sepeda) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus sepeda ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">Belum ada data sepeda</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
