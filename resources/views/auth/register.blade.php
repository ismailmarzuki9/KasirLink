@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">

        {{-- pesan error --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        {{-- pesan error --}}

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Register') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Name') }}</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="role_user" class="col-md-4 col-form-label text-md-end">{{ __('role_user') }}</label>
                            <div class="col-md-6">
                                <p>Please select your user role </p> <p> edit admin tidak di berikan takut ada user biasa yang mengubah ke akses admin</p>
                                    {{-- <input type="radio" name="role_user" class="" id="admin" value="admin" placeholder="Email Verified">
                                        <label for="admin">Admin</label> --}}

                                    <input type="radio" name="role_user" class="" id="kasir" value="kasir" placeholder="Email Verified">
                                        <label for="kasir">Kasir</label>

                                    <input type="radio" name="role_user" class="" id="gudang" value="gudang" placeholder="Email Verified">
                                        <label for="gudang">Gudang</label>

                                    <input type="radio" name="role_user" class="" id="opname" value="opname" placeholder="Email Verified">
                                        <label for="opname">Opname</label>

                                        @error('role_user')
                                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                            </div>
                        </div>

                        {{-- INPUT KODE TOKO --}}
                        <div class="row mb-3">
                            <div class="row d-flex justify-content-center">
                                <label for="kode_toko" class="col-md-12 col-form-label text-md-center">
                                    {{ __('Jika kasir masukan kode toko tempat bekerja') }}
                                </label>
                            </div>
                                {{-- <div class="col-md-6"> --}}
                                    @php
                                        $kode_toko_list = ['T01', 'T02', 'T03', 'T04', 'T05', 'T06','T07','T08','T09','T010','T011','T012','T013','T014','T015','T016','T017','T018','T019','T020'];
                                        $old_kode = old('kode_toko');
                                    @endphp
                                    <div class="row">
                                        @foreach ($kode_toko_list as $kode)
                                            <div class="col-3">
                                                <div class="form-check">
                                                    <input
                                                        class="form-check-input @error('kode_toko') is-invalid @enderror"
                                                        type="radio"
                                                        name="kode_toko"
                                                        id="kode_toko_{{ $kode }}"
                                                        value="{{ $kode }}"
                                                        {{ $old_kode === $kode ? 'checked' : '' }}

                                                    >
                                                    <label class="form-check-label" for="kode_toko_{{ $kode }}">
                                                        {{ $kode }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    @error('kode_toko')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                {{-- </div> --}}
                        </div>
                        {{-- END INPUT KODE TOKO --}}

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirm Password') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Register') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
