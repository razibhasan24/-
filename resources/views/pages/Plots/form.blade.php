@php $isEdit = isset($plot); @endphp

<form action="{{ $isEdit ? route('plots.update', $plot->id) : route('plots.store') }}" method="POST" class="bg-white p-6 rounded shadow">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="mb-4">
        <label for="block_id" class="block font-semibold mb-1">Block</label>
        <select name="block_id" id="block_id" class="w-full border rounded p-2">
            <option value="">Select Block</option>
            @foreach($blocks as $block)
                <option value="{{ $block->id }}" {{ old('block_id', $isEdit ? $plot->block_id : '') == $block->id ? 'selected' : '' }}>{{ $block->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label for="plot_number" class="block font-semibold mb-1">Plot Number</label>
        <input type="text" name="plot_number" id="plot_number" class="w-full border rounded p-2" value="{{ old('plot_number', $isEdit ? $plot->plot_number : '') }}" required>
    </div>

    <div class="mb-4">
        <label for="size" class="block font-semibold mb-1">Size</label>
        <input type="text" name="size" id="size" class="w-full border rounded p-2" value="{{ old('size', $isEdit ? $plot->size : '') }}" required>
    </div>

    <div class="mb-4">
        <label for="price" class="block font-semibold mb-1">Price</label>
        <input type="number" name="price" id="price" class="w-full border rounded p-2" value="{{ old('price', $isEdit ? $plot->price : '') }}" required>
    </div>

    <div class="mb-4">
        <label for="status" class="block font-semibold mb-1">Status</label>
        <select name="status" id="status" class="w-full border rounded p-2">
            <option value="available" {{ old('status', $isEdit ? $plot->status : '') == 'available' ? 'selected' : '' }}>Available</option>
            <option value="booked" {{ old('status', $isEdit ? $plot->status : '') == 'booked' ? 'selected' : '' }}>Booked</option>
        </select>
    </div>

    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">{{ $isEdit ? 'Update' : 'Create' }}</button>
    <a href="{{ route('plots.index') }}" class="ml-2 text-gray-600 hover:underline">Cancel</a>
</form>
