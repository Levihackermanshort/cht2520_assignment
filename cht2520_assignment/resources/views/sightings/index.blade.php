@extends('layouts.app')

@section('content')
    <h2>All Sightings</h2>
    <form method="GET" action="{{ route('sightings.index') }}" class="search-form">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search...">
        <button type="submit">Search</button>
        @if($search)
            <a href="{{ route('sightings.index') }}">Clear</a>
        @endif
    </form>
    <table class="list-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Species</th>
                <th>Location</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sightings as $sighting)
                <tr>
                    <td>{{ $sighting->id }}</td>
                    <td>{{ $sighting->species }}</td>
                    <td>{{ $sighting->location }}</td>
                    <td>{{ $sighting->sighting_date->format('Y-m-d') }}</td>
                    <td>
                        <a href="{{ route('sightings.show', $sighting) }}">View</a>
                        <a href="{{ route('sightings.edit', $sighting) }}">Edit</a>
                        <form action="{{ route('sightings.destroy', $sighting) }}" method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this sighting?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No sightings found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">
        {{ $sightings->links('vendor.pagination.default') }}
    </div>
@endsection