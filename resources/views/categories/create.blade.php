<x-app-layout>
    <div class="p-6 max-w-md mx-auto bg-white shadow rounded">
        <form method="POST" action="{{ route('categories.store') }}">
            @csrf
            <label style="color: blue;"> <strong>Category Name</strong></label>
            <input name="name" class="w-full border p-2 mb-3">
            <button class="bg-gray-400 text-black px-4 py-2 rounded"  style="background:#2563eb;color:black;padding:5px 7px;border-radius:3px;">
                Save
            </button>
        </form>
    </div>
</x-app-layout>
