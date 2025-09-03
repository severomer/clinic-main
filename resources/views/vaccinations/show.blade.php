<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">Vaccination Details - {{ $pet->name }}</h2>
                        <div class="space-x-4">
                            <a href="{{ route('pets.show', $pet) }}" class="text-gray-600 hover:text-gray-900">
                                Back to Pet Profile
                            </a>
                            <a href="{{ route('pets.vaccinations.edit', [$pet, $vaccination]) }}" 
                               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Edit Record
                            </a>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-6">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Vaccine Name</dt>
                                <dd class="mt-1 text-lg text-gray-900">{{ $vaccination->vaccine_name }}</dd>
                            </div>

                            <div>
                                <dt class="text-sm font-medium text-gray-500">Vaccination Date</dt>
                                <dd class="mt-1 text-lg text-gray-900">{{ $vaccination->vaccination_date->format('M d, Y') }}</dd>
                            </div>

                            <div>
                                <dt class="text-sm font-medium text-gray-500">Next Due Date</dt>
                                <dd class="mt-1 text-lg text-gray-900">
                                    {{ $vaccination->next_due_date?->format('M d, Y') ?? 'Not specified' }}
                                </dd>
                            </div>

                            <div>
                                <dt class="text-sm font-medium text-gray-500">Administered By</dt>
                                <dd class="mt-1 text-lg text-gray-900">Dr. {{ $vaccination->administrator->name }}</dd>
                            </div>

                            <div>
                                <dt class="text-sm font-medium text-gray-500">Batch Number</dt>
                                <dd class="mt-1 text-lg text-gray-900">{{ $vaccination->batch_number ?? 'Not specified' }}</dd>
                            </div>

                            <div>
                                <dt class="text-sm font-medium text-gray-500">Manufacturer</dt>
                                <dd class="mt-1 text-lg text-gray-900">{{ $vaccination->manufacturer ?? 'Not specified' }}</dd>
                            </div>

                            @if($vaccination->notes)
                                <div class="col-span-2">
                                    <dt class="text-sm font-medium text-gray-500">Notes</dt>
                                    <dd class="mt-1 text-lg text-gray-900">{{ $vaccination->notes }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 