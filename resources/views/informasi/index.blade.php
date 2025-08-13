@extends('layouts.app')

@section('content')
<style>
    /* Tombol */
    .btn-primary {
        background-color: #4da6ff;
        border-color: #4da6ff;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .btn-primary:hover {
        background-color: #3685e2;
        border-color: #3685e2;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* Card animasi */
    .info-card {
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
        overflow: hidden;
        cursor: pointer;
    }
    .info-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
    }
    .info-card:active {
        transform: scale(0.98);
        filter: brightness(0.95);
    }

    .card-img-top {
        transition: transform 0.5s ease;
    }
    .info-card:hover .card-img-top {
        transform: scale(1.05);
    }

    .card-body h5.card-title {
        color: #343a40;
        font-weight: 600;
        border-bottom: 1px solid #e9ecef;
        padding-bottom: 10px;
    }
    .card-text {
        font-size: 0.95rem;
        color: #6c757d;
    }
    .card-footer {
        background-color: #f8f9fa;
        border-top: 1px solid #e0e0e0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px;
    }
    .btn-warning, .btn-danger {
        transition: transform 0.2s ease;
    }
    .btn-warning:hover, .btn-danger:hover {
        transform: translateY(-2px);
    }
</style>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Informasi Pribadi</h2>
        <a href="{{ route('informasi.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Tambah Informasi
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        @foreach ($informasi as $item)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card info-card h-100 animate__animated animate__fadeInUp" style="animation-delay: {{ $loop->index * 0.1 }}s;">
                    @if($item->foto)
                        <img src="{{ asset('storage/' . $item->foto) }}" class="card-img-top" alt="Foto {{ $item->nama_lengkap }}" style="height: 250px; object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/300x250?text=Tidak+Ada+Foto" class="card-img-top" alt="Placeholder Foto">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $item->nama_lengkap }}</h5>
                        <p class="card-text"><strong>Status:</strong> {{ $item->status }}</p>
                        <p class="card-text"><strong>Tanggal Lahir:</strong> {{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('d F Y') }}</p>
                        <p class="card-text"><strong>Alamat:</strong> {{ $item->alamat }}</p>
                        <p class="card-text"><strong>Telepon:</strong> {{ $item->telepon }}</p>
                        <p class="card-text"><strong>Email:</strong> {{ $item->email }}</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('informasi.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('informasi.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection