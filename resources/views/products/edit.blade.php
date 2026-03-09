<div class="modal fade" id="editModal{{$p->id}}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-warning">
                <h5 class="modal-title fw-bold text-dark">Edit Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('products.update', $p->id) }}" method="POST">
                @csrf 
                @method('PUT')
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Produk</label>
                        <input type="text" name="name" class="form-control border-gray-300" value="{{ $p->name }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kategori</label>
                        <select name="category_id" class="form-select border-gray-300" required>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" {{ $p->category_id == $c->id ? 'selected' : '' }}>
                                    {{ $c->name_category }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Supplier Utama</label>
                        <select name="supplier_id" class="form-select border-gray-300" required>
                            @foreach($suppliers as $s)
                                <option value="{{ $s->id }}" {{ $p->supplier_id == $s->id ? 'selected' : '' }}>
                                    {{ $s->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-danger">Koreksi Stok (Hati-hati!)</label>
                        <input type="number" name="stock" class="form-control border-danger" value="{{ $p->stock }}" min="0" required>
                        <small class="text-muted text-xs">*Gunakan hanya untuk memperbaiki kesalahan input saldo awal.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold">Update Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>