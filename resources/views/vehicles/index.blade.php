<x-layout>
    <div class="container">
        <div class="table-container mt-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold">Gestione Veicoli</h2>
                <a href="{{ route('vehicles.create') }}" class="btn btn-primary shadow-sm">+ Aggiungi Veicolo</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="py-3">Marca</th>
                            <th class="py-3">Modello</th>
                            <th class="py-3">Targa</th>
                            <th class="py-3 text-end">Azioni</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($vehicles as $vehicle)
                            <tr>
                                <td class="fw-bold text-primary">{{ $vehicle->brand }}</td>
                                <td>{{ $vehicle->model }}</td>
                                <td><span class="badge bg-secondary">{{ $vehicle->plate ?? 'N/A' }}</span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-info">Dettagli</button>
                                    <button class="btn btn-sm btn-outline-warning">Modifica</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout>
