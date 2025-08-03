<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\isidatadosen;

class DosenController extends Controller
{    
    public function home(){
        $data['dt_dosen'] = isidatadosen::All(); //SELECT * FROM tabel_dosen       
        return view('home',$data);
    }
    public function input(){
        return view('input');
    }    
    public function simpanData(Request $request){
        $request->validate([
            'nidn'=>'required',
            'nama_lengkap'=>'required',
            'prodi'=>'required',
        ]);   
            $data = new isidatadosen;
            $data->nidn = $request->nidn;
            $data->nama_lengkap = $request->nama_lengkap;
            $data->prodi = $request->prodi;
            $data->save(); 
            return redirect()->route('home');        
    }

     public function hapusData($id)
    {
        $data = isidatadosen::findOrFail($id); // Gunakan nama model yang benar
        $data->delete();

        return redirect()->route('home')->with('success', 'Data berhasil dihapus.');
    }

    public function edit($id)
    {
        // Cari data dosen berdasarkan ID
        $data = isidatadosen::findOrFail($id);

        // Kirim data ke view 'dosen.edit'
        return view('edit', compact('data'));
    }
    public function updateData(Request $request, $id)
    {
    // 1. Validasi data input
    $request->validate([
        'nidn' => 'required|string|max:255',
        'nama_lengkap' => 'required|string|max:255',
        'prodi' => 'required|string|max:255',
    ]);

    // 2. Cari data dosen yang akan di-update
    $data = isidatadosen::findOrFail($id);

    // 3. Update data dengan input baru
    $data->update($request->all());

    // 4. Redirect kembali ke halaman utama dengan pesan sukses
    return redirect()->route('home')->with('success', 'Data dosen berhasil diperbarui!');
    }
}
