<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\User;
use App\Models\Vaccination;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VaccinationController extends Controller
{
    public function index(Pet $pet): View
    {
        $vaccinations = $pet->vaccinations()->with('administrator')->latest()->get();
        return view('vaccinations.index', compact('pet', 'vaccinations'));
    }

    public function create(Pet $pet): View
    {
        $veterinarians = User::where('role', 'vet')->get();
        $vaccines = Inventory::where('type', 'vaccine')
            ->where('quantity', '>', 0)
            ->get();
        return view('vaccinations.create', compact('pet', 'veterinarians', 'vaccines'));
    }

    public function store(Request $request, Pet $pet): RedirectResponse
    {
        $validated = $request->validate([
            'vaccine_name' => 'required|string|max:255',
            'vaccination_date' => 'required|date|before_or_equal:today',
            'next_due_date' => 'nullable|date|after:vaccination_date',
            'administered_by' => 'required|exists:users,id',
            'inventory_id' => 'nullable|exists:inventories,id',
            'batch_number' => 'nullable|string|max:255',
            'manufacturer' => 'nullable|string|max:255',
            'notes' => 'nullable|string'
        ]);

        if ($validated['inventory_id']) {
            $inventory = Inventory::find($validated['inventory_id']);
            if ($inventory->quantity > 0) {
                $inventory->decrement('quantity');
            }
        }

        $pet->vaccinations()->create($validated);

        return redirect()->route('pets.vaccinations.index', $pet)
            ->with('success', 'Vaccination record added successfully');
    }

    public function show(Pet $pet, Vaccination $vaccination): View
    {
        return view('vaccinations.show', compact('pet', 'vaccination'));
    }

    public function edit(Pet $pet, Vaccination $vaccination): View
    {
        $veterinarians = User::where('role', 'vet')->get();
        return view('vaccinations.edit', compact('pet', 'vaccination', 'veterinarians'));
    }

    public function update(Request $request, Pet $pet, Vaccination $vaccination): RedirectResponse
    {
        $validated = $request->validate([
            'vaccine_name' => 'required|string|max:255',
            'vaccination_date' => 'required|date|before_or_equal:today',
            'next_due_date' => 'nullable|date|after:vaccination_date',
            'administered_by' => 'required|exists:users,id',
            'batch_number' => 'nullable|string|max:255',
            'manufacturer' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string'
        ]);

        $vaccination->update($validated);

        return redirect()->route('pets.vaccinations.show', [$pet, $vaccination])
            ->with('success', 'Vaccination record updated successfully');
    }

    public function destroy(Pet $pet, Vaccination $vaccination): RedirectResponse
    {
        $vaccination->delete();

        return redirect()->route('pets.vaccinations.index', $pet)
            ->with('success', 'Vaccination record deleted successfully');
    }
} 