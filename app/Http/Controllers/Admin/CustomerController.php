<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use App\Services\CustomerService;
use App\Http\Requests\Admin\CustomerRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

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
            'canDelete' => $request->user()->can('delete', new Customer),
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Customer::class);

        return Inertia::render('admin/customers/Create');
    }

    public function store(CustomerRequest $request): RedirectResponse
    {
        $this->customerService->save(new Customer(), $request->validated());
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Cliente creado.']);
        return to_route('admin.customers.index');
    }

    public function edit(Customer $customer): Response
    {
        Gate::authorize('update', $customer);

        return Inertia::render('admin/customers/Edit', [
            'customer' => [
                ...$customer->only('id', 'name', 'phone_country_code', 'phone', 'email', 'notes'),
                'addresses' => $customer->addresses()
                    ->orderBy('id')
                    ->get(['id', 'address', 'city', 'reference', 'is_default']),
            ],
        ]);
    }

    public function update(CustomerRequest $request, Customer $customer): RedirectResponse
    {
        $this->customerService->save($customer, $request->validated());
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Cliente actualizado.']);
        return to_route('admin.customers.index');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        Gate::authorize('delete', $customer);

        DB::transaction(fn() => $customer->delete());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Cliente eliminado.']);

        return to_route('admin.customers.index');
    }
}