<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        $query = auth()->user()->movies();

        // Search
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }

        // Filter by status (watchlist/watched)
        if ($request->filled('status') && in_array($request->status, ['watchlist', 'watched'])) {
            $query->where('status', $request->status);
        }

        // Filter by type (movie/series)
        if ($request->filled('type') && in_array($request->type, ['movie', 'series'])) {
            $query->where('type', $request->type);
        }

        // Sort
        $sort = $request->input('sort', 'latest');
        match($sort) {
            'oldest' => $query->oldest(),
            'highest_rated' => $query->orderByDesc('rating'),
            'lowest_rated' => $query->orderBy('rating'),
            default => $query->latest(),
        };

        $movies = $query->get();
        return view('dashboard', compact('movies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:movie,series',
            'status' => 'required|in:watchlist,watched',
            'description' => 'nullable|string',
            'rating' => 'nullable|numeric|min:0|max:10',
            'review' => 'nullable|string',
            'poster_url' => 'nullable|url|max:2048',
        ]);

        auth()->user()->movies()->create($validated);

        return redirect()->route('dashboard')->with('success', 'Item added to watchlist!');
    }

    public function update(Request $request, Movie $movie)
    {
        if ($movie->user_id != auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'rating' => 'nullable|numeric|min:0|max:10',
            'review' => 'nullable|string',
            'status' => 'required|in:watchlist,watched',
            'poster_url' => 'nullable|url|max:2048',
        ]);

        $movie->update($validated);

        return redirect()->route('dashboard')->with('success', 'Update successful!');
    }

    public function destroy(Movie $movie)
    {
        if ($movie->user_id != auth()->id()) {
            abort(403);
        }

        $movie->delete();

        return redirect()->route('dashboard')->with('success', 'Item removed.');
    }
}
