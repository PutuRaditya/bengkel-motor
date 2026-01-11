@extends('layouts.app')

@section('title', 'Buat Service Order')

@section('content')
<div class="mb-4">
    <h2 class="h3"><i class="bi bi-wrench"></i> Buat Service Order Baru</h2>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('service-orders.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="vehicle_id" class="form-label">Pilih Kendaraan *</label>
                        <select class="form-select @error('vehicle_id') is-invalid @enderror" 
                                id="vehicle_id" name="vehicle_id" required>
                            <option value="">-- Pilih Kendaraan --</option>
                            @foreach($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                    {{ $vehicle->license_plate }} - {{ $vehicle->customer_name }} ({{ $vehicle->brand }} {{ $vehicle->model }})
                                </option>
                            @endforeach
                        </select>
                        @error('vehicle_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="work_description" class="form-label">Deskripsi Pekerjaan *</label>
                        <textarea class="form-control @error('work_description') is-invalid @enderror" 
                                  id="work_description" name="work_description" rows="5" required>{{ old('work_description') }}</textarea>
                        @error('work_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="estimated_cost" class="form-label">Perkiraan Biaya</label>
                        <input type="number" step="0.01" class="form-control @error('estimated_cost') is-invalid @enderror" 
                               id="estimated_cost" name="estimated_cost" value="{{ old('estimated_cost') }}" min="0">
                        @error('estimated_cost') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success"><i class="bi bi-check"></i> Buat Service Order</button>
                        <a href="{{ route('service-orders.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
