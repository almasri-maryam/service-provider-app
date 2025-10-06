<?php

namespace App\Http\Requests\Admin;

use App\Enums\RoleUserEnum;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
  
public function authorize(): bool
{
    $user = Auth::user(); 
    return $user && $user->role === RoleUserEnum::Admin;
}
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // TODO: Implement validation rules for creating categories
        // Required fields: name
        // Optional fields: parent_id
        // Validation: unique name, valid parent_id if provided
        return [
        'name' => 'required|unique:categories,name',
        'parent_id' => ['nullable',Rule::exists('categories','id')
    ->where("parent_id", null)],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Category name is required.',
            'name.unique' => 'Category name already exists.',
            'parent_id.exists' => 'Parent category does not exist.',
        ];
    }

}
