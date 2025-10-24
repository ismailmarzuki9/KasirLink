@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="row">
            <div class="col-md-8">
                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{ __('Show Tabel User') }}
                </div>
            </div>
            <div class="col-md-4">
                {{-- {{ dd(Auth::user()->role_user) }} --}}
                    <a  href="{{ route('register') }}" class="btn btn-primary">{{ __('Register') }}</a >
            </div>
        </div>

        {{-- TABLE USER --}}
        <div class="row">
        <div class="col-md-12">

                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                        <th scope="col">No</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Email</th>
                        <th scope="col">Role User</th>
                        <th scope="col">Penempatan</th>
                        <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @forelse ( $data as $data_S )
                            <tr>
                                <th scope="row">{{ $no }}</th>
                                <td>{{ $data_S->name }}</td>
                                <td>{{ $data_S->email }}</td>
                                <td>{{ $data_S->role_user }}</td>
                                <td>{{ $data_S->toko->nama ?? '-' }}</td>
                                <td>
                                    <form action="{{ route('edit_user_view', $data_S->id) }}" method="GET" class="d-inline-block">
                                        @csrf
                                        <button class="btn btn-warning btn-sm">Edit</button>
                                    </form>
                                    <button class="btn btn-danger btn-sm"
                                         data-bs-toggle="modal" data-bs-target="#confirmDeleteModal{{ $data_S->id }}"
                                        >Delete
                                    </button>
                                </td>
                                <!-- Modal Konfirmasi Hapus -->
                                <div class="modal fade" id="confirmDeleteModal{{ $data_S->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $data_S->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="deleteModalLabel{{ $data_S->id }}">Konfirmasi Hapus</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            Apakah kamu yakin ingin User produk <strong>{{ $data_S->name }}</strong>?
                                        </div>
                                        <div class="modal-footer">
                                            <form id="delet-form" action="{{ route('delet_user', $data_S->id) }}" method="POST" class="d-inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                        </div>
                                    </div>
                                </div>

                            </tr>
                        @php $no++; @endphp
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data User.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

        </div>

        </div>
    </div>
</div>
@endsection
