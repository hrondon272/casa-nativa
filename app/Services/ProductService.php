<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductService
{
    public function getList(string $search, ?int $category = null): array
    {
        return Product::query()
            ->with('categories:id,name')
            ->when($search !== '', fn($query) => $query->where(fn($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%")))
            ->when($category, fn($query) => $query->whereHas(
                'categories',
                fn($q) => $q->whereKey($category)
            ))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString()
            ->through(fn(Product $product) => [
                'id' => $product->id,
                'sku' => $product->sku,
                'name' => $product->name,
                'price' => $product->price,
                'is_active' => $product->is_active,
                'categories' => $product->categories->pluck('name'),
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