<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'employee_code' => 'required|unique:employees,employee_code,' . $id,
            'name' => 'required|max:255',
            'email' => 'required|email|unique:employees,email,' . $id,
            'position' => 'required|max:255',
        ];
    }
}
