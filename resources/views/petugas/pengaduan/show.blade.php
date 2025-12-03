@extends('layouts.app')

@section('title', 'Detail Pengaduan')

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Detail Pengaduan</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>Nama Pengadu:</strong> {{ $pengaduan->nama }}</p>
                            <p><strong>Email:</strong> {{ $pengaduan->user->email }}</p>
                            <p><strong>NIK:</strong> {{ $pengaduan->nik }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Tanggal Pengaduan:</strong>
                                {{ \Carbon\Carbon::parse($pengaduan->tgl_pengaduan)->format('d/m/Y') }}</p>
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
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Beri Tanggapan</h5>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="/petugas/pengaduan/{{ $pengaduan->id }}/tanggapan" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="tanggapan" class="form-label">Tanggapan</label>
                            <textarea class="form-control @error('tanggapan') is-invalid @enderror" id="tanggapan" name="tanggapan" rows="5"
                                required>{{ old('tanggapan') }}</textarea>
                            @error('tanggapan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-send"></i> Kirim Tanggapan
                        </button>
                    </form>
                </div>
            </div>

            @if ($pengaduan->tanggapans()->count() > 0)
                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="mb-0">Tanggapan Sebelumnya</h5>
                    </div>
                    <div class="card-body">
                        @foreach ($pengaduan->tanggapans as $t)
                            <div class="mb-3 pb-3 border-bottom">
                                <p><strong>{{ $t->petugas->name }}</strong></p>
                                <small
                                    class="text-muted">{{ \Carbon\Carbon::parse($t->tgl_tanggapan)->format('d/m/Y') }}</small>
                                <p class="mt-2">{{ $t->tanggapan }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-12">
            <a href="/petugas/pengaduan" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
@endsection
