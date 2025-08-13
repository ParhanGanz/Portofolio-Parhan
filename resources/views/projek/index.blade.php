@extends('layouts.app')

@section('content')
<style>
    /* Hilangkan outline bawaan saat klik tombol atau input */
    .btn:focus,
    .form-control:focus {
        box-shadow: none !important;
        outline: none !important;
    }

    /* Efek hover & klik pada card projek */
    .projek-card {
        transition: transform 0.25s ease, box-shadow 0.25s ease, filter 0.15s ease;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08); /* shadow tipis normal */
    }
    .projek-card:hover {
        transform: scale(1.03);
        box-shadow: 0 6px 18px rgba(0,0,0,0.15); /* shadow lebih tebal saat hover */
    }
    .projek-card:active {
        filter: brightness(0.95);
        transform: scale(0.98);
    }
</style>

<div class="container">
    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">💼 Daftar Projek</h5>
            <a href="{{ route('projek.create') }}" class="btn btn-light btn-sm fw-bold">+ Tambah Projek</a>
        </div>

        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($projeks->count())
                <div class="row">
                    @foreach($projeks as $item)
                        <div class="col-md-4 mb-4">
                            <div class="card projek-card h-100 border-0">
                                @if($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}" 
                                         class="card-img-top" 
                                         alt="{{ $item->judul }}" 
                                         style="height: 200px; object-fit: cover;">
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title fw-bold">{{ $item->judul }}</h5>
                                    <p class="card-text text-muted" style="font-size: 0.9rem;">
                                        {{ Str::limit($item->deskripsi, 80) }}
                                    </p>
                                    @if($item->link)
                                        <a href="{{ $item->link }}" target="_blank" class="btn btn-outline-primary btn-sm mb-2">
                                            👁 Lihat Projek
                                        </a>
                                    @endif
                                    <div class="d-flex justify-content-between">
                                        <a href="{{ route('projek.edit', $item->id) }}" class="btn btn-warning btn-sm">✏️ Edit</a>
                                        <form action="{{ route('projek.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus projek ini?')">🗑 Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-secondary text-center mb-0">
                    Belum ada projek yang ditambahkan.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
