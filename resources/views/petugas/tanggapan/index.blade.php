@extends('layouts.app')

@section('title', 'Daftar Tanggapan')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0">Daftar Tanggapan</h4>
                    </div>
                    <div>
                        <a href="/petugas/tanggapan/create" class="btn btn-sm btn-primary me-2">
                            <i class="fas fa-plus"></i> Tambah
                        </a>
                        <a href="/petugas/tanggapan/trash" class="btn btn-sm btn-warning me-2">
                            <i class="fas fa-trash"></i> Trash
                        </a>
                        <div class="btn-group" role="group">
                            <a href="/petugas/tanggapan/export/excel" class="btn btn-sm btn-success">
                                <i class="fas fa-file-excel"></i> Excel
                            </a>
                            <a href="/petugas/tanggapan/export/csv" class="btn btn-sm btn-info">
                                <i class="fas fa-file-csv"></i> CSV
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    

                    @if ($tanggapans->isEmpty())
                        <p class="text-muted">Tidak ada tanggapan aktif.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Nama Pengadu</th>
                                        <th>Petugas</th>
                                        <th>Tanggapan</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tanggapans as $t)
                                        <tr>
                                            <td>{{ $t->pengaduan->nama }}</td>
                                            <td>{{ $t->petugas->name }}</td>
                                            <td>{{ Str::limit($t->tanggapan, 50) }}</td>
                                            <td>{{ \Carbon\Carbon::parse($t->tgl_tanggapan)->format('d/m/Y') }}</td>
                                            <td>
                                                <a href="/petugas/tanggapan/{{ $t->id }}/edit"
                                                    class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                 <a href="/petugas/tanggapan/{{ $t->id }}/export-pdf"
                                                    class="btn btn-sm btn-danger">
                                                    <i class="fas fa-file-pdf"></i> PDF
                                                </a>
                                                <form action="/petugas/tanggapan/{{ $t->id }}" method="POST"
                                                    style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Pindahkan ke trash?')">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </button>
                                                </form>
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
@endsection
