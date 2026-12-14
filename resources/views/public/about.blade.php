@extends('layouts.app')

@section('title', 'About - Sport Field')

@section('content')

<div class="card shadow-sm p-4 p-md-5 mt-4">

    <div class="text-center mb-4">
        <i class="bi bi-dribbble text-primary"
           style="font-size:75px;"></i>

        <h1 class="fw-bold text-primary mt-3">
            About Us
        </h1>

        <p class="text-muted">
            Tentang Sport Field
        </p>
    </div>

    <div class="mx-auto" style="max-width:800px;">

        <h4 class="fw-bold">
            Sistem Informasi Data Lapangan Olahraga
        </h4>

        <p class="text-muted">
            Sport Field merupakan sistem informasi yang dibuat
            untuk memudahkan pengguna mendapatkan informasi
            mengenai fasilitas lapangan olahraga.
        </p>

        <p class="text-muted">
            Sistem ini menyediakan informasi berupa nama lapangan,
            jenis olahraga, lokasi, gambar, dan kondisi lapangan.
        </p>

        <p class="text-muted">
            Dengan adanya sistem ini, pengelolaan data lapangan
            olahraga diharapkan menjadi lebih mudah, terstruktur,
            dan informatif.
        </p>

    </div>
</div>

@endsection
