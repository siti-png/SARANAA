<!DOCTYPE html>
<html>
<head>
    <title>Data Dokter</title>
</head>
<body>
    @include('layouts.novbar')

    <h1>Data Dokter</h1>
    <ul>
        @foreach ( $dataDokter as $dokter )
              <li>{{ $dokter->nama }}</li>       
        @endforeach
    </ul>

    @include('loyouts.footer')
</body>
</html>


