<div class="modal fade" id="editCategoryModal{{$c->id}}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-warning">
                <h5 class="modal-title fw-bold text-dark">Edit Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('categories.update', $c->id) }}" method="POST">
                @csrf 
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3 text-start">
                        <label class="form-label fw-bold text-gray-700">Nama Kategori</label>
                        <input type="text" name="name_category" class="form-control border-gray-300" value="{{ $c->name_category }}" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold">Update Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>