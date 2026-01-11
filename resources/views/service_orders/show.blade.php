@extends('layouts.app')

@section('title', 'Detail Service Order')

@section('content')
<div class="mb-4">
    <a href="{{ route('service-orders.index') }}" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header bg-light">
                <h5 class="mb-0">Service Order #{{ $serviceOrder->id }}</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Kendaraan:</strong></p>
                        <p>{{ $serviceOrder->vehicle->license_plate }} - {{ $serviceOrder->vehicle->customer_name }}</p>
                        <p><strong>Brand/Model:</strong> {{ $serviceOrder->vehicle->brand }} {{ $serviceOrder->vehicle->model }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Status:</strong> 
                            <span class="badge bg-{{ $serviceOrder->status === 'completed' ? 'success' : ($serviceOrder->status === 'pending' ? 'danger' : 'warning') }}">
                                {{ ucfirst(str_replace('_', ' ', $serviceOrder->status)) }}
                            </span>
                        </p>
                        <p><strong>Dibuat:</strong> {{ $serviceOrder->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <h6>Deskripsi Pekerjaan:</h6>
                    <p>{{ $serviceOrder->work_description }}</p>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <p><strong>Est. Biaya:</strong></p>
                        <p class="h6">{{ $serviceOrder->estimated_cost ? 'Rp ' . number_format($serviceOrder->estimated_cost, 0, ',', '.') : '-' }}</p>
                    </div>
                    <div class="col-md-4">
                        <p><strong>Biaya Aktual:</strong></p>
                        <p class="h6">{{ $serviceOrder->actual_cost ? 'Rp ' . number_format($serviceOrder->actual_cost, 0, ',', '.') : '-' }}</p>
                    </div>
                    <div class="col-md-4">
                        <p><strong>Selesai:</strong></p>
                        <p class="h6">{{ $serviceOrder->completed_at ? $serviceOrder->completed_at->format('d/m/Y H:i') : '-' }}</p>
                    </div>
                </div>

                <hr>

                <div class="d-flex gap-2">
                    @if($serviceOrder->status !== 'completed')
                        <a href="{{ route('service-orders.edit', $serviceOrder) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit</a>
                        <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#completeModal">
                            <i class="bi bi-check-circle"></i> Tandai Selesai
                        </button>
                    @endif
                    @if($serviceOrder->status === 'completed' && !$serviceOrder->invoice)
                        <form action="{{ route('service-orders.create-invoice', $serviceOrder) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-primary"><i class="bi bi-receipt"></i> Buat Invoice</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- Service Items -->
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">Item Pekerjaan</h5>
            </div>
            <div class="card-body">
                @if($serviceOrder->serviceItems->count())
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Deskripsi</th>
                                    <th>Qty</th>
                                    <th>Harga Satuan</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($serviceOrder->serviceItems as $item)
                                    <tr>
                                        <td>{{ $item->description }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-secondary text-center py-3">Belum ada item pekerjaan</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">Informasi Invoice</h5>
            </div>
            <div class="card-body">
                @if($serviceOrder->invoice)
                    <p><strong>No. Invoice:</strong></p>
                    <p>{{ $serviceOrder->invoice->invoice_number }}</p>
                    <a href="{{ route('invoices.show', $serviceOrder->invoice) }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-receipt"></i> Lihat Invoice
                    </a>
                @else
                    <p class="text-secondary">Belum ada invoice</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Tandai Selesai -->
<div class="modal fade" id="completeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tandai Service Order Selesai</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('service-orders.complete', $serviceOrder) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="actual_cost" class="form-label">Biaya Aktual *</label>
                        <input type="number" step="0.01" class="form-control" id="actual_cost" name="actual_cost" 
                               value="{{ $serviceOrder->estimated_cost ?? 0 }}" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Tandai Selesai</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
