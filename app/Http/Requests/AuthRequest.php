<?php

namespace App\Http\Requests;

use App\Enums\SexualCategory;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class AuthRequest extends FormRequest
{

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string,mixed>
     */
    public function rules(): array
    {
        $routeName = $this->route()->getName();
        return match($routeName){
            'auth.store' => $this->getAuthRules(),
            'auth.register' => $this->getUserInfoRules(),
            default => [],
        };
    }

    private function getAuthRules(): array {
        return [
            'email' => ['email','required'],
            'password' => ['required','string'],
        ];
    }

    private function getUserInfoRules(): array {
        return [
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', 'max:100', Password::min(8)->mixedCase()->numbers()],
            'first_name' => ['string', 'required'],
            'last_name' => ['string', 'required'],
            'address' => ['string', 'required'],
            'gender' => ['string', 'required', new Enum(SexualCategory::class)],
        ];
    }

    public function message(): array{
        return [
            'email.exists' => 'The :attribute is not registered'
        ];
    }

}
