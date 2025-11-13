@extends('layouts.app')

@section('content')
    <h2>Add New Sighting</h2>
    <form action="{{ route('sightings.store') }}" method="POST">
        @include('sightings._form', ['submitButtonText' => 'Create'])
    </form>
@endsection