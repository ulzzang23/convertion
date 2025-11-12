<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Conversion</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-900">
    <div class="min-h-screen bg-gradient-to-br from-emerald-50 to-teal-100">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Akbar Conversion</h1>
                    <p class="mt-2 text-gray-600">Manage your material inventory and production</p>
                </div>
            </div>

            <!-- Alerts -->
            @if (session('status'))
                <div class="alert-success mb-6">
                    <p>{{ session('status') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error mb-6">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('error'))
                <div class="alert-error mb-6">
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            <!-- Add Material Card -->
            <div class="card p-6 mb-8">
                <div class="flex items-center mb-4">
                    <div class="flex-shrink-0">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                    <h2 class="ml-3 text-xl font-semibold text-gray-900">Add New Material</h2>
                </div>
                <form method="POST" action="{{ route('materials.store') }}"
                    class="grid grid-cols-1 gap-4 sm:grid-cols-4">
                    @csrf
                    <div>
                        <label class="label" for="name">Material Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required class="input-field"
                            placeholder="Enter material name" />
                    </div>
                    <div>
                        <label class="label" for="quantity">Initial Quantity</label>
                        <input type="number" id="quantity" name="quantity" step="0.01" min="0"
                            value="{{ old('quantity', '0') }}" required class="input-field" placeholder="0.00" />
                    </div>
                    <div>
                        <label class="label" for="unit">Unit of Measure</label>
                        <input type="text" id="unit" name="unit" value="{{ old('unit') }}" placeholder="pcs, m, kg, etc"
                            required class="input-field" />
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="btn-primary w-full sm:w-auto">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Add Material
                        </button>
                    </div>
                </form>
            </div>

            <!-- Materials Table -->
            <div class="card overflow-hidden mb-8">
                <div class="bg-gradient-to-r from-emerald-600 to-teal-600 px-6 py-4">
                    <h2 class="text-lg font-semibold text-white">Material Inventory</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="table">
                        <thead class="table-header">
                            <tr>
                                <th class="table-header">#</th>
                                <th class="table-header">Material Name</th>
                                <th class="table-header">Current Stock</th>
                                <th class="table-header">Unit</th>
                                <th class="table-header">Date Added</th>
                                <th class="table-header">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="table-body">
                            @forelse ($materials as $index => $material)
                                <tr class="hover:bg-gray-50">
                                    <td class="table-body">{{ $index + 1 }}</td>
                                    <td class="table-body font-medium">{{ $material->name }}</td>
                                    <td class="table-body">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                                                    @if($material->quantity > 10) bg-green-100 text-green-800
                                                                                    @elseif($material->quantity > 0) bg-yellow-100 text-yellow-800
                                                                                    @else bg-red-100 text-red-800 @endif">
                                            {{ number_format($material->quantity, 2) }}
                                        </span>
                                    </td>
                                    <td class="table-body">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            {{ $material->unit }}
                                        </span>
                                    </td>
                                    <td class="table-body text-gray-500">{{ $material->created_at->format('M j, Y') }}</td>
                                    <td class="table-body">
                                        <div class="flex items-center space-x-2">
                                            <button type="button"
                                                onclick="editMaterial({{ $material->id }}, '{{ $material->name }}', {{ $material->quantity }}, '{{ $material->unit }}')"
                                                class="btn-secondary text-xs px-2 py-1">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                    </path>
                                                </svg>
                                                Edit
                                            </button>
                                            <form action="{{ route('materials.destroy', $material) }}" method="POST"
                                                class="inline"
                                                onsubmit="return confirm('Are you sure you want to delete this material?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-danger text-xs px-2 py-1">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                        </path>
                                                    </svg>
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m8-5v2m0 0v2m0-2h2m-2 0H8">
                                            </path>
                                        </svg>
                                        <h3 class="mt-2 text-sm font-medium text-gray-900">No materials yet</h3>
                                        <p class="mt-1 text-sm text-gray-500">Get started by adding your first material
                                            above.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Edit Material Modal -->
            <div id="editModal"
                class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex items-center mb-4">
                            <div class="flex-shrink-0">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="ml-3 text-lg font-semibold text-gray-900">Edit Material</h3>
                        </div>
                        <form id="editForm" method="POST" class="space-y-4">
                            @csrf
                            @method('PUT')
                            <div>
                                <label class="label" for="edit_name">Material Name</label>
                                <input type="text" id="edit_name" name="name" required class="input-field" />
                            </div>
                            <div>
                                <label class="label" for="edit_quantity">Quantity</label>
                                <input type="number" id="edit_quantity" name="quantity" step="0.01" min="0" required
                                    class="input-field" />
                            </div>
                            <div>
                                <label class="label" for="edit_unit">Unit of Measure</label>
                                <input type="text" id="edit_unit" name="unit" required class="input-field" />
                            </div>
                            <div class="flex justify-end space-x-3 pt-4">
                                <button type="button" onclick="closeEditModal()" class="btn-secondary">Cancel</button>
                                <button type="submit" class="btn-primary">Update Material</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Production Section -->
            <div class="space-y-6">
                <!-- Produce Product Card -->
                <div class="card p-6">
                    <div class="flex items-center mb-4">
                        <div class="flex-shrink-0">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                </path>
                            </svg>
                        </div>
                        <h2 class="ml-3 text-xl font-semibold text-gray-900">Produce Product</h2>
                    </div>
                    <form action="{{ route('production.store') }}" method="POST"
                        class="grid grid-cols-1 gap-4 sm:grid-cols-6">
                        @csrf
                        <div class="sm:col-span-4">
                            <label class="label" for="produce_product_id">Select Product</label>
                            <select id="produce_product_id" name="product_id" required class="input-field">
                                <option value="" disabled selected>Choose a product to produce</option>
                                @foreach ($products as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-1">
                            <label class="label" for="produce_quantity">Quantity</label>
                            <input id="produce_quantity" type="number" name="quantity" min="1" step="1" value="1"
                                required class="input-field" />
                        </div>
                        <div class="sm:col-span-1 flex items-end">
                            <button type="submit" class="btn-primary w-full sm:w-auto">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                Produce
                            </button>
                        </div>
                    </form>
                    <p class="mt-3 text-sm text-gray-500">Material stocks will be automatically reduced based on product
                        requirements.</p>
                </div>

                <!-- Create Product Card -->
                <div class="card p-6">
                    <div class="flex items-center mb-4">
                        <div class="flex-shrink-0">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                        </div>
                        <h2 class="ml-3 text-xl font-semibold text-gray-900">Create New Product</h2>
                    </div>
                    <form action="{{ route('products.store') }}" method="POST"
                        class="grid grid-cols-1 gap-4 sm:grid-cols-6">
                        @csrf
                        <div class="sm:col-span-4">
                            <label class="label" for="product_name">Product Name</label>
                            <input id="product_name" name="name" value="{{ old('name') }}" required class="input-field"
                                placeholder="Enter product name" />
                        </div>
                        <div class="sm:col-span-2 flex items-end">
                            <button type="submit" class="btn-primary w-full sm:w-auto">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Add Product
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Products List -->
                <div class="space-y-6">
                    @forelse ($products as $product)
                        <div class="card overflow-hidden">
                            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <h3 class="text-lg font-semibold text-white">{{ $product->name }}</h3>
                                        <div class="flex items-center text-blue-100">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                                </path>
                                            </svg>
                                            <span class="text-sm">{{ $product->materials->count() }} materials</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <button onclick="editProduct({{ $product->id }}, '{{ $product->name }}')"
                                            class="btn-secondary text-xs px-3 py-1">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                </path>
                                            </svg>
                                            Edit
                                        </button>
                                        <form action="{{ route('products.destroy', $product) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this product?')"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn-secondary text-xs px-3 py-1 text-red-600 hover:text-red-700 hover:bg-red-50">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="p-6">
                                <div class="mb-6">
                                    <h4 class="text-lg font-medium text-gray-900 mb-4">Required Materials</h4>
                                    @if($product->materials->count() > 0)
                                        <div class="overflow-x-auto">
                                            <table class="table">
                                                <thead class="table-header">
                                                    <tr>
                                                        <th class="table-header">#</th>
                                                        <th class="table-header">Material Name</th>
                                                        <th class="table-header">Required Quantity</th>
                                                        <th class="table-header">Unit</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table-body">
                                                    @foreach ($product->materials as $index => $material)
                                                        <tr class="hover:bg-gray-50">
                                                            <td class="table-body">{{ $index + 1 }}</td>
                                                            <td class="table-body font-medium">{{ $material->name }}</td>
                                                            <td class="table-body">
                                                                {{ number_format($material->pivot->quantity, 2) }}
                                                            </td>
                                                            <td class="table-body">
                                                                <span
                                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                                    {{ $material->unit }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="text-center py-8">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m8-5v2m0 0v2m0-2h2m-2 0H8">
                                                </path>
                                            </svg>
                                            <h3 class="mt-2 text-sm font-medium text-gray-900">No materials attached</h3>
                                            <p class="mt-1 text-sm text-gray-500">Get started by attaching materials to this
                                                product.</p>
                                        </div>
                                    @endif
                                </div>

                                <div class="border-t border-gray-200 pt-6">
                                    <h5 class="text-sm font-medium text-gray-900 mb-4">Attach New Material</h5>
                                    <form action="{{ route('products.materials.attach', $product) }}" method="POST"
                                        class="grid grid-cols-1 gap-4 sm:grid-cols-6">
                                        @csrf
                                        <div class="sm:col-span-3">
                                            <label class="label" for="material_id_{{ $product->id }}">Select
                                                Material</label>
                                            <select id="material_id_{{ $product->id }}" name="material_id" required
                                                class="input-field">
                                                <option value="" disabled selected>Choose a material</option>
                                                @foreach ($materials as $material)
                                                    <option value="{{ $material->id }}">{{ $material->name }}
                                                        ({{ $material->unit }})</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label class="label" for="quantity_{{ $product->id }}">Required Quantity</label>
                                            <input id="quantity_{{ $product->id }}" type="number" name="quantity"
                                                step="0.01" min="0" value="0" required class="input-field"
                                                placeholder="0.00" />
                                        </div>
                                        <div class="sm:col-span-1 flex items-end">
                                            <button type="submit" class="btn-accent w-full sm:w-auto">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                </svg>
                                                Attach
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="card p-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No products yet</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by creating your first product above.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Product Modal -->
    <div id="editProductModal"
        class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Edit Product</h3>
                    <button onclick="closeEditProductModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form id="editProductForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="label" for="edit_product_name">Product Name</label>
                        <input type="text" id="edit_product_name" name="name" required class="input-field"
                            placeholder="Enter product name" />
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeEditProductModal()" class="btn-secondary">Cancel</button>
                        <button type="submit" class="btn-primary">Update Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function editMaterial(id, name, quantity, unit) {
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_quantity').value = quantity;
            document.getElementById('edit_unit').value = unit;
            document.getElementById('editForm').action = `/materials/${id}`;
            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        function editProduct(id, name) {
            document.getElementById('edit_product_name').value = name;
            document.getElementById('editProductForm').action = `/products/${id}`;
            document.getElementById('editProductModal').classList.remove('hidden');
        }

        function closeEditProductModal() {
            document.getElementById('editProductModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('editModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeEditModal();
            }
        });

        document.getElementById('editProductModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeEditProductModal();
            }
        });
    </script>
</body>

</html>