@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div style="margin-top: 50px; text-align: center;">
    <h1>Selamat Datang di Portal Pengaduan</h1>
    <p class="text-muted" style="font-size: 1.1rem; margin-top: 20px;">
        Platform untuk menyampaikan pengaduan dan aspirasi Anda
    </p>

    @if(auth()->check())
        <p style="margin-top: 30px;">
            @if(auth()->user()->role === 'user')
                <a href="/user/dashboard" class="btn btn-primary btn-lg">
                    <i class="fas fa-arrow-right"></i> Buat Pengaduan
                </a>
            @else
                <a href="/petugas/dashboard" class="btn btn-primary btn-lg">
                    <i class="fas fa-arrow-right"></i> Lihat Pengaduan
                </a>
            @endif
        </p>
    @else
        <p style="margin-top: 30px;">
            <a href="/login" class="btn btn-primary btn-lg me-2">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
            <a href="/register" class="btn btn-success btn-lg">
                <i class="fas fa-user-plus"></i> Daftar Sekarang
            </a>
        </p>
    @endif
</div>
@endsection
