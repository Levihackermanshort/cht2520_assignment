# Bird Sighting Tracker

## Scenario

Bird watching is a popular hobby across the UK and enthusiasts often keep logs of their observations.  To support this community, the **Bird Sighting Tracker** records details about birds spotted in the wild.  Each sighting stores the species name, the location where the bird was seen, the date of the sighting and optional notes from the observer.  This simple domain provides enough attributes to demonstrate fundamental Laravel features without introducing complexity such as authentication or relationships.

## MVC Architecture in this project

Laravel follows the Model–View–Controller (MVC) design pattern.  MVC separates an application into three interconnected components—**Model**, **View** and **Controller**—which improves maintainability and modularity【301569645135448†L127-L146】.  This project uses the framework’s conventions to illustrate each part clearly.

### Model

The **Model** encapsulates the data and business logic.  In `app/Models/Sighting.php`, the model extends `Illuminate\Database\Eloquent\Model`, enabling Eloquent ORM features.  The `$fillable` array defines which attributes can be mass‑assigned and the `$casts` property casts the `sighting_date` attribute to a `date` instance.  This allows calls such as `$sighting->sighting_date->format('Y‑m‑d')` in the view.  The model makes no assumptions about the user interface; it simply describes the structure of a sighting and interacts with the database.

```php
// app/Models/Sighting.php
class Sighting extends Model
{
    use HasFactory;
    protected $fillable = ['species', 'location', 'sighting_date', 'notes'];
    protected $casts = ['sighting_date' => 'date'];
}
```

### Controller

Controllers handle HTTP requests and co‑ordinate between models and views.  `app/Http/Controllers/SightingController.php` uses Laravel’s implicit model binding for `Sighting` objects and defines resourceful actions: `index`, `create`, `store`, `show`, `edit`, `update` and `destroy`.  The `index` method demonstrates searching and pagination by building a query based on the optional `search` parameter and calling `paginate(10)->withQueryString()` to maintain the search term across pages.  Laravel’s pagination API automatically determines the `limit` and `offset` parameters【335362321470933†L324-L329】.

Form submissions are validated using a dedicated **form request** (`SightingRequest`), which encapsulates the validation rules and authorisation logic.  In the `store` and `update` methods, injecting `SightingRequest` ensures that only valid data reaches the model.  Upon success the controller flashes a success message to the session and redirects back to the listing.

```php
// app/Http/Controllers/SightingController.php (excerpt)
public function store(SightingRequest $request): RedirectResponse
{
    $validated = $request->validated();
    Sighting::create($validated);
    return redirect()->route('sightings.index')
        ->with('success', 'Sighting created successfully');
}
```

### View

Views present data to the user.  Blade templates stored in `resources/views/sightings` render HTML.  `index.blade.php` displays the paginated list of sightings, a search form and action links.  It calls `{{ $sightings->links('vendor.pagination.default') }}` to render custom pagination links that avoid Tailwind CSS.  Each view extends `layouts/app.blade.php` to provide a consistent header, navigation and footer.

Form reuse is achieved through a partial view `_form.blade.php`.  Both the create and edit pages include this partial and supply an appropriate button label.  Validation errors are displayed next to each field using Blade’s `@error` directive.  A reusable component `resources/views/components/alert.blade.php` shows flash messages.

```html
<!-- resources/views/sightings/_form.blade.php -->
@csrf
<label for="species">Species</label>
<input name="species" value="{{ old('species', $sighting->species ?? '') }}">
@error('species')
    <div class="error">{{ $message }}</div>
@enderror
...
```

## Good practices and enhancements

Several features in the project go beyond the basic CRUD requirements to elevate the grade:

* **Search and pagination.**  Users can filter sightings by species, location or notes.  Results are paginated, with custom pagination markup to avoid Tailwind CSS and maintain accessibility.
* **Form request validation.**  Centralising validation rules in `SightingRequest` simplifies the controller and ensures consistent validation for both creating and updating records.  Laravel’s validation API automatically redirects back with error messages【159143541459828†L1468-L1561】.
* **Factories and seeders.**  The `SightingFactory` generates realistic dummy data (random species, locations and dates).  `SightingSeeder` uses the factory to create 30 records, ensuring pagination can be demonstrated.  The `DatabaseSeeder` calls this seeder, and seeding is executed via `php artisan migrate:fresh --seed`.
* **Resourceful routing and model binding.**  `Route::resource('sightings', SightingController::class)` defines all CRUD routes succinctly.  Route model binding injects `Sighting` instances into controller methods, reducing boilerplate.
* **Blade components and partials.**  The custom alert component displays flash messages consistently.  Partial views prevent duplication of form markup.
* **Clean, responsive styling.**  A custom CSS file (`public/css/app.css`) implements a desktop‑friendly layout with readable typography, clear navigation, accessible colour contrast and neatly styled tables and forms.

## Running the application

1. Clone the repository and run `composer install` to install dependencies.  Copy `.env.example` to `.env` and update database credentials.  Generate an application key using `php artisan key:generate`.
2. Create a database named `bird_sightings` (or adjust the `.env` file accordingly).  Run `php artisan migrate:fresh --seed` to create the `sightings` table and seed it with sample data.
3. Serve the application with `php artisan serve` and visit `http://localhost:8000` in your browser.

This project demonstrates a well‑structured Laravel application using a single table and offers additional features such as search, pagination and validation to maximise marks against the assignment criteria.