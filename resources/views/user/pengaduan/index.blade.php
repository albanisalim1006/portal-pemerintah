@extends('layouts.app')

@section('title', 'Pengaduan Saya')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Pengaduan Saya</h4>
                </div>
                <div class="card-body">

                    @if ($pengaduans->isEmpty())
                        <p class="text-muted">Anda belum membuat pengaduan.</p>
                        <a href="/user/pengaduan/create" class="btn btn-primary">Buat Pengaduan</a>
                    @else
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>NIK</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pengaduans as $p)
                                    <tr>
                                        <td>{{ $p->nama }}</td>
                                        <td>{{ $p->nik }}</td>
                                        <td>{{ \Carbon\Carbon::parse($p->tgl_pengaduan)->format('d/m/Y') }}</td>
                                        <td>
                                            @if ($p->status === 'nonactive')
                                                <span class="badge bg-danger" style="background-color:#b30000;">
                                                    <i class="fas fa-times-circle"></i> Dibatalkan
                                                </span>
                                            @elseif ($p->tanggapans()->count() > 0)
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle"></i> Ditanggapi
                                                </span>
                                            @else
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-clock"></i> Menunggu
                                                </span>
                                            @endif


                                        </td>
                                        <td>
                                            <a href="/user/pengaduan/{{ $p->id }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> Lihat
                                            </a>
                                            @if ($p->tanggapans()->count() == 0 && $p->status == 'active')
                                                <form action="/user/pengaduan/{{ $p->id }}/nonactive" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    <button class="btn btn-sm btn-warning"
                                                        onclick="return confirm('Yakin ingin membatalkan pengaduan ini? Tindakan ini permanen dan tidak bisa dibatalkan.')">
                                                        <i class="fas fa-ban"></i> Nonaktifkan
                                                    </button>
                                                </form>
                                            @endif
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
