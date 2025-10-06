<?php

namespace App\Http\Requests\Admin;

use App\Enums\RoleUserEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;


class CategoryUpdateRequest extends FormRequest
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
        $categoryId = $this->route('id');

    return [
    "name" => [
        "nullable",
        Rule::unique("categories", "name")->ignore($categoryId),
    ],
    "parent_id" => [
        "nullable",
        Rule::exists("categories", "id"),
        Rule::notIn([$categoryId]),
    
        ],
    ];
}
}
