<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // GET: Melihat profil Student sendiri
    public function profile(Request $request)
    {
        $student = $request->user()->student;

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student profile not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $student->load('user'),
        ]);
    }

    // PUT: Mengubah profil Student sendiri
public function updateProfile(Request $request)
{
    $student = $request->user()->student;

    if (!$student) {
        return response()->json([
            'success' => false,
            'message' => 'Student profile not found.',
        ], 404);
    }

    $validated = $request->validate([
        'nis' => 'required|string|max:20|unique:students,nis,' . $student->id,
        'class' => 'required|string|max:50',
        'major' => 'required|string|max:100',
    ]);

    $student->update($validated);

    return response()->json([
        'success' => true,
        'message' => 'Student profile updated successfully.',
        'data' => $student->fresh()->load('user'),
    ]);
}
}