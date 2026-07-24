<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;
class BlogPostRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        
        return [
            'title' => "bail|required|string|max:255|unique:post,tile,{$this->input('id')}",
        //'author' => 'required|string|max:255',
        'body' => 'required|string|max:1000'
            //
        ];
    }
    public function messages(): array
    {
        return [
            'title.required' => 'The title field is required.',
          //  'author.required' => 'The author field is required.',
            'body.required' => 'The body field is required.',
        ];
    }
}
