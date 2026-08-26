<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use Illuminate\Http\Request;

class AcademicSessionController extends Controller
{
    public function index()
    {
        return AcademicSession::orderByDesc('start_date')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_current' => 'boolean',
        ]);

        if ($request->boolean('is_current')) {
            AcademicSession::where('is_current', true)->update(['is_current' => false]);
        }

        return response()->json(AcademicSession::create($validated), 201);
    }

    public function update(Request $request, AcademicSession $academicSession)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date|after:start_date',
            'is_current' => 'boolean',
        ]);

        if ($request->boolean('is_current')) {
            AcademicSession::where('id', '!=', $academicSession->id)->update(['is_current' => false]);
        }

        $academicSession->update($validated);

        return $academicSession;
    }

    public function destroy(AcademicSession $academicSession)
    {
        $academicSession->delete();

        return response()->json(['message' => 'Deleted.']);
    }
}
