@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white fw-bold">
            ✏️ Edit Projek
        </div>
        <div class="card-body">
            <form action="{{ route('projek.update', $projek->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul</label>
                    <input type="text" name="judul" value="{{ $projek->judul }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4">{{ $projek->deskripsi }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar</label><br>
                    @if($projek->gambar)
                        <img src="{{ asset('storage/' . $projek->gambar) }}" class="img-thumbnail mb-2" style="max-height: 120px;">
                    @endif
                    <input type="file" name="gambar" class="form-control">
                    <small class="text-muted">Format: jpg, jpeg, png | Max 2MB</small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Link</label>
                    <input type="url" name="link" value="{{ $projek->link }}" class="form-control">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Update
                    </button>
                    <a href="{{ route('projek.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection