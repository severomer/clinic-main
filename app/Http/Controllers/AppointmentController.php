<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AppointmentController extends Controller
{
    use AuthorizesRequests;

    public function index(): View
    {
        $query = Appointment::with(['pet.client', 'vet']);
        
        if (auth()->user()->role !== 'admin') {
            $query->whereHas('pet.client', function($query) {
                $query->where('vet_id', auth()->id());
            });
        }
        
        $appointments = $query->latest('appointment_time')->paginate(10);

        return view('appointments.index', compact('appointments'));
    }

    public function create(): View
    {
        $query = Pet::with('client');
        
        if (auth()->user()->role !== 'admin') {
            $query->whereHas('client', function($query) {
                $query->where('vet_id', auth()->id());
            });
        }
        
        $pets = $query->get();
        
        return view('appointments.create', compact('pets'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pet_id' => [
                'required',
                'exists:pets,id',
                function($attribute, $value, $fail) {
                    $pet = Pet::find($value);
                    if ($pet->client->vet_id !== auth()->id()) {
                        $fail('You can only create appointments for your own patients.');
                    }
                }
            ],
            'appointment_time' => 'required|date|after:now',
            'appointment_type' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'status' => 'required|in:scheduled,completed,cancelled'
        ]);

        $validated['vet_id'] = auth()->id();
        Appointment::create($validated);

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment created successfully.');
    }

    public function show(Appointment $appointment): View
    {
        $this->authorize('view', $appointment);
        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment): View
    {
        $this->authorize('update', $appointment);
        
        $pets = Pet::with('client')
            ->whereHas('client', function($query) {
                $query->where('vet_id', auth()->id());
            })
            ->get();
        
        return view('appointments.edit', compact('appointment', 'pets'));
    }

    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->authorize('update', $appointment);

        $validated = $request->validate([
            'pet_id' => [
                'required',
                'exists:pets,id',
                function($attribute, $value, $fail) {
                    $pet = Pet::find($value);
                    if ($pet->client->vet_id !== auth()->id()) {
                        $fail('You can only schedule appointments for your own patients.');
                    }
                }
            ],
            'appointment_time' => 'required|date',
            'appointment_type' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'status' => 'required|in:scheduled,completed,cancelled'
        ]);

        $validated['vet_id'] = auth()->id();
        $appointment->update($validated);

        return redirect()->route('appointments.show', $appointment)
            ->with('success', 'Appointment updated successfully.');
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        $this->authorize('delete', $appointment);
        $appointment->delete();

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment cancelled successfully.');
    }

    public function calendar(): View
    {
        $appointments = Appointment::with(['pet.client', 'vet'])
            ->whereHas('pet.client', function($query) {
                $query->where('vet_id', auth()->id());
            })
            ->where('appointment_time', '>=', now()->subDays(7))
            ->where('status', '!=', 'cancelled')
            ->get();

        return view('appointments.calendar', compact('appointments'));
    }
} 