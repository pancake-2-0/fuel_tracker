<x-layout>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2 class="mb-4">Inserisci il tuo Veicolo</h2>

            <form action="{{ route('vehicles.store') }}" method="POST" class="shadow p-4 rounded bg-light">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Marca</label>
                    <input type="text" name="brand" class="form-label form-control" placeholder="Es: Volkswagen"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Modello</label>
                    <input type="text" name="model" class="form-control" placeholder="Es: Golf GTI" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Targa (opzionale)</label>
                    <input type="text" name="plate" class="form-control" placeholder="Es: AA123BB">
                </div>

                <button type="submit" class="btn btn-primary w-100">Salva Veicolo</button>
            </form>
        </div>
    </div>
</x-layout>
