<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Create Event</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto bg-white p-6 shadow rounded">

            <form method="POST" action="{{ route('events.store') }}">
                @csrf

                <label>Title</label>
                <input name="title" class="w-full border p-2 mb-3" required>

                <label>Description</label>
                <textarea name="description" class="w-full border p-2 mb-3" required></textarea>

                <label>Date</label>
                <input type="date" name="event_date" class="w-full border p-2 mb-3" required>

                <label>Location</label>
                <input name="location" class="w-full border p-2 mb-3" required>

                <button type="submit"
                        style="background:#2563eb;color:white;padding:10px 16px;border-radius:6px;">
                    Save Event
                </button>
            </form>

        </div>
    </div>
</x-app-layout>
