@extends('layouts.app')

@section('title', 'Trash Tanggapan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Data Terhapus (Trash)</h4>
                <a href="/petugas/tanggapan" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="card-body">

                @if($tanggapans->isEmpty())
                    <p class="text-muted">Tidak ada data di trash.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Nama Pengadu</th>
                                    <th>Petugas</th>
                                    <th>Tanggapan</th>
                                    <th>Dihapus</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tanggapans as $t)
                                    <tr>
                                        <td>{{ $t->pengaduan->nama }}</td>
                                        <td>{{ $t->petugas->name }}</td>
                                        <td>{{ Str::limit($t->tanggapan, 50) }}</td>
                                        <td>{{ \Carbon\Carbon::parse($t->deleted_at)->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <form action="/petugas/tanggapan/{{ $t->id }}/restore" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Kembalikan data ini?')">
                                                    <i class="fas fa-undo"></i> Restore
                                                </button>
                                            </form>
                                            <form action="/petugas/tanggapan/{{ $t->id }}/force-delete" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus permanen? Data tidak bisa dikembalikan!')">
                                                    <i class="fas fa-times"></i> Hapus Permanen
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
