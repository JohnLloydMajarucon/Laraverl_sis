<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index()
    {
        return Grade::with('enrollment')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'enrollment_id' => 'required|exists:enrollments,enrollment_id',
            'grade' => 'required'
        ]);

        return Grade::create($validated);
    }

    public function show($id)
    {
        return Grade::with('enrollment')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $grade = Grade::findOrFail($id);
        $grade->update($request->all());
        return $grade;
    }

    public function destroy($id)
    {
        Grade::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
