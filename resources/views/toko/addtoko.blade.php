@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="mb-4">Tambah Data Toko</h2>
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
    <form action="{{ route('toko.store') }}" method="POST">
        @csrf

        <!-- Kode Toko -->
        <div class="row mb-3">
            <div class="col-12 text-center">
                <label class="form-label fw-bold">Kode Toko</label>
            </div>
            <div class="col-12">
                <div class="row">
                    @for ($i = 1; $i <= 20; $i++)
                        @php $kode = 'T0' . $i; @endphp
                        <div class="col-6 col-md-2 mb-2"> <!-- 12/2=6 -> 2 colom untuk hp, 12/2=6 col-md-2 -> 6 per baris di layar besar -->
                            <div class="form-check">
                                <input class="form-check-input" type="radio"
                                       name="kode_toko" id="kode{{ $kode }}"
                                       value="{{ $kode }}" required>
                                <label class="form-check-label" for="kode{{ $kode }}">
                                    {{ $kode }}
                                </label>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
        <!-- Kode Toko -->


        <!-- Nama Toko -->
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Toko</label>
            <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama') }}" required>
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
