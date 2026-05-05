<?php

namespace App\Http\Controllers;

use App\Models\Character;
use Illuminate\Http\Request;

class CharacterController extends Controller
{
    public function index()
    {
        return response()->json(Character::with('movieSeries')->get(), 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'picture' => 'required|string',
            'general_description' => 'required|string',
            'movie_series_ids' => 'required|array',
            'movie_series_ids.*' => 'exists:movie_series,id'
        ]);

        $character = Character::create($request->only([
            'name',
            'picture',
            'general_description'
        ]));

        $character->movieSeries()->attach($request->movie_series_ids);

        return response()->json([
            'message' => 'Character created successfully',
            'data' => $character->load('movieSeries')
        ], 201);
    }

    public function show(string $id)
    {
        $character = Character::with('movieSeries')->find($id);

        if (!$character) {
            return response()->json(['message' => 'Character not found'], 404);
        }

        return response()->json($character, 200);
    }

    public function update(Request $request, string $id)
    {
        $character = Character::find($id);

        if (!$character) {
            return response()->json(['message' => 'Character not found'], 404);
        }

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'picture' => 'sometimes|required|string',
            'general_description' => 'sometimes|required|string',
            'movie_series_ids' => 'sometimes|array',
            'movie_series_ids.*' => 'exists:movie_series,id'
        ]);

        $character->update($request->only([
            'name',
            'picture',
            'general_description'
        ]));

        if ($request->has('movie_series_ids')) {
            $character->movieSeries()->sync($request->movie_series_ids);
        }

        return response()->json([
            'message' => 'Character updated successfully',
            'data' => $character->load('movieSeries')
        ], 200);
    }

    public function destroy(string $id)
    {
        $character = Character::find($id);

        if (!$character) {
            return response()->json(['message' => 'Character not found'], 404);
        }

        $character->delete();

        return response()->json(['message' => 'Character deleted successfully'], 200);
    }
}