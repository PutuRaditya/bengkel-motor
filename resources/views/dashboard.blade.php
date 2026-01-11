@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-4">
    <h2 class="h3 mb-3"><i class="bi bi-speedometer2"></i> Dashboard</h2>
</div>

<!-- Stat Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="card-title text-secondary">Total Kendaraan</h6>
                <h2 class="h2 mb-0">{{ $totalVehicles }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card" style="border-left-color: #e74c3c;">
            <div class="card-body">
                <h6 class="card-title text-secondary">Service Pending</h6>
                <h2 class="h2 mb-0">{{ $pendingServices }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card" style="border-left-color: #27ae60;">
            <div class="card-body">
                <h6 class="card-title text-secondary">Service Selesai</h6>
                <h2 class="h2 mb-0">{{ $completedServices }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card" style="border-left-color: #f39c12;">
            <div class="card-body">
                <h6 class="card-title text-secondary">Total Revenue</h6>
                <h5 class="mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h5>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Service Orders -->
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">Service Orders Terbaru</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Plat Nomor</th>
                            <th>Customer</th>
                            <th>Status</th>
                            <th>Dibuat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentServices as $order)
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td><strong>{{ $order->vehicle->license_plate }}</strong></td>
                                <td>{{ $order->vehicle->customer_name }}</td>
                                <td>
                                    <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'pending' ? 'danger' : 'warning') }}">
                                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                    </span>
                                </td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-3">Tidak ada service orders</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Financial Summary -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">Ringkasan Keuangan</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <p class="text-secondary mb-1">Total Revenue (Lunas):</p>
                    <h5 class="text-success">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h5>
                </div>
                <div class="mb-3">
                    <p class="text-secondary mb-1">Invoice Belum Dibayar:</p>
                    <h5 class="text-danger">Rp {{ number_format($unpaidInvoices, 0, ',', '.') }}</h5>
                </div>
                <hr>
                <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-primary">Lihat Semua Invoice</a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('vehicles.create') }}" class="btn btn-primary me-2"><i class="bi bi-plus"></i> Tambah Kendaraan</a>
                <a href="{{ route('service-orders.create') }}" class="btn btn-success me-2"><i class="bi bi-plus"></i> Buat Service Order</a>
                <a href="{{ route('inventory.index') }}" class="btn btn-info"><i class="bi bi-box-seam"></i> Kelola Inventory</a>
            </div>
        </div>
    </div>
</div>
@endsection
