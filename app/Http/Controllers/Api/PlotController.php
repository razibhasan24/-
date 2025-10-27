<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Plot;
use App\Models\Block;
use Illuminate\Http\Request;

class PlotController extends Controller
{
    // ✅ সমস্ত প্লট তালিকা
    public function index()
    {
        $plots = Plot::with('block')->orderBy('id', 'desc')->get();

        return response()->json([
            'success' => true,
            'message' => 'All plots fetched successfully',
            'data' => $plots
        ]);
    }

    // ✅ নতুন প্লট তৈরি
    public function store(Request $request)
    {
        $request->validate([
            'block_id' => 'required|exists:blocks,id',
            'plot_number' => 'required|string',
            'size' => 'required|string',
            'price' => 'required|numeric',
            'status' => 'required|in:available,sold,reserved',
        ]);

        $plot = Plot::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Plot created successfully',
            'data' => $plot
        ], 201);
    }

    // ✅ একক প্লট প্রদর্শন
    public function show($id)
    {
        $plot = Plot::with('block')->findOrFail($id);
        return response()->json(['success' => true, 'data' => $plot]);
    }

    // ✅ প্লট আপডেট
    public function update(Request $request, $id)
    {
        $plot = Plot::findOrFail($id);
        $plot->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Plot updated successfully',
            'data' => $plot
        ]);
    }

    // ✅ প্লট মুছে ফেলা
    public function destroy($id)
    {
        Plot::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Plot deleted successfully'
        ]);
    }
}
