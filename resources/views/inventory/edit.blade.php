<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">Edit Inventory Item</h2>
                        <a href="{{ route('inventory.index') }}" class="text-gray-600 hover:text-gray-900">
                            Back to Inventory
                        </a>
                    </div>

                    <form action="{{ route('inventory.update', $inventory) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="mb-4">
                                <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Name</label>
                                <input type="text" name="name" id="name" 
                                    value="{{ old('name', $inventory->name) }}"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('name') border-red-500 @enderror" 
                                    required>
                                @error('name')
                                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="type" class="block text-gray-700 text-sm font-bold mb-2">Type</label>
                                <select name="type" id="type" 
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('type') border-red-500 @enderror" 
                                    required>
                                    <option value="vaccine" {{ old('type', $inventory->type) == 'vaccine' ? 'selected' : '' }}>Vaccine</option>
                                    <option value="medicine" {{ old('type', $inventory->type) == 'medicine' ? 'selected' : '' }}>Medicine</option>
                                    <option value="supply" {{ old('type', $inventory->type) == 'supply' ? 'selected' : '' }}>Supply</option>
                                </select>
                                @error('type')
                                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="manufacturer" class="block text-gray-700 text-sm font-bold mb-2">Manufacturer</label>
                                <input type="text" name="manufacturer" id="manufacturer" 
                                    value="{{ old('manufacturer', $inventory->manufacturer) }}"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            </div>

                            <div class="mb-4">
                                <label for="batch_number" class="block text-gray-700 text-sm font-bold mb-2">Batch Number</label>
                                <input type="text" name="batch_number" id="batch_number" 
                                    value="{{ old('batch_number', $inventory->batch_number) }}"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            </div>

                            <div class="mb-4">
                                <label for="expiry_date" class="block text-gray-700 text-sm font-bold mb-2">Expiry Date</label>
                                <input type="date" name="expiry_date" id="expiry_date" 
                                    value="{{ old('expiry_date', $inventory->expiry_date) }}"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            </div>

                            <div class="mb-4">
                                <label for="quantity" class="block text-gray-700 text-sm font-bold mb-2">Quantity</label>
                                <input type="number" name="quantity" id="quantity" 
                                    value="{{ old('quantity', $inventory->quantity) }}"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                    required min="0">
                            </div>

                            <div class="mb-4">
                                <label for="minimum_quantity" class="block text-gray-700 text-sm font-bold mb-2">Minimum Quantity</label>
                                <input type="number" name="minimum_quantity" id="minimum_quantity" 
                                    value="{{ old('minimum_quantity', $inventory->minimum_quantity) }}"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                    required min="0">
                            </div>

                            <div class="mb-4">
                                <label for="unit" class="block text-gray-700 text-sm font-bold mb-2">Unit</label>
                                <select name="unit" id="unit" 
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('unit') border-red-500 @enderror" 
                                    required>
                                    <option value="">Select Unit</option>
                                    <option value="ml" {{ old('unit', $inventory->unit) == 'ml' ? 'selected' : '' }}>Milliliter (ml)</option>
                                    <option value="mg" {{ old('unit', $inventory->unit) == 'mg' ? 'selected' : '' }}>Milligram (mg)</option>
                                    <option value="g" {{ old('unit', $inventory->unit) == 'g' ? 'selected' : '' }}>Gram (g)</option>
                                    <option value="tablet" {{ old('unit', $inventory->unit) == 'tablet' ? 'selected' : '' }}>Tablet</option>
                                    <option value="capsule" {{ old('unit', $inventory->unit) == 'capsule' ? 'selected' : '' }}>Capsule</option>
                                    <option value="dose" {{ old('unit', $inventory->unit) == 'dose' ? 'selected' : '' }}>Dose</option>
                                    <option value="piece" {{ old('unit', $inventory->unit) == 'piece' ? 'selected' : '' }}>Piece</option>
                                </select>
                                @error('unit')
                                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="unit_price" class="block text-gray-700 text-sm font-bold mb-2">Unit Price</label>
                                <input type="number" name="unit_price" id="unit_price" 
                                    value="{{ old('unit_price', $inventory->unit_price) }}"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                    step="0.01" min="0">
                            </div>

                            <div class="mb-4">
                                <label for="storage_location" class="block text-gray-700 text-sm font-bold mb-2">Storage Location</label>
                                <input type="text" name="storage_location" id="storage_location" 
                                    value="{{ old('storage_location', $inventory->storage_location) }}"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                            <textarea name="description" id="description" rows="3" 
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('description', $inventory->description) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="usage_instructions" class="block text-gray-700 text-sm font-bold mb-2">Usage Instructions</label>
                            <textarea name="usage_instructions" id="usage_instructions" rows="3" 
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('usage_instructions', $inventory->usage_instructions) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="side_effects" class="block text-gray-700 text-sm font-bold mb-2">Side Effects</label>
                            <textarea name="side_effects" id="side_effects" rows="3" 
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('side_effects', $inventory->side_effects) }}</textarea>
                        </div>

                        <div class="flex items-center justify-between mt-6">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Update Item
                            </button>
                            <a href="{{ route('inventory.index') }}" class="text-gray-600 hover:text-gray-900">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 