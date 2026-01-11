@extends('layouts.app')

@section('title', 'Data Kendaraan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3"><i class="bi bi-car-front"></i> Data Kendaraan</h2>
    <a href="{{ route('vehicles.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Tambah Kendaraan</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Plat Nomor</th>
                    <th>Customer</th>
                    <th>Brand / Model</th>
                    <th>Tahun</th>
                    <th>No. HP</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehicles as $vehicle)
                    <tr>
                        <td><strong>{{ $vehicle->license_plate }}</strong></td>
                        <td>{{ $vehicle->customer_name }}</td>
                        <td>{{ $vehicle->brand }} {{ $vehicle->model }}</td>
                        <td>{{ $vehicle->year ?? '-' }}</td>
                        <td>{{ $vehicle->customer_phone ?? '-' }}</td>
                        <td>
                            <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> Lihat</a>
                            <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i> Edit</a>
                            <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus?')"><i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">Belum ada data kendaraan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $vehicles->links() }}
</div>
@endsection
