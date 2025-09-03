<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Quick Actions -->
            <div class="mb-6">
                <div class="flex gap-4">
                    <a href="{{ route('appointments.create') }}" 
                        class="flex-1 bg-white group hover:bg-blue-100 border border-blue-200 p-6 rounded-lg shadow-sm cursor-pointer">
                        <div class="text-2xl mb-2">📅</div>
                        <h3 class="text-lg font-semibold mb-1 text-blue-700 group-hover:text-blue-800">New Appointment</h3>
                        <p class="text-sm text-blue-600 group-hover:text-blue-700">Schedule a new appointment</p>
                    </a>
                    <a href="{{ route('clients.create') }}" 
                        class="flex-1 bg-white group hover:bg-purple-100 border border-purple-200 p-6 rounded-lg shadow-sm cursor-pointer">
                        <div class="text-2xl mb-2">👤</div>
                        <h3 class="text-lg font-semibold mb-1 text-purple-700 group-hover:text-purple-800">Register Client</h3>
                        <p class="text-sm text-purple-600 group-hover:text-purple-700">Add a new client</p>
                    </a>
                    <a href="{{ route('pets.create') }}" 
                        class="flex-1 bg-white group hover:bg-green-100 border border-green-200 p-6 rounded-lg shadow-sm cursor-pointer">
                        <div class="text-2xl mb-2">🐾</div>
                        <h3 class="text-lg font-semibold mb-1 text-green-700 group-hover:text-green-800">Register Pet</h3>
                        <p class="text-sm text-green-600 group-hover:text-green-700">Add a new pet</p>
                    </a>
                </div>
            </div>

            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-gray-500 text-sm">Today's Appointments</div>
                        <div class="text-2xl font-bold">
                            {{ \App\Models\Appointment::whereDate('appointment_time', today())->count() }}
                        </div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-gray-500 text-sm">Total Pets</div>
                        <div class="text-2xl font-bold">{{ \App\Models\Pet::count() }}</div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-gray-500 text-sm">Pending Appointments</div>
                        <div class="text-2xl font-bold">
                            {{ \App\Models\Appointment::where('status', 'scheduled')->count() }}
                        </div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-gray-500 text-sm">This Week's Appointments</div>
                        <div class="text-2xl font-bold">
                            {{ \App\Models\Appointment::whereBetween('appointment_time', [now()->startOfWeek(), now()->endOfWeek()])->count() }}
                        </div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-gray-500 text-sm">Total Clients</div>
                        <div class="text-2xl font-bold">{{ \App\Models\Client::count() }}</div>
                    </div>
                </div>
            </div>

            <!-- Today's Schedule -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold">Today's Schedule</h2>
                        <a href="{{ route('appointments.index') }}" class="text-blue-600 hover:text-blue-900">View All</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pet</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Owner</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reason</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse(\App\Models\Appointment::with(['pet.owner', 'vet'])
                                    ->whereDate('appointment_time', today())
                                    ->orderBy('appointment_time')
                                    ->get() as $appointment)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ $appointment->appointment_time->format('h:i A') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $appointment->pet->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $appointment->pet->owner->name }}</td>
                                        <td class="px-6 py-4">{{ $appointment->reason }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                {{ $appointment->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                                   ($appointment->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                {{ ucfirst($appointment->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <a href="{{ route('appointments.show', $appointment) }}" class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                                            <a href="{{ route('appointments.edit', $appointment) }}" class="text-green-600 hover:text-green-900">Edit</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                            No appointments scheduled for today
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Recent Clients -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold">Recently Added Clients</h2>
                        <a href="{{ route('clients.index') }}" class="text-blue-600 hover:text-blue-900">View All</a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @forelse(\App\Models\Client::latest()->take(3)->get() as $client)
                            <div class="border rounded-lg p-4">
                                <div class="text-lg font-semibold mb-2">{{ $client->full_name }}</div>
                                <div class="text-sm text-gray-600">
                                    <p>Email: {{ $client->email }}</p>
                                    <p>Phone: {{ $client->phone ?? 'N/A' }}</p>
                                    <p>Pets: {{ $client->pets->count() }}</p>
                                </div>
                                <div class="mt-3">
                                    <a href="{{ route('clients.edit', $client) }}" class="text-blue-600 hover:text-blue-900">Edit Details</a>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-3 text-center text-gray-500">
                                No clients have been added yet
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Recent Pets -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold">Recently Added Pets</h2>
                        <a href="{{ route('pets.index') }}" class="text-blue-600 hover:text-blue-900">View All</a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @forelse($recentPets as $pet)
                            <div class="border rounded-lg p-4">
                                <div class="text-lg font-semibold mb-2">{{ $pet->name }}</div>
                                <div class="text-sm text-gray-600">
                                    <p>Species: {{ $pet->species }}</p>
                                    <p>Owner: {{ $pet->client->full_name }}</p>
                                    <p>Added: {{ $pet->created_at->diffForHumans() }}</p>
                                </div>
                                <div class="mt-3">
                                    <a href="{{ route('pets.show', $pet) }}" class="text-blue-600 hover:text-blue-900">View Details</a>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-3 text-center text-gray-500">
                                No pets have been added yet
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
