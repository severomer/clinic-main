<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">Inventory Item Details</h2>
                        <div>
                            <a href="{{ route('inventory.edit', $inventory) }}" 
                               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mr-2">
                                Edit Item
                            </a>
                            <a href="{{ route('inventory.index') }}" 
                               class="text-gray-600 hover:text-gray-900">
                                Back to Inventory
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <h3 class="text-lg font-semibold mb-2">Basic Information</h3>
                            <div class="bg-gray-50 p-4 rounded">
                                <p><span class="font-semibold">Name:</span> {{ $inventory->name }}</p>
                                <p><span class="font-semibold">Type:</span> {{ ucfirst($inventory->type) }}</p>
                                <p><span class="font-semibold">Quantity:</span> {{ $inventory->quantity }} {{ $inventory->unit }}</p>
                                <p><span class="font-semibold">Minimum Quantity:</span> {{ $inventory->minimum_quantity }} {{ $inventory->unit }}</p>
                                <p><span class="font-semibold">Unit Price:</span> ${{ number_format($inventory->unit_price, 2) }}</p>
                                @if($inventory->isLowStock())
                                    <p class="text-yellow-600 font-semibold mt-2">Low Stock Warning!</p>
                                @endif
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold mb-2">Manufacturing Details</h3>
                            <div class="bg-gray-50 p-4 rounded">
                                <p><span class="font-semibold">Manufacturer:</span> {{ $inventory->manufacturer ?? 'N/A' }}</p>
                                <p><span class="font-semibold">Batch Number:</span> {{ $inventory->batch_number ?? 'N/A' }}</p>
                                <p><span class="font-semibold">Expiry Date:</span> {{ $inventory->expiry_date ? $inventory->expiry_date->format('M d, Y') : 'N/A' }}</p>
                                <p><span class="font-semibold">Storage Location:</span> {{ $inventory->storage_location ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        @if($inventory->description)
                            <div>
                                <h3 class="text-lg font-semibold mb-2">Description</h3>
                                <div class="bg-gray-50 p-4 rounded">
                                    {{ $inventory->description }}
                                </div>
                            </div>
                        @endif

                        @if($inventory->usage_instructions)
                            <div>
                                <h3 class="text-lg font-semibold mb-2">Usage Instructions</h3>
                                <div class="bg-gray-50 p-4 rounded">
                                    {{ $inventory->usage_instructions }}
                                </div>
                            </div>
                        @endif

                        @if($inventory->side_effects)
                            <div>
                                <h3 class="text-lg font-semibold mb-2">Side Effects</h3>
                                <div class="bg-gray-50 p-4 rounded">
                                    {{ $inventory->side_effects }}
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="mt-6">
                        <h3 class="text-lg font-semibold mb-2">Stock Adjustment</h3>
                        <form action="{{ route('inventory.adjust', $inventory) }}" method="POST" class="bg-gray-50 p-4 rounded">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="adjustment" class="block text-gray-700 text-sm font-bold mb-2">
                                        Quantity Adjustment
                                    </label>
                                    <input type="number" name="adjustment" id="adjustment" 
                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                        required>
                                    <p class="text-sm text-gray-600 mt-1">Use positive numbers to add stock, negative to remove</p>
                                </div>
                                <div>
                                    <label for="notes" class="block text-gray-700 text-sm font-bold mb-2">
                                        Adjustment Notes
                                    </label>
                                    <textarea name="notes" id="notes" rows="2"
                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
                                </div>
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Adjust Stock
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 