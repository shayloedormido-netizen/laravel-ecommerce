<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 p-6 max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Edit Product</h1>

    @if ($errors->any())
        <div class="p-3 rounded-lg bg-red-100 text-red-900 font-bold mb-4">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data" class="bg-white p-5 rounded-xl border">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="font-semibold">Product Name</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full border rounded-lg px-3 py-2">
        </div>

        <div class="mb-4">
            <label class="font-semibold">Category</label>
            <select name="category_id" required class="w-full border rounded-lg px-3 py-2">
                <option value="">Select Category</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="font-semibold">Price</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required class="w-full border rounded-lg px-3 py-2">
        </div>

        <div class="mb-4">
            <label class="font-semibold">Stock</label>
            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required class="w-full border rounded-lg px-3 py-2">
        </div>

        <div class="mb-4">
            <label class="font-semibold">Description</label>
            <textarea name="description" required class="w-full border rounded-lg px-3 py-2">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="font-semibold">Current Image</label>
            <br>
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-20 h-20 object-cover rounded-lg border mb-2">
            <br>
            <label class="font-semibold">New Image (Optional)</label>
            <input type="file" name="image" accept="image/*" class="w-full border rounded-lg px-3 py-2">
        </div>

        <button type="submit" class="bg-emerald-600 text-white font-bold py-2 px-5 rounded-lg">Update Product</button>
        <a href="{{ route('products.index') }}" class="ml-3 text-indigo-600 font-bold">Back</a>
    </form>
</body>
</html>