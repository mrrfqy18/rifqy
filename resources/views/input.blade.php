@extends('layouts.master')
@section('title', 'Halaman Home')
@section('content')

@if ($errors->any())
<div class="pt-3">
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endif
    <h2>Data Input - Dosen</h2>
    <form method="POST" action="{{ route('simpanData') }}">
        @csrf
        <div class="form-group">
            <label for="exampleInputEmail1">NIDN</label>
            <input type="number" name="nidn" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="NIDN">            
        </div>
        <div class="form-group">
            <label for="exampleInputPassword1">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" class="form-control" id="exampleInputPassword1" placeholder="Nama Lengkap">
        </div>
        <div class="form-group">
            <label for="exampleInputPassword1">Prodi</label>
            <select class="form-control" name="prodi" id="">
                <option value="si">SI</option>
                <option value="si">TI</option>
                <option value="teknosi">Teknosi</option>
            </select>
        </div>        
        <button type="submit" class="btn btn-primary mt-3">Simpan</button>
    </form>
@endsection