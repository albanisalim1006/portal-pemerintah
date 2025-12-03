@extends('layouts.app')

@section('title', 'Dashboard User')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h3>Selamat Datang, {{ auth()->user()->name }}!</h3>
                    <p class="text-muted">Kelola pengaduan anda disini dan lihat informasi terbaru Anda di sini.</p>

                    <div class="row mt-4">
                        {{-- KARTU RINGKASAN PENGADUAN --}}
                        <div class="col-md-4">
                            <div class="card text-center bg-light border-primary">
                                <div class="card-body">
                                    <h5>Pengaduan Saya</h5>
                                    <h2 class="text-primary">{{ auth()->user()->pengaduans()->count() }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 mb-5">
                        <a href="/user/pengaduan/create" class="btn btn-primary btn-lg shadow-sm">
                            <i class="fas fa-plus"></i> Buat Pengaduan Baru
                        </a>
                    </div>


                    {{-- ========================================================== --}}
                    {{-- =========== BAGIAN 1: INFORMASI & BERITA TERBARU =========== --}}
                    {{-- ========================================================== --}}

                    <h4 class="fw-bold text-dark border-bottom border-primary pb-2 mb-4">
                        Informasi & Berita Penting
                    </h4>

                    <div class="row g-4 mb-5">
                        {{-- CARD BERITA DUMMY 1 --}}
                        <div class="col-12 col-md-6 col-lg-4 d-flex">
                            <div class="card shadow-sm h-100">
                                <img src="https://akcdn.detik.net.id/community/media/visual/2025/12/01/menembus-desa-terisolir-tnipolri-selamatkan-warga-sakit-di-palembayan-1764584599871_169.jpeg?w=700&q=90"
                                    class="card-img-top" style="height: 200px; object-fit: cover;" alt="Berita Kesehatan">
                                <div class="card-body d-flex flex-column">
                                    <p class="text-muted small mb-2">Selasa, 02 Des 2025</p>
                                    <h5 class="card-title fw-bold">Korban Meninggal Bencana Sumatera Bertambah Jadi 631
                                        Orang Zunita Putri
                                    </h5>
                                    <p class="card-text text-secondary mb-4">
                                        terus memperbarui data korban meninggal dunia akibat banjir dan tanah longsor di
                                        Sumatera. Pagi ini, jumlah korban meninggal menjadi 631 orang.
                                    </p>
                                    <a href="https://news.detik.com/berita/d-8238771/update-bnpb-korban-meninggal-bencana-sumatera-bertambah-jadi-631-orang"
                                        class="btn btn-sm btn-outline-primary mt-auto">Lihat Detail</a>
                                </div>
                            </div>
                        </div>

                        {{-- CARD BERITA DUMMY 2 --}}
                        <div class="col-12 col-md-6 col-lg-4 d-flex">
                            <div class="card shadow-sm h-100">
                                <img src="https://img.antaranews.com/cache/1200x800/2025/12/02/akses-taput-tapteng-di-KM-39-parsikkaman.jpg"
                                    class="card-img-top" style="height: 200px; object-fit: cover;"
                                    alt="Berita Infrastruktur">
                                <div class="card-body d-flex flex-column">
                                    <p class="text-muted small mb-2"> Selasa, 2 Desember 2025</p>
                                    <h5 class="card-title fw-bold">Terkini pascabencana Tapanuli Utara : 33 meninggal, 15
                                        hilang, akses Taput - Tapteng di KM 39 Parsikkaman</h5>
                                    <p class="card-text text-secondary mb-4">
                                        Tapanuli Utara (ANTARA) - Kepolisian Resor Tapanuli Utara merilis data terkini
                                        jumlah korban jiwa dalam peristiwa bencana alam tanah longsor di Taput, di mana
                                        jumlah korban meninggal dunia 33 orang, sementara 15 orang dinyatakan hilang dan
                                        masih dalam pencarian tim evakuasi.
                                    </p>
                                    <a href="https://sumut.antaranews.com/berita/647521/terkini-pascabencana-tapanuli-utara-33-meninggal-15-hilang-akses-taput-tapteng-di-km-39-parsikkaman"
                                        class="btn btn-sm btn-outline-primary mt-auto">Lihat Detail</a>
                                </div>
                            </div>
                        </div>

                        {{-- CARD BERITA DUMMY 3 --}}
                        <div class="col-12 col-md-6 col-lg-4 d-flex">
                            <div class="card shadow-sm h-100">
                                <img src="https://nnc-media.netralnews.com/2025/12/IMG-Netral-News-User-13936-L7M6YZQEC0.jpg" class="card-img-top"
                                    style="height: 200px; object-fit: cover;" alt="Berita Ekonomi">
                                <div class="card-body d-flex flex-column">
                                    <p class="text-muted small mb-2">Selasa, 2 Desember 2025</p>
                                    <h5 class="card-title fw-bold">Update Terbaru! Cuaca Ekstrem Picu Banjir dan Longsor di
                                        Berbagai Daerah Sumatera</h5>
                                    <p class="card-text text-secondary mb-4">
                                        Pulau Sumatera masih berada dalam situasi darurat setelah banjir bandang, tanah
                                        longsor, dan galodo melanda sejumlah wilayah pada akhir November hingga awal
                                        Desember 2025.
                                    </p>
                                    <a href="https://www.netralnews.com/update-terbaru-cuaca-ekstrem-picu-banjir-dan-longsor-di-berbagai-daerah-sumatera/MmVlTzh3U1J2RXlFaWxTWThvNVo5UT09"
                                        class="btn btn-sm btn-outline-primary mt-auto">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
