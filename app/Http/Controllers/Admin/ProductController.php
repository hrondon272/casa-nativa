<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusinessSetting;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use App\Services\ProductService;

class ProductController extends Controller
{
    public function __construct(private ProductService $productService)
    {
    }

    public function index(Request $request): Response
    {
        $search = $request->string('search')->trim()->toString();
        $category = $request->integer('category') ?: null;

        return Inertia::render('admin/products/Index', [
            'products' => $this->productService->getList($search, $category),
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'currency' => BusinessSetting::current()->currency,
            'filters' => ['search' => $search, 'category' => $category],
        ]);
    }
}