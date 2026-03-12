<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Propaganistas\LaravelPhone\Rules\Phone;

class StoreTicketRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => ['required', new Phone('RU')],
            'email' => 'nullable|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'files' => 'nullable|array',
            'files.*' => 'file|mimes:jpg,png,pdf|max:2048',
        ];
    }
}
