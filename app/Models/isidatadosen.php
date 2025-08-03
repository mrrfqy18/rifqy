<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class isidatadosen extends Model
{
    use HasFactory;
    protected $table = 'tabel_dosen';
    protected $fillable = ['id','nama_lengkap','nidn','prodi'];

    public function hapusData(isidatadosen $data)
{
    // Parameter User $data akan secara otomatis diisi oleh Laravel
    // dengan data dari database berdasarkan ID yang ada di URL.
    // Ini disebut Route Model Binding.
    
    $data->delete();

    return redirect()->route('home');
}
    public function edit($id)
    {
        // Cari data dosen berdasarkan ID
        $data = isidatadosen::findOrFail($id);

        // Kirim data ke view 'dosen.edit'
        return view('updateData.edit', compact('isidatadosen'));
    }
}

