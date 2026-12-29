<?php

namespace App\Listeners;

use App\Events\CustomerDeleting;
use App\Models\DeletionAudit;
use Illuminate\Support\Facades\Auth;

class RecordCustomerDeletionAudit
{
    public function handle(CustomerDeleting $event): void
    {
        $customer = $event->customer;

        DeletionAudit::create([
            'original_id' => $customer->id,
            'type' => 'customer',
            'roles' => [],
            'name' => $customer->name,
            'email' => $customer->email,
            'phone' => "+{$customer->phone_country_code}{$customer->phone}",
            'deleted_by' => Auth::id(),
            'deleted_at' => now(),
        ]);
    }
}