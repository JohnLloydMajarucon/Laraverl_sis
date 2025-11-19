<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use Illuminate\Http\Request;

class SemesterController extends Controller
{
    public function index()
    {
        return Semester::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date'
        ]);

        return Semester::create($validated);
    }

    public function show($id)
    {
        return Semester::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $semester = Semester::findOrFail($id);
        $semester->update($request->all());
        return $semester;
    }

    public function destroy($id)
    {
        Semester::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
