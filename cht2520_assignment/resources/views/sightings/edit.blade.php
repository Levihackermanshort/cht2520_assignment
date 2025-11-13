@extends('layouts.app')

@section('content')
    <h2>Edit Sighting</h2>
    <form action="{{ route('sightings.update', $sighting) }}" method="POST">
        @csrf
        @method('PUT')
        @include('sightings._form', ['submitButtonText' => 'Update'])
    </form>
@endsection