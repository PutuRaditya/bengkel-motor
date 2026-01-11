@extends('layouts.app')

@section('title', 'Service Orders')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3"><i class="bi bi-wrench"></i> Service Orders</h2>
    <a href="{{ route('service-orders.create') }}" class="btn btn-success"><i class="bi bi-plus-circle"></i> Buat Service Order</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Plat Nomor</th>
                    <th>Customer</th>
                    <th>Deskripsi Pekerjaan</th>
                    <th>Status</th>
                    <th>Est. Cost</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>#{{ $order->id }}</strong></td>
                        <td>{{ $order->vehicle->license_plate }}</td>
                        <td>{{ $order->vehicle->customer_name }}</td>
                        <td>{{ Str::limit($order->work_description, 50) }}</td>
                        <td>
                            <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'pending' ? 'danger' : ($order->status === 'in_progress' ? 'warning' : 'secondary')) }}">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </td>
                        <td>{{ $order->estimated_cost ? 'Rp ' . number_format($order->estimated_cost, 0, ',', '.') : '-' }}</td>
                        <td>{{ $order->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('service-orders.show', $order) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> Lihat</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-secondary py-4">Belum ada service orders</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $orders->links() }}
</div>
@endsection
