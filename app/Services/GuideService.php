<?php

namespace App\Services;

use App\Models\Guide;
use Illuminate\Database\Eloquent\Collection;

class GuideService
{
    /**
     * Получить список активных гидов с опциональной фильтрацией по опыту
     *
     * @param int|null $minExperience Минимальный опыт работы в годах
     * @return Collection Коллекция активных гидов
     */
    public function getActiveGuides(?int $minExperience = null): Collection
    {
        // Получаем список только активных гидов
        $query = Guide::active();

        if ($minExperience !== null) {
            $query->where('experience_years', '>=', $minExperience);
        }

        return $query->get();
    }

    /**
     * Получить активного гида по ID
     *
     * @param int $guideId ID гида
     * @return Guide|null Объект гида или null если не найден или неактивен
     */
    public function getActiveGuideById(int $guideId): ?Guide
    {
        return Guide::active()->find($guideId);
    }
}
