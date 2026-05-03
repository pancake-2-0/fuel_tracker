<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fuel Tracker</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="/">⛽ Fuel Tracker</a>
            <div class="navbar-nav">
                <a class="nav-link" href="/">Home</a>
                <a class="nav-link" href="{{ route('vehicles.create') }}">Aggiungi Veicolo</a>
                <a class="nav-link" href="{{ route('vehicles.index') }}">I miei Veicoli</a>
                <a class="nav-link" href="#">Rifornimenti</a>
            </div>
        </div>
    </nav>

    <div class="container">
        {{ $slot }}
    </div>

</body>

</html>
