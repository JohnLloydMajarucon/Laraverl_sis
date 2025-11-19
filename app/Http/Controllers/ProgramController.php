<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index()
    {
        return Program::with('department')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'program_name' => 'required',
            'degree_type' => 'required',
            'duration_years' => 'required|integer',
            'department_id' => 'required|exists:departments,department_id'
        ]);

        return Program::create($validated);
    }

    public function show($id)
    {
        return Program::with('department')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $program = Program::findOrFail($id);
        $program->update($request->all());
        return $program;
    }

    public function destroy($id)
    {
        Program::findOrFail($id)->delete();
        return response()->json(['message' => 'Program deleted']);
    }
}
