@extends('layouts.app')

@section('title', 'Inventory')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3"><i class="bi bi-box-seam"></i> Inventory Sparepart</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPartModal"><i class="bi bi-plus-circle"></i> Tambah Part</button>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>SKU</th>
                    <th>Nama Part</th>
                    <th>Harga</th>
                    <th>Stock</th>
                    <th>Supplier</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($parts as $part)
                    <tr>
                        <td><code>{{ $part->sku ?? '-' }}</code></td>
                        <td>{{ $part->name }}</td>
                        <td>Rp {{ number_format($part->price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-{{ $part->quantity <= $part->reorder_level ? 'warning' : 'info' }}">
                                {{ $part->quantity }}
                            </span>
                        </td>
                        <td>{{ $part->supplier ?? '-' }}</td>
                        <td>
                            @if($part->quantity <= $part->reorder_level)
                                <span class="badge bg-warning">Perlu Reorder</span>
                            @else
                                <span class="badge bg-success">Stok Cukup</span>
                            @endif
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editPartModal" 
                                    onclick="editPart({{ $part->toJson() }})"><i class="bi bi-pencil"></i> Edit</button>
                            <form action="{{ route('inventory.destroy', $part) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin?')"><i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-secondary py-4">Belum ada sparepart di inventory</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $parts->links() }}
</div>

<!-- Modal Tambah Part -->
<div class="modal fade" id="addPartModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Part Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('inventory.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="sku" class="form-label">SKU</label>
                        <input type="text" class="form-control" id="sku" name="sku">
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Part *</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="description" name="description" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Harga *</label>
                        <input type="number" step="0.01" class="form-control" id="price" name="price" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity *</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="0" value="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="supplier" class="form-label">Supplier</label>
                        <input type="text" class="form-control" id="supplier" name="supplier">
                    </div>
                    <div class="mb-3">
                        <label for="reorder_level" class="form-label">Reorder Level</label>
                        <input type="number" class="form-control" id="reorder_level" name="reorder_level" min="0" value="5">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah Part</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Part -->
<div class="modal fade" id="editPartModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Part</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editPartForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Nama Part *</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="edit_price" class="form-label">Harga *</label>
                        <input type="number" step="0.01" class="form-control" id="edit_price" name="price" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_quantity" class="form-label">Quantity *</label>
                        <input type="number" class="form-control" id="edit_quantity" name="quantity" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_supplier" class="form-label">Supplier</label>
                        <input type="text" class="form-control" id="edit_supplier" name="supplier">
                    </div>
                    <div class="mb-3">
                        <label for="edit_reorder_level" class="form-label">Reorder Level</label>
                        <input type="number" class="form-control" id="edit_reorder_level" name="reorder_level" min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editPart(part) {
    document.getElementById('editPartForm').action = `/inventory/${part.id}`;
    document.getElementById('edit_name').value = part.name;
    document.getElementById('edit_description').value = part.description || '';
    document.getElementById('edit_price').value = part.price;
    document.getElementById('edit_quantity').value = part.quantity;
    document.getElementById('edit_supplier').value = part.supplier || '';
    document.getElementById('edit_reorder_level').value = part.reorder_level;
}
</script>
@endsection
