<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class InventoryController extends Controller
{
    use AuthorizesRequests;

    public function index(): View
    {
        $query = Inventory::query();
        
        if (auth()->user()->role !== 'admin') {
            $query->where('vet_id', auth()->id());
        }
        
        $inventories = $query->latest()->paginate(10);
            
        return view('inventory.index', compact('inventories'));
    }

    public function create(): View
    {
        return view('inventory.create');
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'type' => 'required|string|in:vaccine,medicine,supply',
                'description' => 'nullable|string',
                'quantity' => 'required|integer|min:0',
                'minimum_quantity' => 'required|integer|min:0',
                'unit' => 'required|string|max:50',
                'expiry_date' => 'nullable|date',
                'notes' => 'nullable|string',
                'manufacturer' => 'nullable|string|max:255',
                'batch_number' => 'nullable|string|max:255',
                'storage_location' => 'nullable|string|max:255',
                'usage_instructions' => 'nullable|string',
                'side_effects' => 'nullable|string'
            ]);

            $validated['vet_id'] = auth()->id();
            
            \Log::info('Creating inventory item with data:', $validated);
            
            $inventory = Inventory::create($validated);
            
            if (!$inventory) {
                \Log::error('Failed to create inventory item');
                return back()->with('error', 'Failed to create inventory item. Please try again.');
            }

            \Log::info('Inventory item created successfully with ID: ' . $inventory->id);

            return redirect()->route('inventory.index')
                ->with('success', 'Item added to inventory successfully.');
                
        } catch (\Exception $e) {
            \Log::error('Error creating inventory item: ' . $e->getMessage());
            return back()->with('error', 'An error occurred while creating the inventory item.')
                        ->withInput();
        }
    }

    public function show(Inventory $inventory): View
    {
        $this->authorize('view', $inventory);
        return view('inventory.show', compact('inventory'));
    }

    public function edit(Inventory $inventory): View
    {
        $this->authorize('update', $inventory);
        return view('inventory.edit', compact('inventory'));
    }

    public function update(Request $request, Inventory $inventory): RedirectResponse
    {
        $this->authorize('update', $inventory);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:vaccine,medicine,supply',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'minimum_quantity' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'expiry_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'manufacturer' => 'nullable|string|max:255',
            'batch_number' => 'nullable|string|max:255',
            'storage_location' => 'nullable|string|max:255',
            'usage_instructions' => 'nullable|string',
            'side_effects' => 'nullable|string'
        ]);

        $inventory->update($validated);

        return redirect()->route('inventory.show', $inventory)
            ->with('success', 'Inventory item updated successfully.');
    }

    public function destroy(Inventory $inventory): RedirectResponse
    {
        $this->authorize('delete', $inventory);
        $inventory->delete();

        return redirect()->route('inventory.index')
            ->with('success', 'Inventory item deleted successfully.');
    }

    public function adjustStock(Request $request, Inventory $inventory): RedirectResponse
    {
        $this->authorize('update', $inventory);

        $validated = $request->validate([
            'adjustment' => 'required|integer',
            'notes' => 'nullable|string'
        ]);

        $newQuantity = $inventory->quantity + $validated['adjustment'];
        if ($newQuantity < 0) {
            return back()->withErrors(['adjustment' => 'Cannot reduce stock below 0.']);
        }

        $inventory->update([
            'quantity' => $newQuantity,
            'notes' => $validated['notes'] 
                ? $inventory->notes . "\n" . now()->format('Y-m-d H:i:s') . ": " . $validated['notes']
                : $inventory->notes
        ]);

        return back()->with('success', 'Stock adjusted successfully.');
    }
} 