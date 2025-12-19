<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">My RSVPs</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto bg-white p-6 shadow rounded">
            <table class="w-full border">
                <tr class="bg-gray-200">
                    <th class="border p-2">Event</th>
                    <th class="border p-2">Date</th>
                    <th class="border p-2">Status</th>
                </tr>

                @foreach($rsvps as $rsvp)
                    <tr>
                        <td class="border p-2">{{ $rsvp->event->title }}</td>
                        <td class="border p-2">{{ $rsvp->event->event_date }}</td>
                        <td class="border p-2">{{ $rsvp->status }}</td>
                    </tr>
                @endforeach
            </table>
        </div>
    </div>
</x-app-layout>
