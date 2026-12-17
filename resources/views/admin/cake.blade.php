@extends('layouts.adminApp')

@section('title', 'Manage Cakes')

@section('content')

<div class="p-6">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Manage Cakes</h1>

        <button id="openAddModal"
            class="bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
            + Add New Cake
        </button>
    </div>

    <!-- Table -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full border-collapse">
            <thead class="bg-pink-100 text-gray-700">
                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Image</th>
                    <th class="p-3 text-left">Name</th>
                    <th class="p-3 text-left">Category</th>
                    <th class="p-3 text-left">Price</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-center">Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($cakes as $cake)
                <tr class="border-b hover:bg-pink-50 transition">

                    <td class="p-3">{{ $cake->id }}</td>

                    <td class="p-3">
                        @if($cake->image)
                            <img src="{{ asset('uploads/cakeImages/'.$cake->image) }}" class="w-16 h-16 object-cover rounded">
                        @else
                            <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center text-sm text-gray-500">
                                No Image
                            </div>
                        @endif
                    </td>

                    <td class="p-3 font-semibold">{{ $cake->name }}</td>

                    <td class="p-3">{{ $cake->category->category_name ?? 'N/A' }}</td>

                    <td class="p-3 text-pink-600 font-bold">Rs. {{ number_format($cake->price, 2) }}</td>

                    <td class="p-3">
                        <span class="px-3 py-1 text-sm rounded-full 
                        {{ $cake->status ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $cake->status ? 'Active' : 'Inactive' }}
                        </span>
                    </td>

                    <td class="p-3 flex gap-2 justify-center">

                        <!-- Edit -->
                        <button 
                            class="editBtn px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition"
                            data-cake='@json($cake)'>
                            Edit
                        </button>

                        <!-- Delete -->
                        <button
                            class="deleteBtn px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition"
                            data-cake='@json($cake)'>
                            Delete
                        </button>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- ===================== MODALS ===================== -->
    <!-- Add Modal -->
    <div id="addModal" class="fixed inset-0 flex items-center justify-center hidden">
        <div class="bg-white p-6 rounded-lg shadow-lg w-96">
            <h2 class="text-xl font-bold mb-4">Add New Cake</h2>
            <form action="{{ route('admin.storecake') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <input type="text" name="name" class="w-full border p-2 rounded" placeholder="Cake Name" required>
                <select name="category_id" class="w-full border p-2 rounded" required>
                    <option value="">Select Category</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}">{{ $c->category_name }}</option>
                    @endforeach
                </select>
                <textarea name="description" class="w-full border p-2 rounded" placeholder="Description"></textarea>
                <input type="number" name="price" step="0.01" class="w-full border p-2 rounded" placeholder="Price" required>
                <input type="file" name="image" class="w-full border p-2 rounded">
                <select name="status" class="w-full border p-2 rounded">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" class="closeBtn px-4 py-2 bg-gray-300 rounded">Cancel</button>
                    <button class="px-4 py-2 bg-pink-600 text-white rounded hover:bg-pink-700">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="fixed inset-0 flex items-center justify-center hidden">
        <div class="bg-white p-6 rounded-lg shadow-lg w-96">
            <h2 class="text-xl font-bold mb-4">Edit Cake</h2>
            <form id="editForm" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                @method('PUT')
                <input type="text" name="name" id="editName" class="w-full border p-2 rounded" required>
                <select name="category_id" id="editCategory" class="w-full border p-2 rounded">
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}">{{ $c->category_name }}</option>
                    @endforeach
                </select>
                <textarea name="description" id="editDescription" class="w-full border p-2 rounded"></textarea>
                <input type="number" name="price" step="0.01" id="editPrice" class="w-full border p-2 rounded" required>
                <input type="file" name="image" class="w-full border p-2 rounded">
                <select name="status" id="editStatus" class="w-full border p-2 rounded">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" class="closeBtn px-4 py-2 bg-gray-300 rounded">Cancel</button>
                    <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Modal -->
    <div id="deleteModal" class="fixed inset-0  flex items-center justify-center hidden">
        <div class="bg-white p-5 rounded-lg w-80 text-center">
            <h2 class="text-lg font-bold mb-3">Delete Cake?</h2>
            <p class="text-gray-600 mb-4">Are you sure you want to delete this cake?</p>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex justify-center gap-4">
                    <button type="button" class="closeBtn px-4 py-2 bg-gray-300 rounded">Cancel</button>
                    <button class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Delete</button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
    // ------------------- MODAL HANDLING -------------------
    const addModal = document.getElementById('addModal');
    const editModal = document.getElementById('editModal');
    const deleteModal = document.getElementById('deleteModal');

    // Open add modal
    document.getElementById('openAddModal').addEventListener('click', () => {
        addModal.classList.remove('hidden');
    });

    // Close buttons
    document.querySelectorAll('.closeBtn').forEach(btn => {
        btn.addEventListener('click', () => {
            addModal.classList.add('hidden');
            editModal.classList.add('hidden');
            deleteModal.classList.add('hidden');
        });
    });

    // Edit buttons
    document.querySelectorAll('.editBtn').forEach(btn => {
        btn.addEventListener('click', () => {
            const cake = JSON.parse(btn.dataset.cake);
            document.getElementById('editName').value = cake.name;
            document.getElementById('editCategory').value = cake.category_id;
            document.getElementById('editDescription').value = cake.description || '';
            document.getElementById('editPrice').value = cake.price;
            document.getElementById('editStatus').value = cake.status;

            document.getElementById('editForm').action = '/admin/update/cake/' + cake.id;

            editModal.classList.remove('hidden');
        });
    });

    // Delete buttons
    document.querySelectorAll('.deleteBtn').forEach(btn => {
        btn.addEventListener('click', () => {
            const cake = JSON.parse(btn.dataset.cake);
            document.getElementById('deleteForm').action = '/admin/delete/cake/' + cake.id;
            deleteModal.classList.remove('hidden');
        });
    });

    // Close modal when clicking outside
    [addModal, editModal, deleteModal].forEach(modal => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.add('hidden');
            }
        });
    });
</script>

@endsection
