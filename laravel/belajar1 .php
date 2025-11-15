<?php

     $nama = 'agos';

     function namaLengkap() {
        global $nama;
        $nama_depan = 'agos';
        $nama_belakang = 'marto';

        echo $nama;
     }

     namaLengkap();
     namaLengkap();
     namaLengkap();

     ?>


rout paramenter
route:get('siswa /[nama_siswa] /[kelas]', function(nama = "siti", $kelas = "RPL", return $nama,'')




cara memanggil  ->