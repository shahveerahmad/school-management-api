<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Section;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function index()
    {
        return Section::with('academicSession')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'academic_session_id' => 'required|exists:academic_sessions,id',
            'name' => 'required|string|max:255',
            'room' => 'nullable|string|max:255',
        ]);

        return response()->json(Section::create($validated), 201);
    }

    public function update(Request $request, Section $section)
    {
        $validated = $request->validate([
            'academic_session_id' => 'sometimes|exists:academic_sessions,id',
            'name' => 'sometimes|string|max:255',
            'room' => 'nullable|string|max:255',
        ]);

        $section->update($validated);

        return $section;
    }

    public function destroy(Section $section)
    {
        $section->delete();

        return response()->json(['message' => 'Deleted.']);
    }
}
