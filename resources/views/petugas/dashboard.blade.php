@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h3>Selamat Datang, {{ auth()->user()->name }}!</h3>
                <p class="text-muted">Kelola pengaduan dan tanggapan Anda</p>

                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5>Pengaduan Masuk</h5>
                                <h2 class="text-primary">{{ \App\Models\Pengaduan::where('status','active')->count() }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5>Tanggapan Dikirim</h5>
                                <h2 class="text-success">{{ auth()->user()->tanggapans()->count() }}</h2>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ============ Pie Chart ============ --}}
                <div class="row mt-5">
                    <div class="col-md-6 offset-md-3 text-center">
                        <h5>Grafik Pengaduan & Tanggapan</h5>
                        <canvas id="chartPie" width="300px" height="300px"></canvas>
                    </div>
                </div>
                {{-- ==================================== --}}
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let labelPie = [];
    let dataPie = [];

    $(function () {
        $.ajax({
            url: "{{ route('petugas.pengaduan.tanggapan.chart') }}",
            method: "GET",
            success: function(response) {
                labelPie = response.labels;
                dataPie = response.data;
                chartPie();
            },
            error: function() {
                alert('Gagal mengambil data chart.');
            }
        });
    });

    const ctx2 = document.getElementById('chartPie');

    function chartPie() {
        new Chart(ctx2, {
            type: 'pie',
            data: {
                labels: labelPie,
                datasets: [{
                    data: dataPie,
                    backgroundColor: [
                        'rgb(54, 162, 235)',  // Biru
                        'rgb(255, 99, 132)'   // Merah
                    ],
                    hoverOffset: 4
                }]
            }
        });
    }
</script>
@endpush
