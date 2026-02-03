<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            My bookings
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                @if(session('succes'))
                    <div class="mb-4 text-green-600">
                        {{ session('success') }}
                    </div>
                @endif
                
                @if ($bookings->isEmpty())
                    <p class="text-gray-500">You have no bookings yet.</p>
                @else
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-2">Service</th>
                                <th class="text-left py-2">Date</th>
                                <th class="text-left py-2">Time</th>
                                <th class="text-left py-2"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bookings as $booking)
                                <tr class="border-b">
                                    <td class="py-2">{{ $booking->service->name }}</td>
                                    <td class="py-2">{{ $booking->date }}</td>
                                    <td class="py-2">{{ $booking->time }}</td>
                                    <td class="py-2">
                                        <form method="POST"
                                              action="{{ route('bookings.destroy', $booking) }}">
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                class="text-red-600 hover:underline"
                                                onclick="return confirm('Cancel this booking?')">
                                                Cancel
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
