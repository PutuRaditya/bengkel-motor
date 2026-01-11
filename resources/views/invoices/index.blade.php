@extends('layouts.app')

@section('title', 'Invoice')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3"><i class="bi bi-receipt"></i> Invoice</h2>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Invoice</th>
                    <th>Customer</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $invoice)
                    <tr>
                        <td><strong>{{ $invoice->invoice_number }}</strong></td>
                        <td>{{ $invoice->vehicle->customer_name }}</td>
                        <td>{{ $invoice->issue_date->format('d/m/Y') }}</td>
                        <td>Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-{{ 
                                $invoice->status === 'paid' ? 'success' : 
                                ($invoice->status === 'issued' ? 'info' : 
                                ($invoice->status === 'overdue' ? 'danger' : 'secondary')) 
                            }}">
                                {{ ucfirst($invoice->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> Lihat</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">Belum ada invoice</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $invoices->links() }}
</div>
@endsection
