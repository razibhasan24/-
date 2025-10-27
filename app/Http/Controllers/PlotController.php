<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plot;
use App\Models\Block;

class PlotController extends Controller
{
    // সব ডেটা দেখায়
    public function index()
    {
        $plots = Plot::with('block')->get();
        return view('pages.plots.index', compact('plots'));
    }

      // নতুন plot form
    public function create()
    {
        $blocks = Block::all(); 
        return view('pages.plots.create', compact('blocks'));
    }

    // নতুন ডেটা সংরক্ষণ করে
    public function store(Request $request)
    {
        $request->validate([
            'block_id' => 'required|exists:blocks,id',
            'plot_number' => 'required|string',
            'size' => 'required|string',
            'price' => 'required|numeric',
            'status' => 'required|string',
        ]);

        Plot::create($request->all());
        return redirect()->back()->with('success', 'Plot created successfully');
    }

    // নির্দিষ্ট ডেটা দেখায়
    public function show($id)
    {
        $plot = Plot::with('block')->findOrFail($id);
        return view('pages.plots.show', compact('plot'));
    }

    // ডেটা আপডেট করে
    public function update(Request $request, $id)
    {
        $plot = Plot::findOrFail($id);
        $plot->update($request->all());
        return redirect()->back()->with('success', 'Plot updated successfully');
    }

    // ডেটা মুছে ফেলে
    public function destroy($id)
    {
        Plot::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Plot deleted successfully');
    }
}
