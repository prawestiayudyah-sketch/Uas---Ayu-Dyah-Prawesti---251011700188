
@extends('layouts.app')

@section('title', 'Home - Sport Field')

@section('content')

<div class="hero shadow-sm">
    <span class="badge text-bg-primary mb-3">
        SPORT FIELD INFORMATION
    </span>

    <h1>Sistem Informasi Data Lapangan Olahraga</h1>

    <p class="mt-3 mb-4">
        Temukan informasi fasilitas lapangan olahraga,
        lokasi, jenis, dan kondisi lapangan.
    </p>

    <a href="#daftar-lapangan" class="btn btn-primary px-4 py-2">
        Lihat Data Lapangan
        <i class="bi bi-arrow-down-circle ms-1"></i>
    </a>
</div>

<div class="mt-5" id="daftar-lapangan">

    <div class="text-center mb-4">
        <h2 class="fw-bold">Daftar Lapangan Olahraga</h2>
        <p class="text-muted">
            Informasi fasilitas lapangan olahraga
        </p>
    </div>

    <div class="row g-4">

        @forelse ($lapangans as $item)

            @php
                $jenis = strtolower(trim($item->jenis ?? ''));

                $daftarGambar = [
                    'futsal' => 'lapangan futsal.jpeg',
                    'basket' => 'lapangan basket.jpeg',
                    'badminton' => 'lapangan badminton.jpeg',
                    'bulu tangkis' => 'lapangan badminton.jpeg',
                    'sepak bola' => 'lapangan sepak bola.jpeg',
                    'sepakbola' => 'lapangan sepak bola.jpeg',
                    'tenis' => 'lapangan tenis.jpg.jpeg',
                    'voli' => 'lapangan voli.jpeg',
                    'volleyball' => 'lapangan voli.jpeg',
                ];

                $namaGambar = $daftarGambar[$jenis]
                    ?? 'lapangan sepak bola.jpeg';

                $alamatGambar = asset('gambar lapangan/' . $namaGambar);
            @endphp

            <div class="col-md-4">

                <div class="card shadow-sm h-100 border-0">

                    <img
                        src="{{ $alamatGambar }}"
                        class="card-img-top"
                        style="height:220px; object-fit:cover;"
                        alt="{{ $item->nama_lapangan }}"
                    >

                    <div class="card-body">

                        <h5 class="fw-bold">
                            {{ $item->nama_lapangan }}
                        </h5>

                        <p class="mb-2">
                            <strong>Jenis:</strong>
                            {{ $item->jenis }}
                        </p>

                        <p class="mb-2">
                            <strong>Lokasi:</strong>
                            {{ $item->lokasi }}
                        </p>

                        <p class="mb-0">
                            <strong>Kondisi:</strong>

                            @if($item->kondisi == 'Baik')
                                <span class="badge bg-success">Baik</span>
                            @elseif($item->kondisi == 'Rusak')
                                <span class="badge bg-danger">Rusak</span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    {{ $item->kondisi }}
                                </span>
                            @endif

                        </p>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info text-center">
                    Belum ada data lapangan olahraga.
                </div>
            </div>

        @endforelse

    </div>

</div>

@endsection
