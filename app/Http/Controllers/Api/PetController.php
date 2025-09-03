<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pet;
use Illuminate\Http\Request;
use App\Http\Resources\PetResource;
use App\Http\Resources\PetCollection;

class PetController extends Controller
{
    public function index()
    {
        $pets = Pet::with('client')->paginate(10);
        return PetResource::collection($pets);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'breed' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'required|in:male,female',
            'medical_history' => 'nullable|string',
            'client_id' => 'required|exists:clients,id'
        ]);

        $pet = Pet::create($validated);

        return new PetResource($pet->load('client'));
    }

    public function show(Pet $pet)
    {
        return new PetResource($pet->load('client', 'appointments'));
    }

    public function update(Request $request, Pet $pet)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'breed' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'required|in:male,female',
            'medical_history' => 'nullable|string',
            'client_id' => 'required|exists:clients,id'
        ]);

        $pet->update($validated);

        return new PetResource($pet->load('client'));
    }

    public function destroy(Pet $pet)
    {
        $pet->delete();
        return response()->json(['message' => 'Pet deleted successfully']);
    }
} 