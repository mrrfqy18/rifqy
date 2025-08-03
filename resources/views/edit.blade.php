@extends('layouts.master')
@section('title', 'Edit Data Dosen')
@section('content')
    <h2>Edit Data Dosen</h2>
    <form action="{{ route('isidatadosen.updateData', $data->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="nidn">NIDN</label>
            <input type="text" name="nidn" class="form-control" value="{{ $data->nidn }}" required>
        </div>
        
        <div class="form-group">
            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" class="form-control" value="{{ $data->nama_lengkap }}" required>
        </div>
        
        <div class="form-group">
            <label for="prodi">Prodi</label>
            <input type="text" name="prodi" class="form-control" value="{{ $data->prodi }}" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
@endsection