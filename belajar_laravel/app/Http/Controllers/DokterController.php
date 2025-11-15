<?php

namespace App\Htt\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DokterController extends Controller
{
    public function index(){
        return view('dokter');
    }
    public function tampil(){
        $nmdokter = [
            "siti nur",
            "pratama",
            "putri",
            "moh. angga",
        

        ];
        return view('dokter')
        ->with('dokter',$nmdokter);
    }
}