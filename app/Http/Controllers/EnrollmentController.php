<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index()
    {
        return Enrollment::with(['student', 'course', 'semester'])->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,student_id',
            'course_id' => 'required|exists:courses,course_id',
            'sem_id' => 'required|exists:semesters,sem_id',
            'enrollment_date' => 'required|date'
        ]);

        return Enrollment::create($validated);
    }

    public function show($id)
    {
        return Enrollment::with(['student', 'course', 'semester'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $enrollment = Enrollment::findOrFail($id);
        $enrollment->update($request->all());
        return $enrollment;
    }

    public function destroy($id)
    {
        Enrollment::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
