<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl" style="color: blue;">Event Categories</h2>
    </x-slot>

   <div class="py-6">
        <div class="max-w-6xl mx-auto bg-white p-6 shadow rounded">

            <a href="{{ route('categories.create') }}"
               style="background:#2563eb;color:black;padding:8px 12px;border-radius:6px;">
                Add Categories
            </a>

        <table class="w-full mt-4 border">
            @foreach($categories as $category)
            <tr>
                <td class="border p-2">{{ $category->name }}</td>
                <td class="border p-2">
                    <a href="{{ route('categories.edit', $category) }}" style="color:blue;">Edit</a>
                    <form method="POST" action="{{ route('categories.destroy', $category) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button style="color:red;">Delete</button>
                        
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</x-app-layout>
