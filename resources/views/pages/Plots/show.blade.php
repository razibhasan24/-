@extends('layouts.app')
@section('title', 'Plot Details')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">Plot: {{ $plot->plot_number }}</h2>
    <p><strong>Block:</strong> {{ $plot->block->name }}</p>
    <p><strong>Size:</strong> {{ $plot->size }}</p>
    <p><strong>Price:</strong> {{ $plot->price }}</p>
    <p><strong>Status:</strong> {{ ucfirst($plot->status) }}</p>

    <a href="{{ route('plots.index') }}" class="mt-4 inline-block text-blue-500 hover:underline">Back to Plots</a>
</div>
@endsection
