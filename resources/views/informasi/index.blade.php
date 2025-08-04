@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Informasi Pribadi</h2>
    <a href="{{ route('informasi.create') }}" class="btn btn-primary mb-3">Tambah Informasi</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @foreach ($informasi as $item)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    @if($item->foto)
                        <img src="{{ asset('storage/' . $item->foto) }}" class="card-img-top" style="height: 250px; object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/300x250?text=No+Image" class="card-img-top">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $item->nama_lengkap }}</h5>
                        <p class="card-text"><strong>Status:</strong> {{ $item->status }}</p>
                        <p class="card-text"><strong>Tanggal Lahir:</strong> {{ $item->tanggal_lahir }}</p>
                        <p class="card-text"><strong>Alamat:</strong> {{ $item->alamat }}</p>
                        <p class="card-text"><strong>Telepon:</strong> {{ $item->telepon }}</p>
                        <p class="card-text"><strong>Email:</strong> {{ $item->email }}</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('informasi.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('informasi.destroy', $item->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Yakin hapus data?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection