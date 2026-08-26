<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\Teacher;
use App\Models\TeacherDepartmentAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function index()
    {
        return Teacher::with('user', 'currentDepartment.department')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'employee_code' => 'required|string|unique:teachers,employee_code',
            'designation' => 'nullable|string|max:255',
            'qualification' => 'nullable|string|max:255',
            'joining_date' => 'nullable|date',
            'department_id' => 'required|exists:departments,id',
        ]);

        $teacher = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'teacher',
                'status' => 'active',
            ]);

            $teacher = Teacher::create([
                'user_id' => $user->id,
                'employee_code' => $validated['employee_code'],
                'designation' => $validated['designation'] ?? null,
                'qualification' => $validated['qualification'] ?? null,
                'joining_date' => $validated['joining_date'] ?? null,
            ]);

            $currentSession = AcademicSession::where('is_current', true)->firstOrFail();

            TeacherDepartmentAssignment::create([
                'teacher_id' => $teacher->id,
                'department_id' => $validated['department_id'],
                'academic_session_id' => $currentSession->id,
                'is_current' => true,
            ]);

            return $teacher;
        });

        return response()->json($teacher->load('user', 'currentDepartment.department'), 201);
    }
}
