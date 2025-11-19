<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        return Student::with(['program'])->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required',
            'last_name'  => 'required',
            'date_of_birth' => 'required|date',
            'gender' => 'required',
            'email' => 'required|email|unique:students',
            'contact_number' => 'required',
            'address' => 'required',
            'program_id' => 'required|exists:programs,program_id'
        ]);

        return Student::create($validated);
    }

    public function show($id)
    {
        return Student::with(['program'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'email' => 'email|unique:students,email,' . $id . ',student_id'
        ]);

        $student->update($request->all());
        return $student;
    }

    public function destroy($id)
    {
        Student::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }

    // 🔍 SEARCH FUNCTION (now correctly inside the class)
    public function search($keyword)
    {
        return Student::where('first_name', 'LIKE', "%$keyword%")
            ->orWhere('last_name', 'LIKE', "%$keyword%")
            ->orWhere('email', 'LIKE', "%$keyword%")
            ->with('program')
            ->get();
    }
}

