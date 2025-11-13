@extends('layouts.app')

@section('content')
    <h2>Sighting Details</h2>
    <div class="sighting-details">
        <dl>
            <dt>ID</dt>
            <dd>{{ $sighting->id }}</dd>
            <dt>Species</dt>
            <dd>{{ $sighting->species }}</dd>
            <dt>Location</dt>
            <dd>{{ $sighting->location }}</dd>
            <dt>Date</dt>
            <dd>{{ $sighting->sighting_date->format('Y-m-d') }}</dd>
            <dt>Notes</dt>
            <dd>{{ $sighting->notes ?? '—' }}</dd>
        </dl>
    </div>
    <div class="actions">
        <a href="{{ route('sightings.edit', $sighting) }}">Edit</a>
        <form action="{{ route('sightings.destroy', $sighting) }}" method="POST" style="display:inline" onsubmit="return confirm('Are you sure?');">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
        <a href="{{ route('sightings.index') }}">Back to List</a>
    </div>
@endsection