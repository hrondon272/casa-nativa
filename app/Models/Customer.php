<?php

namespace App\Models;

use Database\Factories\CustomerFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Events\CustomerDeleting;

#[Fillable(['name', 'phone_country_code', 'phone', 'email', 'notes'])]
class Customer extends Model
{
    /** @use HasFactory<CustomerFactory> */
    use HasFactory;

    protected $dispatchesEvents = ['deleting' => CustomerDeleting::class];

    public function addresses(): HasMany
    {
        return $this->hasMany(CustomerAddress::class);
    }
}