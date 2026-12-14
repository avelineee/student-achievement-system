<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;

class AdminController extends Controller
{
    // GET: Melihat semua siswa
    public function students()
    {
        $students = Student::with('user')
            ->withCount('achievements')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $students,
        ]);
    }

    // GET: Melihat detail siswa beserta prestasinya
    public function studentDetail(int $id)
    {
        $student = Student::with([
            'user',
            'achievements.category',
            'achievements.files',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $student,
        ]);
    }
}