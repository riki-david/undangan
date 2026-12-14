{{-- resources/views/invitation/print/elegan-01.blade.php --}}
@extends('layouts.print')

@section('size', '148mm 210mm')

@push('fonts')
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Lora&display=swap" rel="stylesheet">
@endpush

@push('styles')
    <style>
        :root {
            --w: 148mm;
            --h: 210mm;
        }

        /* Atur posisi langsung di sini, satuan mm */
        .nama {
            left: 0;
            width: 100%;
            top: 62mm;
            text-align: center;
            font: 14mm 'Great Vibes', cursive;
            color: #5a3e2b;
        }

        .tanggal {
            left: 0;
            width: 100%;
            top: 95mm;
            text-align: center;
            font: 5mm 'Lora', serif;
            color: #5a3e2b;
        }

        .lokasi {
            left: 20mm;
            width: 108mm;
            top: 150mm;
            text-align: center;
            font: 4mm 'Lora', serif;
            color: #5a3e2b;
        }
    </style>
@endpush

@section('content')
    <section class="page">
        <img class="bg" src="{{ asset('templates/elegan-01/cover.png') }}" alt="">
        <h1 class="t nama">{{ $c['nama'] ?? '' }}</h1>
        <p class="t tanggal">{{ $c['tanggal'] ?? '' }}</p>
        <p class="t lokasi">{{ $c['lokasi'] ?? '' }}</p>
    </section>

    {{-- halaman kedua, kalau desain ini punya --}}
    <section class="page">
        <img class="bg" src="{{ asset('templates/elegan-01/detail.png') }}" alt="">
        <p class="t" style="left:20mm; width:108mm; top:80mm; text-align:center; font:4mm 'Lora'">
            {{ $c['ayat'] ?? '' }}
        </p>
    </section>
@endsection
