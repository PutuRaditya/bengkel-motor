<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('vehicle')->latest()->paginate(20);
        return view('invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('vehicle', 'serviceOrder', 'payments');
        return view('invoices.show', compact('invoice'));
    }

    public function create()
    {
        return view('invoices.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'subtotal' => 'required|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
        ]);

        $subtotal = $validated['subtotal'];
        $tax = $validated['tax'] ?? 0;
        $discount = $validated['discount'] ?? 0;
        $total = ($subtotal + $tax) - $discount;

        Invoice::create([
            'vehicle_id' => $validated['vehicle_id'],
            'invoice_number' => 'INV-' . date('Ymd') . '-' . rand(1000, 9999),
            'issue_date' => now()->date(),
            'due_date' => now()->addDays(7)->date(),
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discount,
            'total' => $total,
            'status' => 'issued',
        ]);

        return redirect()->route('invoices.index')->with('success', 'Invoice berhasil dibuat.');
    }
}
