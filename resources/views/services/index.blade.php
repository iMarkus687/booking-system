<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Services
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-4">
                <a href="{{ route('services.create') }}"
                   class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    + New service
                </a>
            </div>

            <div class="bg-white shadow-sm rounded-lg p-6">
                @if ($services->isEmpty())
                    <p class="text-gray-500">No services yet.</p>
                @else
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-2">Name</th>
                                <th class="text-left py-2">Duration</th>
                                <th class="text-left py-2">Price</th>
                                <th class="text-left py-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($services as $service)
                                <tr class="border-b align-top">
                                    <td class="py-2">{{ $service->name }}</td>
                                    <td class="py-2">{{ $service->duration }} min</td>
                                    <td class="py-2">{{ number_format($service->price) }} Ft</td>

                                    <td class="py-2">
                                        <div class="flex flex-col space-y-2">

                                            {{-- EDIT / DELETE --}}
                                            <div class="space-x-2">
                                                <a href="{{ route('services.edit', $service) }}"
                                                   class="text-blue-600 hover:underline">
                                                    Edit
                                                </a>

                                                <form action="{{ route('services.destroy', $service) }}"
                                                      method="POST"
                                                      class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="text-red-600 hover:underline"
                                                            onclick="return confirm('Are you sure?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>

                                            {{-- BOOKING FORM --}}
                                            @if ($errors->has('time'))
                                                <div class="text-red-600 text-sm mb-2">
                                                    {{ $errors->first('time') }}
                                                </div>
                                            @endif

                                            <form method="POST"
                                                  action="{{ route('booking.store') }}"
                                                  class="flex flex-col space-y-1">
                                                @csrf

                                                <input type="hidden" name="service_id" value="{{ $service->id }}">

                                                <input type="date"
                                                       name="date"
                                                       class="border rounded px-2 py-1 text-sm"
                                                       required>

                                                <input type="time"
                                                       name="time"
                                                       class="border rounded px-2 py-1 text-sm"
                                                       required>

                                                <button
                                                    class="bg-green-600 text-white text-sm px-3 py-1 rounded hover:bg-green-700">
                                                    Book
                                                </button>
                                            </form>

                                        </div>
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
