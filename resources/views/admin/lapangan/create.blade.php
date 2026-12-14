@extends('admin.template')

@section('title', 'Tambah Lapangan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Tambah Data Lapangan Olahraga</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('lapangan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Lapangan</label>
                        <input type="text" name="nama_lapangan" class="form-control @error('nama_lapangan') is-invalid @enderror" 
                               value="{{ old('nama_lapangan') }}" required>
                        @error('nama_lapangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis</label>
                        <select name="jenis" class="form-select @error('jenis') is-invalid @enderror" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="Futsal" {{ old('jenis') == 'Futsal' ? 'selected' : '' }}>Futsal</option>
                            <option value="Basket" {{ old('jenis') == 'Basket' ? 'selected' : '' }}>Basket</option>
                            <option value="Badminton" {{ old('jenis') == 'Badminton' ? 'selected' : '' }}>Badminton</option>
                            <option value="Voli" {{ old('jenis') == 'Voli' ? 'selected' : '' }}>Voli</option>
                            <option value="Sepak Bola" {{ old('jenis') == 'Sepak Bola' ? 'selected' : '' }}>Sepak Bola</option>
                            <option value="Tenis" {{ old('jenis') == 'Tenis' ? 'selected' : '' }}>Tenis</option>
                        </select>
                        @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lokasi</label>
                        <input type="text" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" 
                               value="{{ old('lokasi') }}" required>
                        @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kondisi</label>
                        <select name="kondisi" class="form-select @error('kondisi') is-invalid @enderror" required>
                            <option value="">-- Pilih Kondisi --</option>
                            <option value="Baik" {{ old('kondisi') == 'Baik' ? 'selected' : '' }}>Baik</option>
                            <option value="Sedang" {{ old('kondisi') == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                            <option value="Rusak" {{ old('kondisi') == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                        </select>
                        @error('kondisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar</label>
                        <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
                        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('lapangan.index') }}" class="btn btn-secondary">Batal</a>
                    </div>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali data yang dimasukkan!</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

                </form>
            </div>
        </div>
    </div>
</div>
@endsection