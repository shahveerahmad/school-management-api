<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\TeacherDepartmentAssignment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index()
    {
        return Department::with('hod.user', 'subjects')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:departments,code',
        ]);

        return response()->json(Department::create($validated), 201);
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'code' => 'sometimes|string|max:20|unique:departments,code,' . $department->id,
            'hod_id' => [
                'nullable',
                'exists:teachers,id',
                Rule::unique('departments', 'hod_id')->ignore($department->id),
                function ($attribute, $value, $fail) use ($department) {
                    if ($value === null) {
                        return;
                    }

                    $isMember = TeacherDepartmentAssignment::where('teacher_id', $value)
                        ->where('department_id', $department->id)
                        ->where('is_current', true)
                        ->exists();

                    if (! $isMember) {
                        $fail('This teacher must currently belong to the department before being appointed HOD.');
                    }
                },
            ],
        ]);

        $department->update($validated);

        return $department;
    }

    public function destroy(Department $department)
    {
        $department->delete();

        return response()->json(['message' => 'Deleted.']);
    }
}
