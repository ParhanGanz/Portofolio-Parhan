@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Kemampuan</h1>
    <form action="{{ route('kemampuan.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Kemampuan</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Tingkat</label>
            <input type="text" name="tingkat" class="form-control" required>
        </div>
        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection