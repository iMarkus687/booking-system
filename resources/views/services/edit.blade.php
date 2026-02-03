<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit service
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                <form method="POST" action="{{ route('services.update', $service) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block mb-1">Name</label>
                        <input type="text" name="name" class="w-full border rounded px-3 py-2"
                               value="{{ old('name', $service->name) }}">
                        @error('name') <p class="text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1">Duration</label>
                        <input type="number" name="duration" class="w-full border rounded px-3 py-2"
                               value="{{ old('duration', $service->duration) }}">
                        @error('duration') <p class="text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1">Price</label>
                        <input type="number" name="price" class="w-full border rounded px-3 py-2"
                               value="{{ old('price', $service->price) }}">
                        @error('price') <p class="text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <button class="bg-blue-600 text-white px-4 py-2 rounded">
                        Update
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
