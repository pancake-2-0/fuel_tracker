<x-layout>
    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold text-dark">⛽ Fuel<span class="text-primary">Tracker</span></h1>
            <p class="fs-5 text-muted">Gestisci le tue spese di rifornimento in un unico posto.</p>
        </div>

        <div class="row g-4">
            <!-- Card 1: I miei veicoli -->
            <div class="col-md-4">
                <div class="card card-custom shadow-sm h-100 text-center p-4">
                    <div class="card-body">
                        <div class="display-4 mb-3 text-primary">🚗</div>
                        <h3 class="card-title">Il mio Garage</h3>
                        <p class="card-text text-muted">Visualizza la lista dei tuoi veicoli salvati.</p>
                        <a href="{{ route('vehicles.index') }}" class="btn btn-outline-primary stretched-link">Vai al
                            Garage</a>
                    </div>
                </div>
            </div>

            <!-- Card 2: Nuovo Rifornimento -->
            <div class="col-md-4">
                <div class="card card-custom shadow-sm h-100 text-center p-4">
                    <div class="card-body">
                        <div class="display-4 mb-3 text-danger">⛽</div>
                        <h3 class="card-title">Fai il Pieno</h3>
                        <p class="card-text text-muted">Inserisci un nuovo rifornimento per la tua auto.</p>
                        <a href="#" class="btn btn-danger stretched-link">Nuovo Rifornimento</a>
                    </div>
                </div>
            </div>

            <!-- Card 3: Aggiungi Veicolo -->
            <div class="col-md-4">
                <div class="card card-custom shadow-sm h-100 text-center p-4">
                    <div class="card-body">
                        <div class="display-4 mb-3 text-success">➕</div>
                        <h3 class="card-title">Nuovo Veicolo</h3>
                        <p class="card-text text-muted">Hai comprato una nuova macchina o moto?</p>
                        <a href="{{ route('vehicles.create') }}" class="btn btn-success stretched-link">Aggiungi Ora</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
