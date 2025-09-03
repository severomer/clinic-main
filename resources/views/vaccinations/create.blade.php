<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">Add Vaccination Record - {{ $pet->name }}</h2>
                        <a href="{{ route('pets.show', $pet) }}" class="text-gray-600 hover:text-gray-900">
                            Back to Pet Profile
                        </a>
                    </div>

                    <form action="{{ route('pets.vaccinations.store', $pet) }}" method="POST">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="mb-4">
                                <label for="vaccine_name" class="block text-gray-700 text-sm font-bold mb-2">Vaccine Name</label>
                                <input type="text" name="vaccine_name" id="vaccine_name" 
                                    value="{{ old('vaccine_name') }}"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('vaccine_name') border-red-500 @enderror" 
                                    required>
                                @error('vaccine_name')
                                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="vaccination_date" class="block text-gray-700 text-sm font-bold mb-2">Vaccination Date</label>
                                <input type="date" name="vaccination_date" id="vaccination_date" 
                                    value="{{ old('vaccination_date') }}"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('vaccination_date') border-red-500 @enderror" 
                                    required>
                                @error('vaccination_date')
                                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="next_due_date" class="block text-gray-700 text-sm font-bold mb-2">Next Due Date</label>
                                <input type="date" name="next_due_date" id="next_due_date" 
                                    value="{{ old('next_due_date') }}"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('next_due_date') border-red-500 @enderror">
                                @error('next_due_date')
                                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="administered_by" class="block text-gray-700 text-sm font-bold mb-2">Administered By</label>
                                <select name="administered_by" id="administered_by" 
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('administered_by') border-red-500 @enderror" 
                                    required>
                                    <option value="">Select Veterinarian</option>
                                    @foreach($veterinarians as $vet)
                                        <option value="{{ $vet->id }}" {{ old('administered_by') == $vet->id ? 'selected' : '' }}>
                                            Dr. {{ $vet->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('administered_by')
                                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="inventory_id" class="block text-gray-700 text-sm font-bold mb-2">Select Vaccine from Inventory</label>
                                <select name="inventory_id" id="inventory_id" 
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('inventory_id') border-red-500 @enderror">
                                    <option value="">Select Vaccine</option>
                                    @foreach($vaccines as $vaccine)
                                        <option value="{{ $vaccine->id }}" 
                                            {{ old('inventory_id') == $vaccine->id ? 'selected' : '' }}
                                            data-manufacturer="{{ $vaccine->manufacturer }}"
                                            data-batch="{{ $vaccine->batch_number }}">
                                            {{ $vaccine->name }} (Stock: {{ $vaccine->quantity }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('inventory_id')
                                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="batch_number" class="block text-gray-700 text-sm font-bold mb-2">Batch Number</label>
                                <input type="text" name="batch_number" id="batch_number" 
                                    value="{{ old('batch_number') }}"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            </div>

                            <div class="mb-4">
                                <label for="manufacturer" class="block text-gray-700 text-sm font-bold mb-2">Manufacturer</label>
                                <input type="text" name="manufacturer" id="manufacturer" 
                                    value="{{ old('manufacturer') }}"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="notes" class="block text-gray-700 text-sm font-bold mb-2">Notes</label>
                            <textarea name="notes" id="notes" rows="3" 
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('notes') }}</textarea>
                        </div>

                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Add Vaccination Record
                            </button>
                            <a href="{{ route('pets.show', $pet) }}" class="text-gray-600 hover:text-gray-900">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    document.getElementById('inventory_id').addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        if (selected.value) {
            document.getElementById('manufacturer').value = selected.dataset.manufacturer || '';
            document.getElementById('batch_number').value = selected.dataset.batch || '';
        }
    });
    </script>
    @endpush
</x-app-layout> 