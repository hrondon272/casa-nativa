<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use App\Http\Services\CustomerService;

class CustomerController extends Controller
{
    public function __construct(
        private CustomerService $customerService
    ) {
    }

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Customer::class);
        $search = $request->string('search')->trim()->toString();

        return Inertia::render('admin/customers/Index', [
            'customers' => $this->customerService->getList($search),
            'filters' => ['search' => $search],
        ]);
    }
}