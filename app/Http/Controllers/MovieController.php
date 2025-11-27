<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        if ($request->expectsJson()) {
            // API request
            $movies = Movie::all();
            return response()->json($movies);
        }

        // Web request - only show active movies with future show times and available seats
        $movies = Movie::where('is_active', true)
                      ->where('show_time', '>', now())
                      ->where('available_seats', '>', 0)
                      ->orderBy('show_time', 'asc')
                      ->get();
        return view('movies.index', compact('movies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|url',
            'ticket_price' => 'required|integer|min:0',
            'total_seats' => 'required|integer|min:0',
            'available_seats' => 'required|integer|min:0',
            'show_time' => 'required|date',
            'is_active' => 'boolean',
        ]);

        $movie = Movie::create($validated);

        if ($request->expectsJson()) {
            return response()->json($movie, 201);
        }

        // Web request - redirect to home page with success message
        return redirect()->route('home')->with('success', 'Movie added successfully!');
    }

    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|url',
            'ticket_price' => 'required|integer|min:0',
            'total_seats' => 'required|integer|min:0',
            'available_seats' => 'required|integer|min:0',
            'show_time' => 'required|date',
            'is_active' => 'boolean',
        ]);

        $movie->update($validated);

        if ($request->expectsJson()) {
            return response()->json($movie);
        }

        // Web request - redirect back with success message
        return redirect()->back()->with('success', 'Movie updated successfully!');
    }

    public function destroy(Movie $movie)
    {
        $movie->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Movie deleted successfully']);
        }

        // Web request - redirect back with success message
        return redirect()->back()->with('success', 'Movie deleted successfully!');
    }
}