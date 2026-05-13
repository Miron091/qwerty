<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Получаем ID студента из маршрута для исключения из проверки уникальности
        // Если маршрут /api/students/{student}, то $this->student вернет объект модели или ID
        $studentId = $this->route('student')->id ?? $this->route('student');

        return [
            'name'      => 'sometimes|string|min:2|max:255',
            'group'     => 'sometimes|string|max:20',
            'email'     => [
                'sometimes',
                'email',
                // Магия: проверяем уникальность, игнорируя текущего студента
                Rule::unique('students')->ignore($studentId),
            ],
            'age'       => 'sometimes|integer|min:15|max:60',
            'specialty' => 'sometimes|string|max:100',
            'gpa'       => 'sometimes|numeric|between:2.0,5.0',
        ];
    }
}
