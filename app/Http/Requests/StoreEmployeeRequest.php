<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_code' => 'required|unique:employees,employee_code',
            'name' => 'required|max:255',
            'email' => 'required|email|unique:employees,email',
            'position' => 'required|max:255',
        ];
    }

}
