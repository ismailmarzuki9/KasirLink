@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="mb-4">Tambah Data gudang</h2>
     {{-- alert gagal menyimpan data --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li> {{-- Akan menampilkan error validasi dan error dari database --}}
                    @endforeach
                </ul>
            </div>
        @endif
     {{-- alert gagal menyimpan data --}}
    <form action="{{ route('gudang.store') }}" method="POST">
        @csrf

        <!-- Nama gudang -->
        <div class="mb-3">
            <label for="nama" class="form-label">Nama gudang</label>
            <input type="text" class="form-control" id="nama" name="nama_gudang" value="{{ old('nama_gudang') }}" required>
        </div>

        <!-- Alamat -->
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea class="form-control" id="alamat" name="alamat" rows="3" value="{{ old('alamat') }}" required>{{ old('alamat') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
