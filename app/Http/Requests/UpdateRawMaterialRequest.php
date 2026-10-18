<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRawMaterialRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        return $user
            && $user->tenant_id
            && ! $user->isSuperAdmin()
            && $user->can('edit raw materials');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'quantity_available' => 'sometimes|required|numeric|min:0',
            'unit' => 'sometimes|required|string|max:50',
            'min_quantity' => 'sometimes|required|numeric|min:0',
        ];
    }
}
