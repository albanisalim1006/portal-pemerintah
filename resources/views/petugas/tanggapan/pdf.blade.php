<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    {{-- Menggunakan tanda panah -> --}}
    <title>Tanggapan {{ $tanggapan->id }}</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="text-center border-bottom border-primary border-3 pb-3 mb-4">
            <h1 class="text-primary fw-bold">TANGGAPAN PENGADUAN</h1>
            <p class="text-muted">Portal Pemerintah</p>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Informasi Tanggapan</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td class="fw-bold" style="width: 30%">ID Tanggapan</td>
                        <td>: {{ $tanggapan->id }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Nama Pengadu</td>
                        <td>: {{ $tanggapan->pengaduan->nama ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">NIK</td>
                        <td>: {{ $tanggapan->pengaduan->nik ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Tanggal Pengaduan</td>
                        {{-- ⭐ PERUBAHAN: Menggunakan Carbon::parse() untuk tgl_pengaduan --}}
                        <td>: {{ \Carbon\Carbon::parse($tanggapan->pengaduan->tgl_pengaduan)->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Petugas</td>
                        <td>: {{ $tanggapan->petugas->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Email Petugas</td>
                        <td>: {{ $tanggapan->petugas->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Tanggal Tanggapan</td>
                        {{-- ⭐ PERUBAHAN: Menggunakan Carbon::parse() untuk tgl_tanggapan --}}
                        <td>: {{ \Carbon\Carbon::parse($tanggapan->tgl_tanggapan)->format('d/m/Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Isi Pengaduan</h5>
            </div>
            <div class="card-body">
                <p class="text-justify">{{ $tanggapan->pengaduan->isi_laporan }}</p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Tanggapan Petugas</h5>
            </div>
            <div class="card-body">
                <p class="text-justify">{{ $tanggapan->tanggapan }}</p>
            </div>
        </div>

        <div class="text-center mt-5 pt-4 border-top">
            {{-- Menggunakan Carbon untuk waktu cetak --}}
            <p class="text-muted mb-1">Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y H:i:s') }}</p>
            <p class="text-muted">&copy; 2025 Portal Pemerintah. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
