<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    {{-- <title>Surat Jalan</title> --}}
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            width: 100%;
            border-bottom: 2px solid black;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        .header .left {
            float: left;
            width: 60%;
        }
        .header .right {
            float: right;
            width: 40%;
            text-align: right;
        }
        .clear { clear: both; }

        .judul {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            text-decoration: underline;
            margin: 10px 0;
        }

        .info {
            margin-bottom: 15px;
            width: 100%;
            border-collapse: collapse;
        }
        .info td {
            padding: 3px 5px;
            border: none; /* hilangkan garis tabel */
            text-align: left; /* semua rata kiri */
        }

        table.detail {
            border-collapse: collapse;
            width: 100%;
            margin-top: 10px;
        }
        table.detail, table.detail th, table.detail td {
            border: 1px solid black;
        }
        table.detail th, table.detail td {
            padding: 5px;
            text-align: center;
        }

        .footer {
            margin-top: 30px;
            width: 100%;
            border: none; /* hilangkan garis */
            border-collapse: collapse;
        }
        .footer td {
            text-align: center;
            vertical-align: bottom;
            height: 80px;
            border: none; /* hilangkan border tiap td */
        }

        /* // button */
            .btn {
        display: inline-block;
        padding: 8px 16px;
        font-size: 14px;
        font-weight: 600;
        text-align: center;
        text-decoration: none;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
        border: none;
    }

    /* Variasi Primary */
    .btn-primary {
        background-color: #007bff;
        color: #fff;
    }

    .btn-primary:hover {
        background-color: #0069d9;
    }

    .btn-primary:active {
        background-color: #0056b3;
        transform: scale(0.97);
    }

    .btn-primary:disabled {
        background-color: #7aaef7;
        cursor: not-allowed;
    }
        /* // button */

        /* Khusus print: sembunyikan tombol */
         @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    {{-- <div class="no-print"> --}}
        <a href="{{ route('surat_jalan.index') }}" class="btn btn-primary no-print">{{ __('Kembali') }}</a>
    {{-- </div> --}}

    {{-- Header --}}
    <div class="header">
        <div class="left">
            <b> Pt. nama perusahaan</b><br>
            <p> jl. alamat perusahaan</p>
            <p> No.Tlp : 08alamat perusahaan</p>
            <p> email@</p>
        </div>
        <div class="right">
            Status : <b>{{ $surat->status }}</b><br>
            <small>Tanggal keluar surat: {{ \Carbon\Carbon::now()->format('d-m-Y') }}</small>
        </div>
        <div class="clear"></div>
    </div>

    <div class="judul">SURAT JALAN</div>

    {{-- Info Penerima --}}
    <table class="info" width="100%">
        <tr>
            <td width="50%">Kepada Yth: <b>{{ $surat->nama_penerima }}</b></td>
            <td>No Surat Jalan: <b>{{ $surat->kode_surat }}</b></td>
        </tr>
        <tr>
            <td>No. Tlp: {{ $surat->no_penerima }}</td>
            <td>No Distribusi: {{ $surat->distribusi_code }}</td>
        </tr>
        <tr>
            <td>Toko/Gudang penerima: {{ $surat->penerima }}</td>
            <td>Tanggal Pengiriman: {{ $surat->tanggal_pengiriman }}</td>
        </tr>
    </table>

    {{-- Detail Barang --}}
    <table class="detail">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Product Code</th>
                <th>Jumlah</th>
                <th>Checklist</th>
                <th>Keterangan</th>
            </tr>
        </thead>
       <tbody>
             @php $no = 1; @endphp
            @foreach ($surat->distribusi_stok as $i => $distribusi)
                <tr>
                    <td class="text-center">{{ $no++ }}</td>
                    {{-- <td>{{ $surat->distribusi_code }}</td> --}}
                    <td>{{ $distribusi->produk->name_produk ?? '-' }}</td>
                    <td>{{ $distribusi->produk->product_code ?? '-' }}</td>
                    <td>{{ $distribusi->jumlah_produk ?? 0 }}</td>
                    <td>[  ]</td>
                    <td>{{ $distribusi->keterangan ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br>
    <p><b>Total:</b> {{ $surat->distribusi_stok->sum('jumlah_produk') }}</p>
    <p><b>Catatan:</b> Barang diterima dalam keadaan baik.</p>

    {{-- Tanda Tangan --}}
    <table class="footer">
        <tr>
            <td>Pengirim</td>
            <td>Penerima</td>
            <td>Admin</td>
        </tr>
        <tr>
            <td>(..................)</td>
            <td>(..................)</td>
            <td>(..................)</td>
        </tr>
    </table>
</body>
</html>
