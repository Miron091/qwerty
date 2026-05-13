<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'post_name' => 'sometimes|string|min:5|max:30',
            'summary' => 'sometimes|string|min:5|max:100',
            'body' => 'sometimes|string|min:5|max:1000',
            'url' => 'sometimes|url:http',
            'author_name' => 'sometimes|string|min:2|max:50',
        ];
    }
}
