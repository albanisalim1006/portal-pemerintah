@extends('layouts.app')

@section('title', 'Edit Tanggapan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Edit Tanggapan</h4>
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

                <form action="/petugas/tanggapan/{{ $tanggapan->id }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="pengaduan" class="form-label">Pengaduan</label>
                        <input type="text" class="form-control" value="{{ $tanggapan->pengaduan->nama }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="tanggapan" class="form-label">Tanggapan</label>
                        <textarea class="form-control @error('tanggapan') is-invalid @enderror"
                                  id="tanggapan" name="tanggapan" rows="6" required>{{ $tanggapan->tanggapan }}</textarea>
                        @error('tanggapan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Perbarui
                    </button>
                    <a href="/petugas/tanggapan" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
