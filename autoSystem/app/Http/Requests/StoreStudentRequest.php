<?php

namespace App\Http\Requests;

use GuzzleHttp\Exception\ServerException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;

class StoreStudentRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'      => 'required|string|min:2|max:50',
            'group'     => 'required|string|max:20', //
            'email'     => 'required|email:rfc,dns,spoof|unique:students,email',
            //режим filter: example@yandex.ru
            //      наличие знака @
            //      наличие локальной части (то что идёт до знака @)
            //      наличие домена первого уровня
            //      минимум две позиции на домен верхнего уровня
            //режим spoof - защита от омографических ошибок (смешивание алфавитов)
            'age'       => 'required|integer|min:15|max:60',
            'specialty' => 'required|string|max:100',
            'gpa'       => 'required|numeric|between:2.0,5.0',
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Студент с такой почтой уже числится в реестре.',
            'gpa.between'  => 'GPA должен быть в пределах от 2.0 до 5.0.',

        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $response = response()->json([
            'status' => 'error',
            'message' => 'Данные не прошли валидацию',
            'errors' => $validator->errors()
        ], 400);

//        return $response;
        throw new ServerException($response);
    }
}
