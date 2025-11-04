<?php

namespace App\Http\Controllers;

use App\Http\Resources\GuideResource;
use App\Services\GuideService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\ValidationException;

class GuideController extends Controller
{
    /**
     * @var GuideService Сервис для работы с гидами
     */
    private GuideService $guideService;

    /**
     * Конструктор контроллера
     *
     * @param GuideService $guideService Сервис гидов
     */
    public function __construct(GuideService $guideService)
    {
        $this->guideService = $guideService;
    }

    /**
     * Получить список активных гидов для охоты
     *
     * Возвращает список всех активных гидов. Возможна фильтрация по минимальному опыту работы.
     * Этот эндпоинт используется для выбора доступных гидов при создании новых бронирований охоты.
     *
     * @param Request $request Входящий HTTP запрос
     * @return AnonymousResourceCollection Коллекция ресурсов GuideResource
     *
     * @throws ValidationException Если валидация не пройдена
     *
     * @example GET /api/guides
     * @example GET /api/guides?min_experience=3
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        // Валидация query-параметров
        // min_experience - опциональный фильтр минимального опыта гида (0-50 лет)
        $validated = $request->validate([
            'min_experience' => 'nullable|integer|min:0|max:50',
        ]);

        // Получаем минимальный опыт из валидированных данных
        $minExperience = $validated['min_experience'] ?? null;

        // Получаем гидов через сервис
        $guides = $this->guideService->getActiveGuides($minExperience);

        // Возвращаем отформатированный ответ используя GuideResource
        return GuideResource::collection($guides);
    }
}
