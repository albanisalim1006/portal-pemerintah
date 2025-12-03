@extends('layouts.app')

@section('title', 'Detail Pengaduan')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Detail Pengaduan</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>Nama:</strong> {{ $pengaduan->nama }}</p>
                            <p><strong>NIK:</strong> {{ $pengaduan->nik }}</p>
                            <p><strong>Tanggal:</strong>
                                {{ \Carbon\Carbon::parse($pengaduan->tgl_pengaduan)->format('d/m/Y') }}</p>
                        </div>
                        <div class="col-md-6">

                            @if ($pengaduan->status === 'nonactive')
                                <span class="badge bg-danger" style="background-color:#b30000;">
                                    <i class="fas fa-times-circle"></i> Dibatalkan
                                </span>
                            @elseif ($pengaduan->tanggapans()->count() > 0)
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle"></i> Ditanggapi
                                </span>
                            @else
                                <span class="badge bg-warning">
                                    <i class="fas fa-clock"></i> Menunggu
                                </span>
                            @endif


                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <h5>Isi Laporan:</h5>
                        <p>{{ $pengaduan->isi_laporan }}</p>
                    </div>

                    @if ($pengaduan->foto)
                        <div class="mb-3">
                            <h5>Foto:</h5>
                            <img src="{{ asset('storage/' . $pengaduan->foto) }}" alt="Foto"
                                style="max-width: 100%; height: auto;">
                        </div>
                    @endif

                    @if ($pengaduan->tanggapans()->count() > 0)
                        <hr>
                        <h5>Tanggapan:</h5>
                        @foreach ($pengaduan->tanggapans as $t)
                            <div class="alert alert-info">
                                <p><strong>{{ $t->petugas->name }}</strong> -
                                    {{ \Carbon\Carbon::parse($t->tgl_tanggapan)->format('d/m/Y') }}</p>
                                <p>{{ $t->tanggapan }}</p>
                            </div>
                        @endforeach
                    @endif

                    <a href="/user/pengaduan" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
@endsection
