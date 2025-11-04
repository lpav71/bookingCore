<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateHuntingBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tour_name' => 'required|string|max:255',
            'hunter_name' => 'required|string|max:255',
            'guide_id' => 'required|exists:guides,id',
            'date' => 'required|date|after:today',
            'participants_count' => 'required|integer|min:1|max:10',
        ];
    }

    public function messages(): array
    {
        return [
            'tour_name.required' => 'Название тура обязательно для заполнения.',
            'tour_name.string' => 'Название тура должно быть строкой.',
            'tour_name.max' => 'Название тура не должно превышать 255 символов.',

            'hunter_name.required' => 'Имя охотника обязательно для заполнения.',
            'hunter_name.string' => 'Имя охотника должно быть строкой.',
            'hunter_name.max' => 'Имя охотника не должно превышать 255 символов.',

            'guide_id.required' => 'Выбор гида обязателен.',
            'guide_id.exists' => 'Выбранный гид не существует.',

            'date.required' => 'Дата бронирования обязательна.',
            'date.date' => 'Дата должна быть в правильном формате.',
            'date.after' => 'Дата бронирования должна быть в будущем.',

            'participants_count.required' => 'Количество участников обязательно.',
            'participants_count.integer' => 'Количество участников должно быть целым числом.',
            'participants_count.min' => 'Минимальное количество участников: 1.',
            'participants_count.max' => 'Максимальное количество участников: 10.',
        ];
    }
}
