@extends('layouts.master')
@section('title', 'Halaman Home')
@section('content')
    <h2>Data List - Dosen</h2>
    <table class="table table-bordered table-hover" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>NIDN</th>
                <th>Nama</th>
                <th>Prodi</th>
            </tr>
        </thead>
        <!-- 1. buat model baru
        2. edit controller index
        3. edit view dg foreach -->
        <?php
        foreach($dt_dosen AS $ambilDatanya){
        ?>
        <tr>
            <td>{{ $ambilDatanya->id }}</td>
            <td>{{ $ambilDatanya->nidn }}</td>
            <td>{{ $ambilDatanya->nama_lengkap }}</td>
            <td>{{ $ambilDatanya->prodi }}</td>
            <td>
                <form action="{{ route('hapusData', $ambilDatanya->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data dosen ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
                <a href="{{ route('isidatadosen.edit', $ambilDatanya->id) }}" class="btn btn-warning btn-sm">Edit</a>
            </td>
        </tr>
        <?php } ?>
     
    </table>
    
@endsection