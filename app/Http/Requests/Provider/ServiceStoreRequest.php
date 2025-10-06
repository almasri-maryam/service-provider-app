<?php

namespace App\Http\Requests\Provider;

use App\Enums\RoleUserEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class ServiceStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // TODO: Implement authorization

        $user = Auth::user();
        return $user && $user->role == RoleUserEnum::Provider;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // TODO: Implement validation rules for provider creating services
        // Required fields: name, category_id
        // Optional fields: description, price
        // Validation: valid category_id
        return [
            "name" => "required|string|unique:services,name",
            "category_id" => "required|exists:categories,id",
            "description" => "string|nullable",
            "price" => "nullable",
            "status" => "required|in:active,inactive",


        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        // TODO: Add custom validation messages
        return [
        'name.required' => 'Service name is required.',
        'name.unique' => 'Service name already exists.',
        'category_id.required' => 'Please select a category for the service.',
        'category_id.exists' => 'The selected category does not exist.',     
       ];
    }
}
