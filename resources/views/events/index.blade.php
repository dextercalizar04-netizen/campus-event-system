<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl" style=color:blue>Event List</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto bg-white p-6 shadow rounded">

            <a href="{{ route('events.create') }}"
               style="background:#2563eb;color:black;padding:8px 12px;border-radius:6px;">
                Add Event
            </a>

            <table class="w-full mt-4 border">
                <tr class="bg-gray-200">
                    <th class="border p-2">Title</th>
                    <th class="border p-2">Date</th>
                    <th class="border p-2">Location</th>
                    <th class="border p-2">Actions</th>
                </tr>

                @foreach($events as $event)
                <tr>
                    <td class="border p-2">{{ $event->title }}</td>
                    <td class="border p-2">{{ $event->event_date }}</td>
                    <td class="border p-2">{{ $event->location }}</td>
                    <td class="border p-2">
                        <a href="{{ route('events.show', $event) }}" style="color: green;">View</a> |
                        <a href="{{ route('events.edit', $event) }}" style="color: blue;">Edit</a> |
                        <form method="POST"
                              action="{{ route('events.destroy', $event) }}"
                              style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Delete event?')" style="color: red;">
                             Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </table>

        </div>
    </div>
</x-app-layout>
