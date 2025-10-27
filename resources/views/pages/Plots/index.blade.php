@extends('layouts.app')
@section('title', 'Plots')

@section('content')
<div class="flex justify-between mb-4">
    <h2 class="text-xl font-bold">Plots</h2>
    <a href="{{ route('plots.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Add Plot</a>
</div>

<table class="min-w-full bg-white rounded shadow">
    <thead>
        <tr class="bg-gray-200 text-gray-700">
            <th class="px-4 py-2 border">ID</th>
            <th class="px-4 py-2 border">Block</th>
            <th class="px-4 py-2 border">Plot Number</th>
            <th class="px-4 py-2 border">Size</th>
            <th class="px-4 py-2 border">Price</th>
            <th class="px-4 py-2 border">Status</th>
            <th class="px-4 py-2 border">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($plots as $plot)
        <tr class="text-center border-b">
            <td class="px-4 py-2">{{ $plot->id }}</td>
            <td class="px-4 py-2">{{ $plot->block->name }}</td>
            <td class="px-4 py-2">{{ $plot->plot_number }}</td>
            <td class="px-4 py-2">{{ $plot->size }}</td>
            <td class="px-4 py-2">{{ $plot->price }}</td>
            <td class="px-4 py-2">{{ ucfirst($plot->status) }}</td>
            <td class="px-4 py-2 space-x-1">
                <a href="{{ route('plots.show', $plot->id) }}" class="bg-green-500 text-white px-2 py-1 rounded hover:bg-green-600">View</a>
                <a href="{{ route('plots.edit', $plot->id) }}" class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600">Edit</a>
                <form action="{{ route('plots.destroy', $plot->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                    @csrf @method('DELETE')
                    <button class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
