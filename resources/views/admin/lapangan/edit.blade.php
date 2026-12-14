@extends('admin.template')

@section('title', 'Edit Lapangan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-warning">
                <h5 class="mb-0">Edit Data Lapangan Olahraga</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('lapangan.update', $lapangan) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nama Lapangan</label>
                        <input type="text" name="nama_lapangan" class="form-control @error('nama_lapangan') is-invalid @enderror" 
                               value="{{ old('nama_lapangan', $lapangan->nama_lapangan) }}" required>
                        @error('nama_lapangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis</label>
                        <select name="jenis" class="form-select @error('jenis') is-invalid @enderror" required>
                            <option value="Futsal" {{ old('jenis', $lapangan->jenis) == 'Futsal' ? 'selected' : '' }}>Futsal</option>
                            <option value="Basket" {{ old('jenis', $lapangan->jenis) == 'Basket' ? 'selected' : '' }}>Basket</option>
                            <option value="Badminton" {{ old('jenis', $lapangan->jenis) == 'Badminton' ? 'selected' : '' }}>Badminton</option>
                            <option value="Voli" {{ old('jenis', $lapangan->jenis) == 'Voli' ? 'selected' : '' }}>Voli</option>
                            <option value="Sepak Bola" {{ old('jenis', $lapangan->jenis) == 'Sepak Bola' ? 'selected' : '' }}>Sepak Bola</option>
                            <option value="Tenis" {{ old('jenis', $lapangan->jenis) == 'Tenis' ? 'selected' : '' }}>Tenis</option>
                        </select>
                        @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lokasi</label>
                        <input type="text" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" 
                               value="{{ old('lokasi', $lapangan->lokasi) }}" required>
                        @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kondisi</label>
                        <select name="kondisi" class="form-select @error('kondisi') is-invalid @enderror" required>
                            <option value="Baik" {{ old('kondisi', $lapangan->kondisi) == 'Baik' ? 'selected' : '' }}>Baik</option>
                            <option value="Sedang" {{ old('kondisi', $lapangan->kondisi) == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                            <option value="Rusak" {{ old('kondisi', $lapangan->kondisi) == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                        </select>
                        @error('kondisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar</label>
                        @if($lapangan->gambar)
                            <div class="mb-2">
                                <img src="{{ asset('storage/'.$lapangan->gambar) }}" width="120" class="rounded">
                            </div>
                        @endif
                        <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>
                        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">Update</button>
                        <a href="{{ route('lapangan.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection