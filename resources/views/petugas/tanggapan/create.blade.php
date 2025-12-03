@extends('layouts.app')

@section('title', 'Tambah Tanggapan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Tambah Tanggapan</h4>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/petugas/tanggapan" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="id_pengaduan" class="form-label">Pilih Pengaduan</label>
                        <select class="form-control @error('id_pengaduan') is-invalid @enderror"
                                id="id_pengaduan" name="id_pengaduan" required>
                            <option value="">-- Pilih --</option>
                            @foreach(\App\Models\Pengaduan::all() as $p)
                                <option value="{{ $p->id }}" {{ old('id_pengaduan') == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama }} - {{ $p->nik }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_pengaduan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tanggapan" class="form-label">Tanggapan</label>
                        <textarea class="form-control @error('tanggapan') is-invalid @enderror"
                                  id="tanggapan" name="tanggapan" rows="6" required>{{ old('tanggapan') }}</textarea>
                        @error('tanggapan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="/petugas/tanggapan" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
