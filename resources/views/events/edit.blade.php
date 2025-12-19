<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Event</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto bg-white p-6 shadow rounded">

            <form method="POST" action="{{ route('events.update', $event) }}">
                @csrf
                @method('PUT')

                <label>Title</label>
                <input name="title" value="{{ $event->title }}"
                       class="w-full border p-2 mb-3">

                <label>Description</label>
                <textarea name="description"
                          class="w-full border p-2 mb-3">{{ $event->description }}</textarea>

                <label>Date</label>
                <input type="date" name="event_date"
                       value="{{ $event->event_date }}"
                       class="w-full border p-2 mb-3">

                <label>Location</label>
                <input name="location" value="{{ $event->location }}"
                       class="w-full border p-2 mb-3">

                <button style="background:#ca8a04;color:white;padding:10px 16px;border-radius:6px;">
                    Update Event
                </button>
            </form>

        </div>
    </div>
</x-app-layout>
