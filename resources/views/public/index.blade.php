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

            <div class="col-md-4">
                <div class="card shadow-sm h-100 border-0">

                    @if ($item->gambar)
                        <img
                            src="{{ asset('storage/'.$item->gambar) }}"
                            class="card-img-top"
                            style="height:220px; object-fit:cover;"
                            alt="{{ $item->nama_lapangan }}"
                        >
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center"
                             style="height:220px;">
                            <span class="text-muted">
                                Tidak ada gambar
                            </span>
                        </div>
                    @endif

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
