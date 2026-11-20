
@extends('layouts.master')

@section('content')
    <div>
        <h3>
            Selamat datang!!<br>
            Perkenalkan saya {{ $nama }},
            dari kelas {{ $kelas }} dengan nim {{ $nim }}
        </h3>
    </div>
@endsection