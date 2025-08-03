<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function mhs(){
        echo "ini halaman dicetak dr controller";
    }
    public function dosen() {
        return view('master.fileDosen');
    }
    public function home3(){
        return view('home');
    }
    public function input(){
        return view('input');
    }
    public function contact(){
        return view('contact');
    }
}
