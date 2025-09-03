<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $pet->name }}'s Details
            </h2>
            <div class="flex space-x-4">
                <a href="{{ route('pets.edit', $pet) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Edit Pet
                </a>
                <a href="{{ route('pets.vaccinations.create', $pet) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Add Vaccination
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Pet Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="font-medium">Name:</span>
                                    <span>{{ $pet->name }}</span>
                                </div>
                                <div>
                                    <span class="font-medium">Species:</span>
                                    <span>{{ $pet->species }}</span>
                                </div>
                                <div>
                                    <span class="font-medium">Breed:</span>
                                    <span>{{ $pet->breed ?? 'N/A' }}</span>
                                </div>
                                <div>
                                    <span class="font-medium">Gender:</span>
                                    <span>{{ ucfirst($pet->gender) }}</span>
                                </div>
                                <div>
                                    <span class="font-medium">Date of Birth:</span>
                                    <span>{{ $pet->date_of_birth ? $pet->date_of_birth->format('M d, Y') : 'N/A' }}</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold mb-4">Owner Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="font-medium">Name:</span>
                                    <span>{{ $pet->client->full_name }}</span>
                                </div>
                                <div>
                                    <span class="font-medium">Email:</span>
                                    <span>{{ $pet->client->email }}</span>
                                </div>
                                <div>
                                    <span class="font-medium">Phone:</span>
                                    <span>{{ $pet->client->phone ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <h3 class="text-lg font-semibold mb-4">Medical History</h3>
                            <div class="bg-gray-50 p-4 rounded">
                                {{ $pet->medical_history ?? 'No medical history recorded.' }}
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <h3 class="text-lg font-semibold mb-4">Vaccinations</h3>
                            @if($pet->vaccinations->count() > 0)
                                <div class="overflow-x-auto">
                                    <table class="min-w-full table-auto">
                                        <thead>
                                            <tr class="bg-gray-100">
                                                <th class="px-6 py-3 text-left">Vaccine</th>
                                                <th class="px-6 py-3 text-left">Date</th>
                                                <th class="px-6 py-3 text-left">Next Due</th>
                                                <th class="px-6 py-3 text-left">Notes</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($pet->vaccinations as $vaccination)
                                                <tr class="border-b">
                                                    <td class="px-6 py-4">{{ $vaccination->vaccine_name }}</td>
                                                    <td class="px-6 py-4">{{ $vaccination->vaccination_date->format('M d, Y') }}</td>
                                                    <td class="px-6 py-4">{{ $vaccination->next_due_date ? $vaccination->next_due_date->format('M d, Y') : 'N/A' }}</td>
                                                    <td class="px-6 py-4">{{ $vaccination->notes ?? 'N/A' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-gray-500">No vaccinations recorded.</p>
                            @endif
                        </div>

                        <div class="md:col-span-2">
                            <h3 class="text-lg font-semibold mb-4">Recent Appointments</h3>
                            @if($pet->appointments->count() > 0)
                                <div class="overflow-x-auto">
                                    <table class="min-w-full table-auto">
                                        <thead>
                                            <tr class="bg-gray-100">
                                                <th class="px-6 py-3 text-left">Date</th>
                                                <th class="px-6 py-3 text-left">Type</th>
                                                <th class="px-6 py-3 text-left">Status</th>
                                                <th class="px-6 py-3 text-left">Notes</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($pet->appointments as $appointment)
                                                <tr class="border-b">
                                                    <td class="px-6 py-4">{{ $appointment->appointment_time->format('M d, Y H:i') }}</td>
                                                    <td class="px-6 py-4">{{ $appointment->appointment_type }}</td>
                                                    <td class="px-6 py-4">{{ ucfirst($appointment->status) }}</td>
                                                    <td class="px-6 py-4">{{ $appointment->notes ?? 'N/A' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-gray-500">No appointments recorded.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 