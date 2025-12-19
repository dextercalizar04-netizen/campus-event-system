<x-app-layout>
    <div class="p-6 max-w-md mx-auto bg-white shadow rounded">
        <form method="POST" action="{{ route('categories.update', $category) }}">
            @csrf
            @method('PUT')
            <label>Category Name</label>
            <input name="name" value="{{ $category->name }}" class="w-full border p-2 mb-3">
            <button class="bg-gray-600 text-black px-4 py-2 rounded" style="background:#2563eb;color:black;padding:5px 7px;border-radius:3px;">
                Update
            </button>
        </form>
    </div>
</x-app-layout>
