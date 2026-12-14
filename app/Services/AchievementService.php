<?php

namespace App\Services;

use App\Repositories\AchievementRepository;

class AchievementService
{
    protected AchievementRepository $achievementRepository;

    public function __construct(AchievementRepository $achievementRepository)
    {
        $this->achievementRepository = $achievementRepository;
    }

    public function getAllAchievements()
    {
        return $this->achievementRepository->getAll();
    }

    public function getAchievementById(int $id)
    {
        return $this->achievementRepository->findById($id);
    }

    public function createAchievement(array $data)
    {
        return $this->achievementRepository->create($data);
    }

    public function verifyAchievement($achievement, array $data)
    {
        return $this->achievementRepository->update($achievement, $data);
    } 

    public function createAchievementFile($achievement, array $fileData)
   {
    return $this->achievementRepository->createFile($achievement, $fileData);
   }

    public function getStudentAchievements(int $studentId)
{
    return $this->achievementRepository->getByStudentId($studentId);
}

public function getAchievementDetail(int $id)
{
    return $this->achievementRepository->findDetailedById($id);
}

public function getFilteredAchievements(array $filters, ?int $studentId = null)
{
    return $this->achievementRepository->getFiltered($filters, $studentId);
}
}