<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Manajemen Gudang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-4">
                <div class="p-6 text-gray-900">
                    <h4 class="fw-bold">Selamat Datang, {{ Auth::user()->name }}!</h4>
                    <p class="text-muted mb-0">Anda masuk sebagai role: <span class="badge bg-dark text-uppercase">{{ Auth::user()->role }}</span></p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="card border-0 shadow-sm bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white-50">Jenis Barang</h6>
                                    <h2 class="fw-bold mb-0">{{ \App\Models\Product::count() }}</h2>
                                </div>
                                <div class="fs-1 opacity-25">📦</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="card border-0 shadow-sm bg-warning text-dark">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-dark-50">Stok Menipis</h6>
                                    <h2 class="fw-bold mb-0">{{ \App\Models\Product::where('stock', '<=', 5)->count() }}</h2>
                                </div>
                                <div class="fs-1 opacity-25">⚠️</div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-0 pt-0">
                            <small>*Stok di bawah atau sama dengan 5</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="card border-0 shadow-sm bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white-50">Total Masuk</h6>
                                    <h2 class="fw-bold mb-0">{{ \App\Models\TransactionIn::sum('qty') }}</h2>
                                </div>
                                <div class="fs-1 opacity-25">📥</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="card border-0 shadow-sm bg-danger text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white-50">Total Keluar</h6>
                                    <h2 class="fw-bold mb-0">{{ \App\Models\TransactionOut::sum('qty') }}</h2>
                                </div>
                                <div class="fs-1 opacity-25">📤</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-2">
                <div class="col-md-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white fw-bold py-3">Kendali Cepat (Shortcut)</div>
                        <div class="card-body">
                            <div class="d-flex flex-wrap gap-2">
                                @if(in_array(Auth::user()->role, ['superadmin', 'admin']))
                                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary">Kelola Master Barang</a>
                                    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Kelola Kategori</a>
                                @endif

                                @if(in_array(Auth::user()->role, ['superadmin', 'petugas']))
                                    <a href="{{ route('transactions.in.index') }}" class="btn btn-outline-success">Input Barang Masuk</a>
                                    <a href="{{ route('transactions.out.index') }}" class="btn btn-outline-danger">Catat Barang Keluar</a>
                                @endif

                                @if(in_array(Auth::user()->role, ['superadmin', 'manager']))
                                    <a href="{{ route('reports.index') }}" class="btn btn-outline-dark">Lihat Laporan Akhir</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout> 