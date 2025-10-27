<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Plot;
use Illuminate\Http\Request;

class PlotController extends Controller
{
    public function index() {
        return response()->json(Plot::with('block')->get());
    }

    public function store(Request $request) {
        $plot = Plot::create($request->all());
        return response()->json($plot, 201);
    }

    public function update(Request $request, Plot $plot) {
        $plot->update($request->all());
        return response()->json($plot);
    }

    public function destroy(Plot $plot) {
        $plot->delete();
        return response()->json(null, 204);
    }
}