@extends('layouts.app')


@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Prodi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .form-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            padding: 30px;
            margin-top: 30px;
        }
        .form-header {
            border-bottom: 2px solid #007bff;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-container">
                    <div class="form-header">
                        <h2 class="text-primary"><i class="fas fa-plus-circle me-2"></i>Tambah Data Program Studi</h2>
                    </div>
                    
                    <form action="{{ route('dataprodi.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kode_prodi" class="form-label">Kode Prodi</label>
                                <input type="text" class="form-control @error('kode_prodi') is-invalid @enderror" 
                                       id="kode_prodi" name="kode_prodi" 
                                       value="{{ old('kode_prodi') }}" required>
                                @error('kode_prodi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="nama_prodi" class="form-label">Nama Prodi</label>
                                <input type="text" class="form-control @error('nama_prodi') is-invalid @enderror" 
                                       id="nama_prodi" name="nama_prodi" 
                                       value="{{ old('nama_prodi') }}" required>
                                @error('nama_prodi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nama_fakultas" class="form-label">Fakultas</label>
                                <select class="form-select @error('nama_fakultas') is-invalid @enderror" 
                                        id="nama_fakultas" name="nama_fakultas" required>
                                    <option value="">Pilih Fakultas</option>
                                    @foreach($fakultas as $key => $value)
                                        <option value="{{ $key }}" {{ old('nama_fakultas') == $key ? 'selected' : '' }}>
                                            {{ $value }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('nama_fakultas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="jenjang" class="form-label">Jenjang</label>
                                <select class="form-select @error('jenjang') is-invalid @enderror" 
                                        id="jenjang" name="jenjang" required>
                                    <option value="">Pilih Jenjang</option>
                                    <option value="D3" {{ old('jenjang') == 'D3' ? 'selected' : '' }}>D3</option>
                                    <option value="S1" {{ old('jenjang') == 'S1' ? 'selected' : '' }}>S1</option>
                                    <option value="S2" {{ old('jenjang') == 'S2' ? 'selected' : '' }}>S2</option>
                                    <option value="S3" {{ old('jenjang') == 'S3' ? 'selected' : '' }}>S3</option>
                                </select>
                                @error('jenjang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="akreditasi" class="form-label">Akreditasi</label>
                                <input type="text" class="form-control @error('akreditasi') is-invalid @enderror" 
                                       id="akreditasi" name="akreditasi" maxlength="1" 
                                       value="{{ old('akreditasi') }}" required placeholder="A, B, C">
                                @error('akreditasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="kaprodi" class="form-label">Kaprodi</label>
                                <input type="text" class="form-control @error('kaprodi') is-invalid @enderror" 
                                       id="kaprodi" name="kaprodi" 
                                       value="{{ old('kaprodi') }}" required>
                                @error('kaprodi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                          id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi') }}</textarea>
                                @error('deskripsi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('dataprodi.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
@endsection