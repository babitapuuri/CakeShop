@extends('layouts.adminApp')
@section('title', 'Manage Categories')

@section('content')

<!-- Alpine.js -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<div x-data="{ addModal:false, editModal:false, deleteModal:false, selectedCategory:null }" class="p-6">

    <!-- PAGE HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-pink-600">Categories</h2>

        <button @click="addModal = true"
            class="bg-pink-500 hover:bg-pink-600 text-white px-5 py-2 rounded-lg shadow transition">
            + Add Category
        </button>
    </div>

    <!-- CATEGORY TABLE -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-pink-100 text-pink-700">
                <tr>
                    <th class="py-3 px-4">ID</th>
                    <th class="py-3 px-4">Category Name</th>
                    <th class="py-3 px-4">Description</th>
                    <th class="py-3 px-4 text-center">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse($categories as $category)
                <tr>
                    <td class="py-3 px-4">{{ $category->id }}</td>
                    <td class="py-3 px-4 font-semibold">{{ $category->category_name }}</td>
                    <td class="py-3 px-4 text-gray-600">{{ $category->description }}</td>
                    <td class="py-3 px-4 text-center flex justify-center gap-2">

                        <!-- EDIT -->
                        <button @click="editModal = true; selectedCategory = {{ $category }};"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 text-sm rounded">
                            Edit
                        </button>

                        <!-- DELETE -->
                        <button @click="deleteModal = true; selectedCategory = {{ $category }};"
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 text-sm rounded">
                            Delete
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-5 text-gray-500">No categories found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>


    <!-- ===================== ADD CATEGORY MODAL ===================== -->
    <div x-show="addModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
        <div class="bg-white p-6 rounded-lg shadow-lg w-96" @click.away="addModal = false">

            <h2 class="text-xl font-bold mb-4">Add Category</h2>

            <form action="{{ route('admin.storeCategory') }}" method="POST" class="space-y-3">
                @csrf

                <input type="text" name="category_name" class="w-full border p-2 rounded" placeholder="Category Name" required>

                <textarea name="description" class="w-full border p-2 rounded" placeholder="Description" rows="3" required></textarea>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="addModal = false" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                    <button class="px-4 py-2 bg-pink-600 text-white rounded hover:bg-pink-700">Save</button>
                </div>
            </form>
        </div>
    </div>


    <!-- ===================== EDIT CATEGORY MODAL ===================== -->
    <div x-show="editModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
        <div class="bg-white p-6 rounded-lg shadow-lg w-96" @click.away="editModal = false">

            <h2 class="text-xl font-bold mb-4">Edit Category</h2>

            <form :action="'/admin/update/category/' + selectedCategory.id" method="POST" class="space-y-3">
                @csrf
                @method('PUT')

                <input type="text" name="category_name" class="w-full border p-2 rounded" 
                       x-model="selectedCategory.category_name" placeholder="Category Name" required>

                <textarea name="description" class="w-full border p-2 rounded" 
                          x-model="selectedCategory.description" rows="3" placeholder="Description" required></textarea>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="editModal = false" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                    <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update</button>
                </div>
            </form>
        </div>
    </div>


    <!-- ===================== DELETE CATEGORY MODAL ===================== -->
    <div x-show="deleteModal" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center">
        <div class="bg-white p-5 rounded-lg w-80 text-center" @click.away="deleteModal = false">

            <h2 class="text-lg font-bold mb-3">Delete Category?</h2>

            <p class="text-gray-600 mb-4">
                Are you sure you want to delete this category?
            </p>

            <form :action="'/admin/delete/category/' + selectedCategory.id" method="POST">
                @csrf
                @method('DELETE')

                <div class="flex justify-center gap-4">
                    <button type="button" @click="deleteModal = false" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                    <button class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Delete</button>
                </div>
            </form>

        </div>
    </div>

</div>

@endsection
