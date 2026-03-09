<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Inventaris - {{ date('d-m-Y') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    
    <style>
        /* Sedikit tambahan biar PDF gak kepotong margin kertas */
        body { font-size: 10pt; background-color: white !important; }
        .table td, .table th { padding: 0.5rem; vertical-align: middle; }
        .page-break { page-break-after: always; } /* Buat pembatas halaman kalau data banyak */
    </style>
</head>
<body class="bg-white">

    <div class="container-fluid">
        <div class="text-center mb-4 border-bottom pb-3">
            <h2 class="font-weight-bold text-uppercase">Laporan Mutasi Barang</h2>
            <p class="text-muted mb-0">Dicetak oleh: {{ Auth::user()->name }} | {{ date('d F Y H:i') }}</p>
        </div>

        <div class="mb-5">
            <h5 class="alert alert-success py-2">A. Riwayat Barang Masuk</h5>
            <table class="table table-bordered table-sm">
                <thead class="thead-light">
                    <tr>
                        <th>Waktu</th>
                        <th>Barang</th>
                        <th>Supplier</th>
                        <th class="text-center">Qty</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ins as $in)
                    <tr>
                        <td>{{ $in->datetime }}</td>
                        <td class="font-weight-bold">{{ $in->product->name }}</td>
                        <td>{{ $in->product->supplier->name ?? '-' }}</td>
                        <td class="text-center text-success font-weight-bold">+{{ $in->qty }}</td>
                        <td>{{ $in->user->name }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center italic">Tidak ada data.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            <h5 class="alert alert-danger py-2">B. Riwayat Barang Keluar</h5>
            <table class="table table-bordered table-sm">
                <thead class="thead-light">
                    <tr>
                        <th>Waktu</th>
                        <th>Barang</th>
                        <th class="text-center">Qty</th>
                        <th>Petugas</th>
                        <th>Ket</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($outs as $out)
                    <tr>
                        <td>{{ $out->datetime }}</td>
                        <td class="font-weight-bold">{{ $out->product->name }}</td>
                        <td class="text-center text-danger font-weight-bold">-{{ $out->qty }}</td>
                        <td>{{ $out->user->name }}</td>
                        <td class="small">{{ $out->note ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center italic">Tidak ada data.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="row mt-5">
            <div class="col-8"></div>
            <div class="col-4 text-center">
                <p class="mb-5">Mengetahui, <br> Manager Gudang</p>
                <p class="mt-5"><strong>( ____________________ )</strong></p>
            </div>
        </div>
    </div>

</body>
</html>