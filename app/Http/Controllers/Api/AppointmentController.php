<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use App\Http\Resources\AppointmentResource;
use App\Http\Resources\AppointmentCollection;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $appointments = Appointment::with(['pet', 'vet'])
            ->when($request->date, function ($query, $date) {
                $query->whereDate('appointment_time', $date);
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->paginate();

        return new AppointmentCollection($appointments);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'vet_id' => 'required|exists:users,id',
            'appointment_time' => 'required|date|after:now',
            'reason' => 'required|string|max:255',
            'notes' => 'nullable|string'
        ]);

        $appointment = Appointment::create($validated);

        return new AppointmentResource($appointment);
    }

    public function show(Appointment $appointment)
    {
        return new AppointmentResource($appointment->load('pet', 'vet'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'vet_id' => 'required|exists:users,id',
            'appointment_time' => 'required|date',
            'reason' => 'required|string|max:255',
            'status' => 'required|in:scheduled,completed,cancelled',
            'notes' => 'nullable|string'
        ]);

        $appointment->update($validated);

        return new AppointmentResource($appointment);
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return response()->json(['message' => 'Appointment cancelled successfully']);
    }

    public function calendar(Request $request)
    {
        $appointments = Appointment::with(['pet', 'vet'])
            ->whereBetween('appointment_time', [
                $request->start_date ?? now()->startOfWeek(),
                $request->end_date ?? now()->endOfWeek(),
            ])
            ->get();

        return AppointmentResource::collection($appointments);
    }
} 