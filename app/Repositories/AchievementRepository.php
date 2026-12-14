<?php

namespace App\Repositories;

use App\Models\Achievement;

class AchievementRepository
{
    public function getAll()
    {
        return Achievement::with([
            'category',
            'student.user',
            'files',
        ])->get();
    }

    public function findById(int $id)
    {
        return Achievement::findOrFail($id);
    }

    public function create(array $data)
    {
        return Achievement::create($data);
    }

    public function update(Achievement $achievement, array $data)
    {
        $achievement->update($data);

        return $achievement;
    }

    public function createFile(Achievement $achievement, array $fileData)
{
    return $achievement->files()->create($fileData);
}

public function getByStudentId(int $studentId)
{
    return Achievement::with([
        'category',
        'student.user', 
        'files'
        ])
        ->where('student_id', $studentId)
        ->get();
}

public function findDetailedById(int $id)
{
    return Achievement::with([
        'category',
        'student.user',
        'files',
    ])->findOrFail($id);

}



public function getFiltered(array $filters, ?int $studentId = null)
{
    $query = Achievement::with([
        'category',
        'student.user',
        'files',
    ]);

    if ($studentId !== null) {
        $query->where('student_id', $studentId);
    }

    if (!empty($filters['status'])) {
        $query->where('status', $filters['status']);
    }

    if (!empty($filters['category_id'])) {
        $query->where('category_id', $filters['category_id']);
    }
    if (!empty($filters['search'])) {
    $query->where('title', 'like', '%' . $filters['search'] . '%');
}
if (!empty($filters['sort'])) {
    $query->orderBy('achievement_date', $filters['sort']);
} else {
    $query->orderBy('achievement_date', 'desc');
}

    return $query->paginate($filters['per_page'] ?? 10);
}

}