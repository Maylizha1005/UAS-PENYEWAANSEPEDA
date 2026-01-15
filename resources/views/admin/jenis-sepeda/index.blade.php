@extends('layouts.app')

@section('title', 'Manajemen Jenis Sepeda')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Jenis Sepeda</h3>
                    <div class="card-tools">
                        <a href="{{ route('jenis-sepeda.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Jenis Sepeda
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
                                    <th>Nama Jenis</th>
                                    <th>Tarif per Jam</th>
                                    <th>Deskripsi</th>
                                    <th>Jumlah Sepeda</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($jenisSepedas as $index => $jenisSepeda)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $jenisSepeda->nama_jenis }}</td>
                                        <td>Rp {{ number_format($jenisSepeda->tarif_per_jam, 0, ',', '.') }}</td>
                                        <td>{{ Str::limit($jenisSepeda->deskripsi, 50) }}</td>
                                        <td>
                                            <span class="badge badge-info">{{ $jenisSepeda->sepedas->count() }}</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('jenis-sepeda.show', $jenisSepeda) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('jenis-sepeda.edit', $jenisSepeda) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('jenis-sepeda.destroy', $jenisSepeda) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus jenis sepeda ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada data jenis sepeda</td>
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
