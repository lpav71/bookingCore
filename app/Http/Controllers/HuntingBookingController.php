<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateHuntingBookingRequest;
use App\Http\Resources\HuntingBookingResource;
use App\Services\BookingService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;

class HuntingBookingController extends Controller
{
    /**
     * @var BookingService Сервис для работы с бронированиями
     */
    private BookingService $bookingService;

    /**
     * Конструктор контроллера
     *
     * @param BookingService $bookingService Сервис бронирований
     */
    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    /**
     * Создание нового бронирования охотничьего тура
     *
     * Создает новое бронирование охотничьего тура с выбранным гидом.
     * Проверяет доступность гида на указанную дату и активность гида.
     *
     * @param CreateHuntingBookingRequest $request Валидированные данные запроса
     * @return JsonResponse JSON ответ с результатом операции
     *
     * @response 201 {
     *     "message": "Бронирование успешно создано.",
     *     "data": {
     *         "id": 1,
     *         "tour_name": "Охота на лося",
     *         "hunter_name": "Алексей Волков",
     *         "guide": {
     *             "id": 1,
     *             "name": "Иван Петров"
     *         },
     *         "date": "2024-12-25",
     *         "participants_count": 4
     *     }
     * }
     * @response 422 {
     *     "message": "Гид недоступен на выбранную дату."
     * }
     * @response 422 {
     *     "message": "Выбранный гид неактивен."
     * }
     * @response 404 {
     *     "message": "Гид не найден."
     * }
     */
    public function store(CreateHuntingBookingRequest $request): JsonResponse
    {
        $validated = $request->validated();

        try {
            // Сначала проверяем существование гида
            $guide = $this->bookingService->findGuide($validated['guide_id']);
            if (!$guide) {
                return response()->json([
                    'message' => 'Гид не найден.',
                ], 404);
            }

            // Создаем бронирование через сервис (все проверки внутри)
            $booking = $this->bookingService->createBooking($validated);

            return response()->json([
                'message' => 'Бронирование успешно создано.',
                'data' => new HuntingBookingResource($booking->load('guide')),
            ], 201);

        } catch (\Exception $e) {
            $statusCode = 422;
            $message = $e->getMessage();

            // Если это ошибка базы данных
            if (str_contains($e->getMessage(), 'SQLSTATE')) {
                $statusCode = 500;
                $message = 'Произошла ошибка при создании бронирования.';
            }

            return response()->json([
                'message' => $message,
            ], $statusCode);
        }
    }
}
