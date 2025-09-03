<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">Appointment Calendar</h2>
                        <a href="{{ route('appointments.create') }}" 
                           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            New Appointment
                        </a>
                    </div>

                    <div class="mb-4">
                        <div class="grid grid-cols-7 gap-2">
                            @php
                                $startOfWeek = now()->startOfWeek();
                                $endOfWeek = now()->endOfWeek();
                                $currentDate = $startOfWeek->copy();
                            @endphp

                            {{-- Day headers --}}
                            @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                                <div class="text-center font-bold py-2 bg-gray-100">
                                    {{ $day }}
                                </div>
                            @endforeach

                            {{-- Calendar days --}}
                            @while($currentDate <= $endOfWeek)
                                <div class="min-h-[200px] border p-2 {{ $currentDate->isToday() ? 'bg-blue-50' : '' }}">
                                    <div class="text-right text-sm text-gray-500 mb-2">
                                        {{ $currentDate->format('M d') }}
                                    </div>
                                    
                                    @php
                                        $dayAppointments = $appointments->filter(function($appointment) use ($currentDate) {
                                            return $appointment->appointment_time->isSameDay($currentDate);
                                        })->sortBy('appointment_time');
                                    @endphp

                                    @foreach($dayAppointments as $appointment)
                                        <div class="mb-2 p-2 rounded text-sm
                                            {{ $appointment->status === 'completed' ? 'bg-green-100' : 
                                               ($appointment->status === 'cancelled' ? 'bg-red-100' : 'bg-yellow-100') }}">
                                            <div class="font-semibold">
                                                {{ $appointment->appointment_time->format('h:i A') }}
                                            </div>
                                            <div>{{ $appointment->pet->name }}</div>
                                            <div class="text-xs text-gray-600">
                                                {{ Str::limit($appointment->reason, 20) }}
                                            </div>
                                            <a href="{{ route('appointments.show', $appointment) }}" 
                                               class="text-blue-600 hover:text-blue-900 text-xs">
                                                View
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                                @php
                                    $currentDate->addDay();
                                @endphp
                            @endwhile
                        </div>
                    </div>

                    <div class="mt-4">
                        <div class="flex gap-4 text-sm">
                            <div class="flex items-center">
                                <span class="w-3 h-3 bg-yellow-100 rounded-full mr-1"></span>
                                Scheduled
                            </div>
                            <div class="flex items-center">
                                <span class="w-3 h-3 bg-green-100 rounded-full mr-1"></span>
                                Completed
                            </div>
                            <div class="flex items-center">
                                <span class="w-3 h-3 bg-red-100 rounded-full mr-1"></span>
                                Cancelled
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 