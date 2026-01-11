<?php

namespace App\Http\Controllers;

use App\Models\ServiceOrder;
use App\Models\Vehicle;
use App\Models\ServiceItem;
use App\Models\Part;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceOrderController extends Controller
{
    public function index()
    {
        $orders = ServiceOrder::with('vehicle')->latest()->paginate(20);
        return view('service_orders.index', compact('orders'));
    }

    public function create()
    {
        $vehicles = Vehicle::orderBy('customer_name')->get();
        return view('service_orders.create', compact('vehicles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'work_description' => 'required|string',
            'estimated_cost' => 'nullable|numeric|min:0',
        ]);

        $validated['status'] = 'pending';
        ServiceOrder::create($validated);

        return redirect()->route('service-orders.index')->with('success', 'Service Order berhasil dibuat.');
    }

    public function show(ServiceOrder $serviceOrder)
    {
        $serviceOrder->load('vehicle', 'serviceItems.part');
        return view('service_orders.show', compact('serviceOrder'));
    }

    public function edit(ServiceOrder $serviceOrder)
    {
        $serviceOrder->load('vehicle', 'serviceItems');
        $vehicles = Vehicle::all();
        $parts = Part::all();
        return view('service_orders.edit', compact('serviceOrder', 'vehicles', 'parts'));
    }

    public function update(Request $request, ServiceOrder $serviceOrder)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'work_description' => 'required|string',
            'estimated_cost' => 'nullable|numeric|min:0',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
        ]);

        $serviceOrder->update($validated);
        return redirect()->route('service-orders.index')->with('success', 'Service Order berhasil diperbarui.');
    }

    public function destroy(ServiceOrder $serviceOrder)
    {
        $serviceOrder->delete();
        return redirect()->route('service-orders.index')->with('success', 'Service Order berhasil dihapus.');
    }

    public function complete(Request $request, $id)
    {
        $serviceOrder = ServiceOrder::findOrFail($id);
        $validated = $request->validate([
            'actual_cost' => 'required|numeric|min:0',
        ]);

        $serviceOrder->update([
            'status' => 'completed',
            'actual_cost' => $validated['actual_cost'],
            'completed_at' => now(),
        ]);

        return redirect()->route('service-orders.show', $serviceOrder)->with('success', 'Service Order ditandai selesai.');
    }

    public function createInvoice(Request $request, $id)
    {
        $serviceOrder = ServiceOrder::with('vehicle', 'serviceItems')->findOrFail($id);

        if ($serviceOrder->invoice) {
            return redirect()->route('service-orders.show', $serviceOrder)->with('warning', 'Invoice sudah dibuat untuk service order ini.');
        }

        $subtotal = $serviceOrder->serviceItems->sum('subtotal') ?? $serviceOrder->actual_cost ?? 0;
        $tax = round($subtotal * 0.1, 2);
        $total = $subtotal + $tax;

        $invoice = Invoice::create([
            'vehicle_id' => $serviceOrder->vehicle_id,
            'service_order_id' => $serviceOrder->id,
            'invoice_number' => 'INV-' . date('Ymd') . '-' . Str::random(6),
            'issue_date' => now()->date(),
            'due_date' => now()->addDays(7)->date(),
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => 0,
            'total' => $total,
            'status' => 'issued',
        ]);

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice berhasil dibuat.');
    }
}
