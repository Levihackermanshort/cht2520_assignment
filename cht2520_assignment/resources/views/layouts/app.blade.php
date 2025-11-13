<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Bird Sighting Tracker') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header>
        <h1>Bird Sighting Tracker</h1>
        <nav>
            <a href="{{ route('sightings.index') }}">Sightings</a>
            <a href="{{ route('sightings.create') }}">Add New</a>
        </nav>
    </header>
    <main>
        @if(session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif
        @yield('content')
    </main>
    <footer>
        <p>&copy; {{ date('Y') }} Bird Sighting Tracker</p>
    </footer>
</body>
</html>