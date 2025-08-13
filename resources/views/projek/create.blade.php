@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>➕ Tambah Projek</h4>
        </div>
        <div class="card-body">
            {{-- Tampilkan error validasi --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>⚠ Terjadi kesalahan:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>- {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form Tambah Projek --}}
            <form action="{{ route('projek.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="judul" value="{{ old('judul') }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar</label>
                    <input type="file" name="gambar" class="form-control">
                    <small class="text-muted">Format: jpg, jpeg, png | Max 2MB</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Link</label>
                    <input type="url" name="link" value="{{ old('link') }}" class="form-control">
                </div>

                <button type="submit" class="btn btn-success">
                    💾 Simpan
                </button>
                <a href="{{ route('projek.index') }}" class="btn btn-secondary">
                    ⬅ Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
