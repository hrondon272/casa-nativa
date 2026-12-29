<?php

namespace App\Http\Services;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class CustomerService
{
    public function getList(string $search): array
    {
        // Solo se busca por teléfono si el texto parece un número
        $digits = preg_match('/^[\d\s()-]+$/', $search) ? preg_replace('/\D/', '', $search) : '';

        return Customer::query()
            ->when($search !== '', fn($query) => $query->where(function ($q) use ($search, $digits) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->when($digits !== '', fn($q) => $q->orWhere('phone', 'like', "%{$digits}%"));
            }))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString()
            ->through(fn(Customer $customer) => [
                'id' => $customer->id,
                'name' => $customer->name,
                'phone' => "+{$customer->phone_country_code} {$customer->phone}",
                'email' => $customer->email,
            ])
            ->toArray();
    }
}