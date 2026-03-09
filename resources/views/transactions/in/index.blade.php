<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Input Barang Masuk</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Catat Transaksi Masuk</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('transactions.in.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Pilih Barang</label>
                                <select name="product_id" class="form-select" required>
                                    <option value="">-- Pilih Barang --</option>
                                    @foreach($products as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Jumlah (Qty)</label>
                                <input type="number" name="qty" class="form-control" min="1" required placeholder="0">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold">Keterangan / Catatan</label>
                            <textarea name="note" class="form-control" rows="2" placeholder="Contoh: Kiriman dari Supplier A"></textarea>
                        </div>
                    <form action="{{ route('transactions.in.store') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success w-100 fw-bold">Simpan Transaksi</button>
                    </form>                    
                </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Riwayat Barang Masuk Terbaru</h6>
                    <table class="table table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Barang</th>
                                <th>Qty</th>
                                <th>Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaction_ins as $in)
                            <tr>
                                <td>{{ $in->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $in->product->name }}</td>
                                <td><span class="badge bg-success">+{{ $in->qty }}</span></td>
                                <td>{{ $in->user->name ?? 'System' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>