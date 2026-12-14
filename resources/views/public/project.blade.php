@extends('layouts.app')

@section('title', 'Project - Sport Field')

@section('content')

<div class="container">

    {{-- JUDUL PROJECT --}}
    <div class="text-center mb-4">
        <h2 class="fw-bold">Project Sport Field</h2>
        <p class="text-muted">
            Temukan lapangan olahraga sesuai kebutuhanmu.
        </p>
    </div>

    {{-- KOLOM PENCARIAN --}}
    <div class="row justify-content-center mb-5">
        <div class="col-md-8">

            <form action="{{ route('project') }}" method="GET">

                <div class="input-group input-group-lg shadow-sm">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama lapangan, jenis olahraga, atau lokasi..."
                        value="{{ request('search') }}"
                    >

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    @if(request('search'))
                        <a href="{{ route('project') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    @endif

                </div>

            </form>

        </div>
    </div>

    {{-- HASIL PENCARIAN --}}
    @if(request('search'))
        <div class="mb-4">
            <h5>
                Hasil pencarian:
                <span class="text-primary">
                    "{{ request('search') }}"
                </span>
            </h5>
            <p class="text-muted">
                Ditemukan {{ $lapangans->count() }} data lapangan.
            </p>
        </div>
    @else
        <div class="text-center mb-4">
            <h4 class="fw-bold">Daftar Lapangan Olahraga</h4>
        </div>
    @endif

    {{-- DAFTAR DATA LAPANGAN --}}
    <div class="row g-4">

        @forelse($lapangans as $item)

            <div class="col-md-4">

                <div class="card border-0 shadow-sm h-100">

                    @if($item->gambar)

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
                    <i class="bi bi-search"></i>
                    Data lapangan tidak ditemukan.
                </div>
            </div>

        @endforelse

    </div>

</div>

@endsection
