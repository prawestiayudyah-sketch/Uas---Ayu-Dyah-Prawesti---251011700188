@extends('admin.template')

@section('title', 'Dashboard Admin')
@section('page-heading', 'Dashboard Admin')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Selamat Datang, Admin!</h4>
    <p class="text-muted">
        Berikut ringkasan data lapangan olahraga.
    </p>
</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Lapangan</p>
                        <h2 class="fw-bold text-primary">
                            {{ $totalLapangan }}
                        </h2>
                    </div>
                    <i class="bi bi-building text-primary fs-1"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Kondisi Baik</p>
                        <h2 class="fw-bold text-success">
                            {{ $lapanganBaik }}
                        </h2>
                    </div>
                    <i class="bi bi-check-circle text-success fs-1"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Kondisi Rusak</p>
                        <h2 class="fw-bold text-danger">
                            {{ $lapanganRusak }}
                        </h2>
                    </div>
                    <i class="bi bi-exclamation-circle text-danger fs-1"></i>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Data Lapangan Terbaru</h5>

        <a href="{{ route('lapangan.index') }}" class="btn btn-primary btn-sm">
            Lihat Semua Data
        </a>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">

                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama Lapangan</th>
                        <th>Jenis</th>
                        <th>Lokasi</th>
                        <th>Kondisi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($lapangans as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama_lapangan }}</td>
                            <td>{{ $item->jenis }}</td>
                            <td>{{ $item->lokasi }}</td>
                            <td>
                                @if($item->kondisi == 'Baik')
                                    <span class="badge bg-success">Baik</span>
                                @elseif($item->kondisi == 'Rusak')
                                    <span class="badge bg-danger">Rusak</span>
                                @else
                                    <span class="badge bg-warning text-dark">
                                        {{ $item->kondisi }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Belum ada data lapangan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>

<div class="mt-4">
    <a href="{{ route('lapangan.exportPdf') }}" class="btn btn-danger">
        <i class="bi bi-file-pdf me-1"></i>
        Download Laporan PDF
    </a>
</div>

@endsection
