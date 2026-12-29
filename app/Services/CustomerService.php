<?php

namespace App\Services;

use App\Models\Customer;
use Illuminate\Support\Facades\DB;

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

    public function save(Customer $customer, array $data): Customer
    {
        return DB::transaction(function () use ($customer, $data) {
            $addresses = array_values($data['addresses'] ?? []);
            unset($data['addresses']);

            $customer->fill($data)->save();

            // Quita las direcciones que ya no vienen en el formulario
            $customer->addresses()
                ->whereNotIn('id', array_filter(array_column($addresses, 'id')))
                ->delete();

            // La marcada como principal o, si no hay ninguna, la primera
            $default = 0;
            foreach ($addresses as $i => $address) {
                if (!empty($address['is_default'])) {
                    $default = $i;
                }
            }

            foreach ($addresses as $i => $address) {
                $id = $address['id'] ?? null;
                unset($address['id']);
                $address['is_default'] = $i === $default;

                $id
                    ? $customer->addresses()->findOrFail($id)->update($address)
                    : $customer->addresses()->create($address);
            }

            return $customer;
        });
    }
}