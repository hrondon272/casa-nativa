<?php

namespace App\Http\Requests\Admin;

use App\Models\Customer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        $customer = $this->route('customer');

        return $customer
            ? $this->user()->can('update', $customer)
            : $this->user()->can('create', Customer::class);
    }

    protected function prepareForValidation(): void
    {
        // Quita espacios, guiones, paréntesis y "+"
        $clean = fn($value) => is_string($value) ? preg_replace('/[\s\-()+]/', '', $value) : $value;

        $this->merge([
            'phone_country_code' => $clean($this->input('phone_country_code')) ?: '57',
            'phone' => $clean($this->input('phone')),
        ]);
    }

    public function rules(): array
    {
        $customer = $this->route('customer');

        return [
            'name' => ['required', 'string', 'max:255'],
            'phone_country_code' => ['required', 'digits_between:1,4'],
            'phone' => [
                'required',
                'digits_between:7,15',
                Rule::unique('customers')
                    ->where('phone_country_code', $this->input('phone_country_code'))
                    ->ignore($customer),
            ],
            'email' => ['nullable', 'email', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'addresses' => ['present', 'array'],
            'addresses.*.id' => [
                'nullable',
                'integer',
                'distinct',
                Rule::exists('customer_addresses', 'id')->where('customer_id', $customer?->id),
            ],
            'addresses.*.address' => ['required', 'string', 'max:255'],
            'addresses.*.city' => ['required', 'string', 'max:255'],
            'addresses.*.reference' => ['nullable', 'string', 'max:255'],
            'addresses.*.is_default' => ['boolean'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $defaults = collect($this->input('addresses'))->filter(
                    fn($address) => filter_var($address['is_default'] ?? false, FILTER_VALIDATE_BOOLEAN)
                );

                if ($defaults->count() > 1) {
                    $validator->errors()->add('addresses', 'Solo puede haber una dirección principal.');
                }
            },
        ];
    }
}