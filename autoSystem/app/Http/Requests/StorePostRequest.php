<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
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
          'post_name' => 'required|string|min:5|max:30',
            'summary' => 'required|string|min:5|max:100',
            'body' => 'required|string|min:5|max:1000',
            'url' => 'required|url:http',
            'author_name' => 'required|string|min:2|max:50',
        ];
    }
}
