<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PetController extends Controller
{
    use AuthorizesRequests;

    public function index(): View
    {
        $query = Pet::with('client');
        
        if (auth()->user()->role !== 'admin') {
            $query->whereHas('client', function($query) {
                $query->where('vet_id', auth()->id());
            });
        }
        
        $pets = $query->latest()->paginate(10);
            
        return view('pets.index', compact('pets'));
    }

    public function create(): View
    {
        $query = Client::query();
        
        if (auth()->user()->role !== 'admin') {
            $query->where('vet_id', auth()->id());
        }
        
        $clients = $query->get();
        return view('pets.create', compact('clients'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'breed' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'required|in:male,female',
            'medical_history' => 'nullable|string',
            'client_id' => [
                'required',
                'exists:clients,id',
                function($attribute, $value, $fail) {
                    $client = Client::find($value);
                    if ($client->vet_id !== auth()->id()) {
                        $fail('The selected client is not assigned to you.');
                    }
                }
            ]
        ]);

        Pet::create($validated);

        return redirect()->route('pets.index')
            ->with('success', 'Pet record created successfully.');
    }

    public function show(Pet $pet): View
    {
        $this->authorize('view', $pet);
        
        $pet->load(['client', 'vaccinations', 'appointments' => function($query) {
            $query->latest('appointment_time')->take(5);
        }]);
        
        return view('pets.show', compact('pet'));
    }

    public function edit(Pet $pet): View
    {
        $this->authorize('update', $pet);
        $clients = Client::where('vet_id', auth()->id())->get();
        return view('pets.edit', compact('pet', 'clients'));
    }

    public function update(Request $request, Pet $pet): RedirectResponse
    {
        $this->authorize('update', $pet);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'breed' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'required|in:male,female',
            'medical_history' => 'nullable|string',
            'client_id' => [
                'required',
                'exists:clients,id',
                function($attribute, $value, $fail) {
                    $client = Client::find($value);
                    if ($client->vet_id !== auth()->id()) {
                        $fail('The selected client is not assigned to you.');
                    }
                }
            ]
        ]);

        $pet->update($validated);

        return redirect()->route('pets.show', $pet)
            ->with('success', 'Pet record updated successfully.');
    }

    public function destroy(Pet $pet): RedirectResponse
    {
        $this->authorize('delete', $pet);
        $pet->delete();

        return redirect()->route('pets.index')
            ->with('success', 'Pet record deleted successfully.');
    }
} 