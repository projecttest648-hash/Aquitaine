<?php

namespace App\Http\Requests;

use App\Models\Sale;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VoidSaleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        $sale = $this->route('sale');

        return $user !== null
            && $sale instanceof Sale
            && ($user->isAdmin() || ($user->isCashier() && (int) $sale->user_id === (int) $user->id));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'reason' => [Rule::requiredIf(fn () => $this->user()->isCashier()), 'nullable', 'string', 'min:5', 'max:500'],
            'decision' => [Rule::requiredIf(fn () => $this->user()->isAdmin()), Rule::in(['approve', 'reject'])],
            'return_to' => ['nullable', Rule::in(['pos', 'sales'])],
        ];
    }
}
