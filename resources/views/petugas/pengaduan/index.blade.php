@extends('layouts.app')

@section('title', 'Daftar Pengaduan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Daftar Pengaduan</h4>
            </div>
            <div class="card-body">
                @if($pengaduans->isEmpty())
                    <p class="text-muted">Tidak ada pengaduan.</p>
                @else
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nama Pengadu</th>
                                <th>NIK</th>
                                <th>Tanggal</th>
                                <th>Tanggapan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pengaduans as $p)
                                <tr>
                                    <td>{{ $p->nama }}</td>
                                    <td>{{ $p->nik }}</td>
                                    <td>{{ \Carbon\Carbon::parse($p->tgl_pengaduan)->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $p->tanggapans()->count() > 0 ? 'success' : 'warning' }}">
                                            {{ $p->tanggapans()->count() }} Tanggapan
                                        </span>
                                    </td>
                                    <td>
                                        <a href="/petugas/pengaduan/{{ $p->id }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-comment-dots"></i> Tanggapi
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
