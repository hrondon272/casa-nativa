<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\CustomerAddress;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customer::factory()->count(15)->create();

        $customers = Customer::all();
        foreach ($customers as $customer) {
            CustomerAddress::factory()->count(2)->create([
                'customer_id' => $customer->id
            ]);
        }
    }
}
