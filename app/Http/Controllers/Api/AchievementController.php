<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AchievementService;
use App\Models\Achievement;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    protected AchievementService $achievementService;

    public function __construct(AchievementService $achievementService)
    {
        $this->achievementService = $achievementService;
    }

    // Melihat daftar prestasi berdasarkan role

public function index(Request $request)
{
    $user = $request->user();

    $validated = $request->validate([
    'status' => 'sometimes|in:PENDING,APPROVED,REJECTED',
    'category_id' => 'sometimes|integer|exists:categories,id',
    'search' => 'sometimes|string|max:255',
    'per_page' => 'sometimes|integer|min:1|max:100',
    'sort' => 'sometimes|in:asc,desc',
]);

    $studentId = null;

    if ($user->role === 'STUDENT') {
        $student = $user->student;

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student profile not found.',
            ], 404);
        }

        $studentId = $student->id;
    }

    $achievements = $this->achievementService->getFilteredAchievements(
        $validated,
        $studentId
    );

    return response()->json([
        'success' => true,
        'data' => $achievements,
    ]);
}

    // Admin memverifikasi pengajuan prestasi
    public function verify(Request $request, int $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:APPROVED,REJECTED',
            'rejection_reason' => 'required_if:status,REJECTED|nullable|string',
        ]);

        $achievement = $this->achievementService->getAchievementById($id);

        $this->achievementService->verifyAchievement($achievement, [
            'status' => $validated['status'],
            'rejection_reason' => $validated['status'] === 'REJECTED'
                ? $validated['rejection_reason']
                : null,
            'verified_by' => $request->user()->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Achievement verification completed.',
            'data' => $achievement->fresh(),
        ]);
    }

    // Student mengajukan prestasi
public function store(Request $request)
{
    $validated = $request->validate([
        'category_id' => 'required|exists:categories,id',
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'level' => 'required|in:SCHOOL,CITY,PROVINCE,NATIONAL,INTERNATIONAL',
        'achievement_date' => 'required|date',
        'files' => 'required|array|min:1',
        'files.*' => 'file|mimes:pdf,jpg,jpeg,png|max:2048',
    ]);

    $student = $request->user()->student;

    if (!$student) {
        return response()->json([
            'success' => false,
            'message' => 'Student profile not found.',
        ], 404);
    }

    $achievement = $this->achievementService->createAchievement([
        'student_id' => $student->id,
        'category_id' => $validated['category_id'],
        'title' => $validated['title'],
        'description' => $validated['description'] ?? null,
        'level' => $validated['level'],
        'achievement_date' => $validated['achievement_date'],
        'status' => 'PENDING',
    ]);

    foreach ($request->file('files') as $file) {
        $path = $file->store('achievement-files', 'public');

        $this->achievementService->createAchievementFile($achievement, [
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $file->getClientMimeType(),
        ]);
    }

    return response()->json([
        'success' => true,
        'message' => 'Achievement submitted successfully.',
        'data' => $achievement->load('category', 'files'),
    ], 201);
}

// Melihat detail satu prestasi
public function show(Request $request, int $id)
{
    $achievement = $this->achievementService->getAchievementDetail($id);

    $user = $request->user();

    // Student hanya boleh melihat prestasinya sendiri
    if ($user->role === 'STUDENT') {
        $student = $user->student;

        if (!$student || $achievement->student_id !== $student->id) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to view this achievement.',
            ], 403);
        }
    }

    return response()->json([
        'success' => true,
        'data' => $achievement,
    ]);
}


}

