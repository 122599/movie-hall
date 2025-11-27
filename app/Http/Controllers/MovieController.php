<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;

class MovieController extends Controller
{
    /**
     * Display a listing of movies (web + API)
     */
    public function index(Request $request)
    {
        if ($request->expectsJson()) {
            // API: return all movies (or you can filter here too if needed)
            return response()->json(Movie::all());
        }

        // Web: only show upcoming, active movies with available seats
        $movies = Movie::where('is_active', true)
            ->where('show_time', '>', now())
            ->where('available_seats', '>', 0)
            ->orderBy('show_time', 'asc')
            ->get();

        return view('movies.index', compact('movies'));
    }

    /**
     * Live search endpoint for the search bar (used by React/frontend)
     */
    public function search(Request $request)
    {
        $query = trim($request->get('q', ''));

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $movies = Movie::where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                  ->orWhere('genre', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%");
            })
            ->where('show_time', '>', now()) // optional: only future shows
            ->orderBy('show_time', 'asc')
            ->limit(10)
            ->get();

        return response()->json($movies);
    }

    /**
     * Store a newly created movie
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'required|string',
            'genre'          => 'nullable|string|max:100',
            'duration'       => 'nullable|integer|min:1',
            'release_date'   => 'nullable|date',
            'poster'         => 'nullable|string', // or 'image' if you use file upload
            'trailer_url'    => 'nullable|url',
            'show_time'      => 'required|date',
            'ticket_price'   => 'required|numeric|min:0',
            'total_seats'    => 'required|integer|min:1',
            'available_seats'=> 'required|integer|lte:total_seats',
            'is_active'      => 'boolean',
        ]);

        $movie = Movie::create($validated);

        return $request->expectsJson()
            ? response()->json($movie, 201)
            : redirect()->route('home')->with('success', 'Movie added successfully!');
    }

    /**
     * Update the specified movie
     */
    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'required|string',
            'genre'          => 'nullable|string|max:100',
            'duration'       => 'nullable|integer|min:1',
            'release_date'   => 'nullable|date',
            'poster'         => 'nullable|string',
            'trailer_url'    => 'nullable|url',
            'show_time'      => 'required|date',
            'ticket_price'   => 'required|numeric|min:0',
            'total_seats'    => 'required|integer|min:1',
            'available_seats'=> 'required|integer|lte:total_seats',
            'is_active'      => 'boolean',
        ]);

        $movie->update($validated);

        return $request->expectsJson()
            ? response()->json($movie)
            : redirect()->back()->with('success', 'Movie updated successfully!');
    }

    /**
     * Remove the specified movie
     */
    public function destroy(Movie $movie)
    {
        $movie->delete();

        return request()->expectsJson()
            ? response()->json(['message' => 'Movie deleted successfully'])
            : redirect()->back()->with('success', 'Movie deleted successfully!');
    }
}