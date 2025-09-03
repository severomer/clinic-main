<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">Inventory Management</h2>
                        <a href="{{ route('inventory.create') }}" 
                           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Add New Item
                        </a>
                    </div>

                    <div class="mb-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-yellow-100 p-4 rounded-lg">
                                <h3 class="font-bold text-lg">Low Stock Items</h3>
                                <p class="text-2xl">{{ $inventories->where('quantity', '<=', 'minimum_quantity')->count() }}</p>
                            </div>
                            <div class="bg-red-100 p-4 rounded-lg">
                                <h3 class="font-bold text-lg">Expired Items</h3>
                                <p class="text-2xl">{{ $inventories->where('expiry_date', '<', now())->count() }}</p>
                            </div>
                            <div class="bg-green-100 p-4 rounded-lg">
                                <h3 class="font-bold text-lg">Total Items</h3>
                                <p class="text-2xl">{{ $inventories->count() }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expiry Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($inventories as $item)
                                    <tr class="{{ $item->isLowStock() ? 'bg-yellow-50' : '' }}">
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $item->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ ucfirst($item->type) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ $item->quantity }}
                                            @if($item->isLowStock())
                                                <span class="text-yellow-600 text-sm">(Low Stock)</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ $item->expiry_date?->format('M d, Y') ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <button onclick="openAdjustModal({{ $item->id }})" 
                                                    class="text-blue-600 hover:text-blue-900 mr-3">
                                                Adjust Stock
                                            </button>
                                            <a href="{{ route('inventory.edit', $item) }}" 
                                               class="text-green-600 hover:text-green-900 mr-3">
                                                Edit
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $inventories->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 