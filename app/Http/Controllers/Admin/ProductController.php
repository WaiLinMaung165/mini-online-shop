<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ProductsExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Imports\ProductsImport;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'inventory'])
            ->latest()
            ->paginate(9);

        $currency = strtoupper((string) session('currency', 'USD'));
        $exchangeRate = (float) (function_exists('get_usd_to_mmk_rate')
            ? get_usd_to_mmk_rate()
            : config('shop.usd_to_mmk_rate', 3665));

        return view('admin.products.index', compact('products', 'currency', 'exchangeRate'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('products', 'public')
            : null;

        $product = Product::create([
            'category_id' => $data['category_id'],
            'name'        => $data['name'],
            'slug'        => Str::slug($data['name']),
            'gender'      => $data['gender'],
            'price'       => $data['price'],
            'image'       => $imagePath,
            'description' => $data['description'] ?? null,
        ]);

        Inventory::create([
            'product_id'     => $product->id,
            'stock_quantity' => $data['stock_quantity'],
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'inventory']);

        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $product->load('inventory');
        $categories = Category::orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $imagePath = $product->image;

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'category_id' => $data['category_id'],
            'name'        => $data['name'],
            'slug'        => Str::slug($data['name']),
            'gender'      => $data['gender'],
            'price'       => $data['price'],
            'image'       => $imagePath,
            'description' => $data['description'] ?? null,
        ]);

        Inventory::updateOrCreate(
            ['product_id' => $product->id],
            ['stock_quantity' => $data['stock_quantity']]
        );

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    public function export()
    {
        return Excel::download(new ProductsExport, 'products-' . date('Y-m-d') . '.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'mimes:xlsx,xls,csv'],
        ]);

        try {
            Excel::import(new ProductsImport, $request->file('file'));

            return redirect()
                ->back()
                ->with('success', 'Products imported successfully!');
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
