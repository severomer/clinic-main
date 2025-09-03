<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">Appointment Details</h2>
                        <div class="flex gap-2">
                            <a href="{{ route('appointments.edit', $appointment) }}" 
                               class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                Edit Appointment
                            </a>
                            <a href="{{ route('appointments.index') }}" 
                               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Back to List
                            </a>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-6 rounded-lg">
                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Pet Name</dt>
                                <dd class="mt-1 text-lg text-gray-900">{{ $appointment->pet->name }}</dd>
                            </div>

                            <div>
                                <dt class="text-sm font-medium text-gray-500">Owner</dt>
                                <dd class="mt-1 text-lg text-gray-900">{{ $appointment->pet->client->full_name }}</dd>
                            </div>

                            <div>
                                <dt class="text-sm font-medium text-gray-500">Veterinarian</dt>
                                <dd class="mt-1 text-lg text-gray-900">Dr. {{ $appointment->vet->name }}</dd>
                            </div>

                            <div>
                                <dt class="text-sm font-medium text-gray-500">Date & Time</dt>
                                <dd class="mt-1 text-lg text-gray-900">{{ $appointment->appointment_time->format('M d, Y h:i A') }}</dd>
                            </div>

                            <div>
                                <dt class="text-sm font-medium text-gray-500">Status</dt>
                                <dd class="mt-1">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        {{ $appointment->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                           ($appointment->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                        {{ ucfirst($appointment->status) }}
                                    </span>
                                </dd>
                            </div>

                            <div class="md:col-span-2">
                                <dt class="text-sm font-medium text-gray-500">Reason for Visit</dt>
                                <dd class="mt-1 text-lg text-gray-900">{{ $appointment->reason }}</dd>
                            </div>

                            @if($appointment->notes)
                                <div class="md:col-span-2">
                                    <dt class="text-sm font-medium text-gray-500">Notes</dt>
                                    <dd class="mt-1 text-lg text-gray-900">{{ $appointment->notes }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 