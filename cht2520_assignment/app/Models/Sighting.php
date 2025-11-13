<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Sighting
 *
 * Represents a bird sighting record. A sighting captures the species name,
 * the location where the bird was observed, the date of the sighting and
 * optional notes from the observer.
 */
class Sighting extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'species',
        'location',
        'sighting_date',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'sighting_date' => 'date',
    ];
}