@extends('layouts.app')

@section('title', 'Contact - Sport Field')

@section('content')

<div class="text-center my-5">

    <span class="badge bg-primary mb-3">
        CONTACT US
    </span>

    <h1 class="fw-bold text-primary">
        Hubungi Kami
    </h1>

    <p class="text-muted">
        Informasi mengenai pengelola Sistem Informasi Lapangan Olahraga.
    </p>

</div>

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card shadow-sm p-4">

            <div class="text-center mb-4">

                <i class="bi bi-headset text-primary"
                   style="font-size:65px;"></i>

                <h4 class="fw-bold mt-3">
                    Informasi Pengelola
                </h4>

            </div>

            <div class="mb-3">
                <i class="bi bi-building text-primary me-2"></i>
                <strong>Instansi:</strong>
                Universitas Pamulang
            </div>

            <div class="mb-3">
                <i class="bi bi-mortarboard text-primary me-2"></i>
                <strong>Program Studi:</strong>
                Sistem Informasi
            </div>

            <div class="mb-3">
                <i class="bi bi-geo-alt text-primary me-2"></i>
                <strong>Lokasi:</strong>
                Tangerang Selatan, Banten
            </div>

            <div>
                <i class="bi bi-envelope text-primary me-2"></i>
                <strong>Email:</strong>
                Belum tersedia
            </div>

        </div>

    </div>

</div>

@endsection
