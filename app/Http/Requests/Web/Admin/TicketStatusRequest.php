<?php

namespace App\Http\Requests\Web\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TicketStatusRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()?->hasRole('admin');
    }

    public function rules()
    {
        return [
            'status' => 'required|in:new,in_progress,processed',
        ];
    }
}
