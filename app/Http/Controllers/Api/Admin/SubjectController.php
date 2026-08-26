<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        return Subject::with('department')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20',
            'has_lab' => 'boolean',
            'credit_hours' => 'nullable|integer|min:0',
        ]);

        return response()->json(Subject::create($validated), 201);
    }

    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'department_id' => 'sometimes|exists:departments,id',
            'name' => 'sometimes|string|max:255',
            'code' => 'sometimes|string|max:20',
            'has_lab' => 'boolean',
            'credit_hours' => 'nullable|integer|min:0',
        ]);

        $subject->update($validated);

        return $subject;
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();

        return response()->json(['message' => 'Deleted.']);
    }
}
