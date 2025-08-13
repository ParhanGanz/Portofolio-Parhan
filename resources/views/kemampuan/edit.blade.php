@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Kemampuan</h1>
    <form action="{{ route('kemampuan.update', $kemampuan->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama Kemampuan</label>
            <input type="text" name="nama" class="form-control" value="{{ $kemampuan->nama }}" required>
        </div>
        <div class="mb-3">
            <label>Tingkat</label>
            <input type="text" name="tingkat" class="form-control" value="{{ $kemampuan->tingkat }}" required>
        </div>
        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection