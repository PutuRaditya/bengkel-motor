@extends('layouts.app')

@section('title', 'Detail Invoice - ' . $invoice->invoice_number)

@section('content')
<div class="mb-4">
    <a href="{{ route('invoices.index') }}" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Invoice Header -->
        <div class="card mb-3">
            <div class="card-header bg-light">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="mb-0">Invoice #{{ $invoice->invoice_number }}</h5>
                    </div>
                    <div class="col-md-6 text-end">
                        <span class="badge bg-{{ 
                            $invoice->status === 'paid' ? 'success' : 
                            ($invoice->status === 'issued' ? 'info' : 
                            ($invoice->status === 'overdue' ? 'danger' : 'secondary')) 
                        }} fs-6">
                            {{ ucfirst($invoice->status) }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-secondary">Informasi Customer</h6>
                        <p class="mb-1"><strong>Nama:</strong> {{ $invoice->vehicle->customer_name }}</p>
                        <p class="mb-1"><strong>No. HP:</strong> {{ $invoice->vehicle->customer_phone ?? '-' }}</p>
                        <p class="mb-1"><strong>Kendaraan:</strong> {{ $invoice->vehicle->license_plate }}</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <p class="mb-1"><strong>Tanggal Invoice:</strong> {{ $invoice->issue_date->format('d/m/Y') }}</p>
                        <p class="mb-1"><strong>Jatuh Tempo:</strong> {{ $invoice->due_date ? $invoice->due_date->format('d/m/Y') : '-' }}</p>
                        <p class="mb-1"><strong>Dibayar:</strong> {{ $invoice->paid_at ? $invoice->paid_at->format('d/m/Y H:i') : '-' }}</p>
                    </div>
                </div>

                <!-- Detail Items -->
                @if($invoice->serviceOrder && $invoice->serviceOrder->serviceItems->count())
                    <table class="table table-sm table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Deskripsi</th>
                                <th>Qty</th>
                                <th>Harga Satuan</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoice->serviceOrder->serviceItems as $item)
                                <tr>
                                    <td>{{ $item->description }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

                <!-- Summary -->
                <div class="row mt-4">
                    <div class="col-md-6 offset-md-6">
                        <div class="border-top pt-3">
                            <div class="d-flex justify-content-between mb-2">
                                <strong>Subtotal:</strong>
                                <span>Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <strong>Pajak (10%):</strong>
                                <span>Rp {{ number_format($invoice->tax, 0, ',', '.') }}</span>
                            </div>
                            @if($invoice->discount > 0)
                                <div class="d-flex justify-content-between mb-2">
                                    <strong>Diskon:</strong>
                                    <span>- Rp {{ number_format($invoice->discount, 0, ',', '.') }}</span>
                                </div>
                            @endif
                            <div class="border-top pt-2 d-flex justify-content-between" style="font-size: 1.25rem;">
                                <strong>Total:</strong>
                                <strong class="text-success">Rp {{ number_format($invoice->total, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payments -->
        <div class="card mb-3">
            <div class="card-header bg-light">
                <h6 class="mb-0">Riwayat Pembayaran</h6>
            </div>
            <div class="card-body">
                @if($invoice->payments->count())
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Metode</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoice->payments as $payment)
                                <tr>
                                    <td>{{ $payment->payment_date->format('d/m/Y') }}</td>
                                    <td>{{ ucfirst($payment->payment_method) }}</td>
                                    <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-secondary text-center py-3">Belum ada pembayaran</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0">Aksi</h6>
            </div>
            <div class="card-body">
                @if($invoice->status !== 'paid')
                    <button class="btn btn-success btn-sm w-100 mb-2" data-bs-toggle="modal" data-bs-target="#paymentModal">
                        <i class="bi bi-check-circle"></i> Catat Pembayaran
                    </button>
                @endif
                <a href="#" class="btn btn-primary btn-sm w-100"><i class="bi bi-printer"></i> Cetak Invoice</a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Catat Pembayaran -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Catat Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="#" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Sisa Pembayaran:</label>
                        <h5>Rp {{ number_format($invoice->total - $invoice->payments->sum('amount'), 0, ',', '.') }}</h5>
                    </div>
                    <div class="mb-3">
                        <label for="amount" class="form-label">Jumlah Pembayaran *</label>
                        <input type="number" step="0.01" class="form-control" id="amount" name="amount" 
                               value="{{ $invoice->total - $invoice->payments->sum('amount') }}" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Metode Pembayaran</label>
                        <select class="form-select" id="payment_method" name="payment_method">
                            <option value="cash">Tunai</option>
                            <option value="transfer">Transfer Bank</option>
                            <option value="card">Kartu Kredit</option>
                            <option value="check">Cek</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Catat Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
