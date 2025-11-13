<?php

namespace App\Http\Controllers;

use App\Models\Sighting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Http\Requests\SightingRequest;

/**
 * Controller responsible for handling CRUD operations on bird sightings.
 *
 * Provides index, create, store, show, edit, update and destroy actions. The
 * index action supports optional searching by species, location or notes and
 * paginates results. Validation is performed using Laravel's built-in
 * validation mechanism and error messages are automatically flashed back to
 * the session and repopulated in the forms when validation fails.
 */
class SightingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $query = Sighting::query();

        if ($search) {
            // search across species, location and notes fields
            $query->where(function ($q) use ($search) {
                $q->where('species', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        // paginate results (10 per page) and preserve search query in pagination links
        $sightings = $query->orderBy('sighting_date', 'desc')->paginate(10)->withQueryString();

        return view('sightings.index', [
            'sightings' => $sightings,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('sightings.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SightingRequest $request): RedirectResponse
    {
        // validated data returned by the form request
        $validated = $request->validated();
        Sighting::create($validated);
        return redirect()->route('sightings.index')
            ->with('success', 'Sighting created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sighting $sighting): View
    {
        return view('sightings.show', [
            'sighting' => $sighting,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sighting $sighting): View
    {
        return view('sightings.edit', [
            'sighting' => $sighting,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SightingRequest $request, Sighting $sighting): RedirectResponse
    {
        $validated = $request->validated();
        $sighting->update($validated);
        return redirect()->route('sightings.index')
            ->with('success', 'Sighting updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sighting $sighting): RedirectResponse
    {
        $sighting->delete();

        return redirect()->route('sightings.index')
            ->with('success', 'Sighting deleted successfully');
    }
}