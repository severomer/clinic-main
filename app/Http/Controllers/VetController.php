<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class VetController extends Controller
{
    public function index(): View
    {
        $vets = User::where('role', 'vet')->with('clients')->latest()->paginate(10);
        return view('vets.index', compact('vets'));
    }

    public function create(): View
    {
        return view('vets.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['role'] = 'vet';
        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('vets.index')
            ->with('success', 'Veterinarian registered successfully');
    }

    public function edit(User $vet): View
    {
        return view('vets.edit', compact('vet'));
    }

    public function update(Request $request, User $vet): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $vet->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        $vet->update($validated);

        return redirect()->route('vets.index')
            ->with('success', 'Veterinarian updated successfully');
    }

    public function destroy(User $vet): RedirectResponse
    {
        if ($vet->role !== 'vet') {
            abort(403, 'Cannot delete non-vet users.');
        }

        $vet->delete();
        
        return redirect()->route('vets.index')
            ->with('success', 'Veterinarian deleted successfully');
    }
} 