<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Event Details') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto bg-white p-6 shadow rounded">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Event Info --}}
            <h3 class="text-2xl font-bold mb-2">{{ $event->title }}</h3>

            <p class="mb-2" > 
                <strong>Description:</strong><br>
                {{ $event->description }}
            </p>

            <p class="mb-2">
                <strong>Date:</strong> {{ $event->event_date }}
            </p>

            <p class="mb-4">
                <strong>Location:</strong> {{ $event->location }}
            </p>

            {{-- RSVP Form --}}
            <form method="POST" action="{{ route('events.rsvp', $event) }}">
                @csrf
                <label class="block mb-1 font-semibold">RSVP Status</label>
                <select name="status" class="border p-2 mb-3 w-full rounded">
                    <option value="Going">Going</option>
                    <option value="Not Going">Not Going</option>
                </select>
                <button type="submit"
                        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Submit RSVP
                </button>
            </form>

            {{-- Back Button --}}
            <a href="{{ route('events.index') }}"
               class="mt-4 inline-block text-blue-600 hover:underline">
                ⬅ Back to Events
            </a>

        </div>
    </div>
</x-app-layout>
