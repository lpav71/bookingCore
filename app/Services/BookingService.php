<?php

namespace App\Services;

use App\Models\Guide;
use App\Models\HuntingBooking;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;

class BookingService
{
    private GuideService $guideService;

    public function __construct(GuideService $guideService)
    {
        $this->guideService = $guideService;
    }

    /**
     * Проверяет доступность гида на указанную дату
     *
     * @param int $guideId ID гида
     * @param string $date Дата в формате Y-m-d
     * @return bool true если гид доступен, false если занят
     */
    public function isGuideAvailable(int $guideId, string $date): bool
    {
        $exists = HuntingBooking::where('guide_id', $guideId)
                                ->whereDate('date', $date) // ИСПОЛЬЗУЕМ whereDate!
                                ->exists();

        Log::info("Guide availability check", [
            'guide_id' => $guideId,
            'date' => $date,
            'exists' => $exists,
            'available' => !$exists
        ]);

        return !$exists;
    }

    /**
     * Проверяет существование и активность гида
     *
     * @param int $guideId ID гида
     * @return bool true если гид существует и активен
     */
    public function isGuideActive(int $guideId): bool
    {
        $guide = Guide::find($guideId);
        return $guide && $guide->is_active;
    }

    /**
     * Получает гида по ID (для проверки существования)
     *
     * @param int $guideId ID гида
     * @return Guide|null Объект гида или null если не найден
     */
    public function findGuide(int $guideId): ?Guide
    {
        return Guide::find($guideId);
    }

    /**
     * Создает новое бронирование с проверками
     *
     * @param array $bookingData Данные для создания бронирования
     * @return HuntingBooking Созданное бронирование
     * @throws \Exception Если гид недоступен
     */
    public function createBooking(array $bookingData): HuntingBooking
    {
        // Проверяем доступность гида
        if (!$this->isGuideAvailable($bookingData['guide_id'], $bookingData['date'])) {
            throw new \Exception('Гид недоступен на выбранную дату.');
        }

        // Проверяем активность гида
        if (!$this->isGuideActive($bookingData['guide_id'])) {
            throw new \Exception('Выбранный гид неактивен.');
        }

        try {
            return HuntingBooking::create($bookingData);
        } catch (\Illuminate\Database\QueryException $e) {
            // Если сработал уникальный индекс
            if (str_contains($e->getMessage(), 'Duplicate entry')) {
                throw new \Exception('Гид недоступен на выбранную дату.');
            }
            throw $e;
        }
    }
}
