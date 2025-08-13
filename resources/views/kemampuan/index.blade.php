@extends('layouts.app')

@section('content')
<style>
    /* Efek hover pada card */
    .card-hover {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08); /* shadow tipis saat normal */
    }
    .card-hover:hover {
        transform: scale(1.03);
        box-shadow: 0 6px 18px rgba(0,0,0,0.15); /* shadow sedikit lebih tebal saat hover */
    }
</style>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">🧠 Daftar Kemampuan</h2>
        <a href="{{ route('kemampuan.create') }}" class="btn btn-primary">+ Tambah Kemampuan</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($kemampuans->count())
        <div class="row">
            @foreach($kemampuans as $item)
                <div class="col-md-4 mb-4">
                    <div class="card card-hover h-100 border-0">
                        <div class="card-body">
                            <h5 class="card-title">{{ $item->nama }}</h5>
                            <span class="badge bg-info text-dark mb-3">Tingkat: {{ $item->tingkat }}</span>
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('kemampuan.edit', $item->id) }}" class="btn btn-warning btn-sm">✏️ Edit</a>
                                <form action="{{ route('kemampuan.destroy', $item->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus kemampuan ini?')">🗑 Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-secondary text-center">
            Belum ada kemampuan yang ditambahkan.
        </div>
    @endif
</div>
@endsection