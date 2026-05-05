<?php

namespace App\Http\Controllers;

use App\Models\MovieSeries;
use Illuminate\Http\Request;

class MovieSeriesController extends Controller
{
    public function index()
    {
        return response()->json(MovieSeries::with('characters')->get(), 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'classification' => 'required|string|max:100',
            'release_date' => 'required|date',
            'general_review' => 'required|string',
            'season' => 'nullable|integer'
        ]);

        $movieSeries = MovieSeries::create($request->all());

        return response()->json([
            'message' => 'Movie or series created successfully',
            'data' => $movieSeries
        ], 201);
    }

    public function show(string $id)
    {
        $movieSeries = MovieSeries::with('characters')->find($id);

        if (!$movieSeries) {
            return response()->json(['message' => 'Movie or series not found'], 404);
        }

        return response()->json($movieSeries, 200);
    }

    public function update(Request $request, string $id)
    {
        $movieSeries = MovieSeries::find($id);

        if (!$movieSeries) {
            return response()->json(['message' => 'Movie or series not found'], 404);
        }

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'classification' => 'sometimes|required|string|max:100',
            'release_date' => 'sometimes|required|date',
            'general_review' => 'sometimes|required|string',
            'season' => 'nullable|integer'
        ]);

        $movieSeries->update($request->all());

        return response()->json([
            'message' => 'Movie or series updated successfully',
            'data' => $movieSeries
        ], 200);
    }

    public function destroy(string $id)
    {
        $movieSeries = MovieSeries::find($id);

        if (!$movieSeries) {
            return response()->json(['message' => 'Movie or series not found'], 404);
        }

        $movieSeries->delete();

        return response()->json(['message' => 'Movie or series deleted successfully'], 200);
    }
}