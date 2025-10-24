@extends('layouts.app')

@section('content')
<div class="container-fluid">
    {{-- START alert sukses --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
    {{-- END alert sukses --}}
    <div class="row">
        <div class="col-10"><h2 class="mb-4">Daftar Data Toko</h2></div>
        <div class="col-2">
            <a href="{{ route('toko.create') }}" class="btn btn-primary">{{ __('Add Toko') }}</a>
        </div>
    </div>
    <div class="row">
            <div class="container my-5">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-primary">
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Kode Toko</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Alamat</th>
                            <th scope="col">dibuat pada</th>
                            <th scope="col"> Action </th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $index => $datas)
                                <tr>
                                    {{-- <th scope="row">{{ $index + 1 }}</th> --}}
                                    <th scope="row" class="text-center">
                                        {{ ($data->currentPage() - 1) * $data->perPage() + $index + 1 }}
                                    </th>
                                    <td>{{ $datas->kode_toko }}</td>
                                    <td>{{ $datas->nama }}</td>
                                    <td>{{ $datas->alamat }}</td>
                                    <td>{{ $datas->created_at }}</td>
                                    <td>
                                        <a href="{{ route('toko.edit', $datas->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                        <form action="{{ route('toko.destroy', $datas->id) }}" method="POST" style="display:inline-block;"
                                            onsubmit="return confirm('Yakin ingin menghapus data toko ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
    </div>
</div>
@endsection
