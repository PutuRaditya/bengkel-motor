@extends('layouts.app')

@section('title', 'Detail Kendaraan')

@section('content')
<div class="mb-4">
    <a href="{{ route('vehicles.index') }}" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header bg-light">
                <h5 class="mb-0">{{ $vehicle->license_plate }} - {{ $vehicle->customer_name }}</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Nama Customer:</strong></p>
                        <p>{{ $vehicle->customer_name }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Plat Nomor:</strong></p>
                        <p><code>{{ $vehicle->license_plate }}</code></p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>No. HP:</strong> {{ $vehicle->customer_phone ?? '-' }}</p>
                        <p><strong>Email:</strong> {{ $vehicle->customer_email ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Brand:</strong> {{ $vehicle->brand ?? '-' }}</p>
                        <p><strong>Model:</strong> {{ $vehicle->model ?? '-' }}</p>
                        <p><strong>Tahun:</strong> {{ $vehicle->year ?? '-' }}</p>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>No. Mesin:</strong></p>
                        <p><code>{{ $vehicle->engine_number ?? '-' }}</code></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>No. Rangka:</strong></p>
                        <p><code>{{ $vehicle->chassis_number ?? '-' }}</code></p>
                    </div>
                </div>

                @if($vehicle->notes)
                    <hr>
                    <p><strong>Catatan:</strong></p>
                    <p>{{ $vehicle->notes }}</p>
                @endif

                <div class="d-flex gap-2">
                    <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit</a>
                    <a href="{{ route('service-orders.create') }}?vehicle_id={{ $vehicle->id }}" class="btn btn-success"><i class="bi bi-plus"></i> Buat Service Order</a>
                </div>
            </div>
        </div>

        <!-- Service Orders -->
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">Service Orders</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vehicle->serviceOrders as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ Str::limit($order->work_description, 40) }}</td>
                                <td>
                                    <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'pending' ? 'danger' : 'warning') }}">
                                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                    </span>
                                </td>
                                <td>{{ $order->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('service-orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-3">Belum ada service orders</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
