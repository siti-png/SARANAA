<?php

use Illuminate\Support\Facades\Route;



//return  untuk menampilkan nilai dari fungsi/function tersebut
// foot = URL



Route::get('sekolah', function ()  {
    return view('sekolah', [
        'nama_sekolah' => 'SMKN 8 jember',
        'alamat_sekolah' => 'Jl. Semboro - Paleran, Babatan, Sidomekar, Kec. Semboro, Kabupaten Jember, Jawa Timur 68157',
        'nama_guru' => 'pak kukuh',
    ]);
});