@csrf

<div class="form-group">
    <label for="species">Species</label>
    <input type="text" name="species" id="species" value="{{ old('species', $sighting->species ?? '') }}">
    @error('species')
        <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="location">Location</label>
    <input type="text" name="location" id="location" value="{{ old('location', $sighting->location ?? '') }}">
    @error('location')
        <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="sighting_date">Date of sighting</label>
    <input type="date" name="sighting_date" id="sighting_date" value="{{ old('sighting_date', isset($sighting->sighting_date) ? $sighting->sighting_date->format('Y-m-d') : '') }}">
    @error('sighting_date')
        <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="notes">Notes (optional)</label>
    <textarea name="notes" id="notes">{{ old('notes', $sighting->notes ?? '') }}</textarea>
    @error('notes')
        <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="form-actions">
    <button type="submit">{{ $submitButtonText }}</button>
    <a href="{{ route('sightings.index') }}">Cancel</a>
</div>