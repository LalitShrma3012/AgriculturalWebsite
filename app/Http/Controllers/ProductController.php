<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{

    public function store(Request $request)
    {


        $validatedData = $request->validate([

            'product_name' => 'required|string|max:255',

            'price' => 'required|numeric|min:0',

            'description' => 'required|string',

            'product_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048'

        ]);

        // Step 2: Store uploaded image
        $imagePath = $request->file('product_image')
            ->store('products', 'public');

        // Step 3: Add image path to validated data
        $validatedData['product_image'] = $imagePath;

        // Step 4: Insert product into MySQL
        Product::create($validatedData);

        // Step 5: Redirect with success message
        return redirect()
            ->route('admin.products.table')
            ->with('success', 'Product added successfully!');
    }

    public function showProducts()
    {
        $products = Product::all();

        return view('admin.product', compact('products'));
    }

    public function showPublicProducts(Request $request)
    {
        $products = Product::all();

        if ($request->path() == '/') {
            return view('index', compact('products'));
        }


        return view('product', compact('products'));
    }


    public function editProduct(Product $product)
    {
        return view('admin.updateProduct', compact('product'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        // Step 1: Validate incoming data
        $validatedData = $request->validate([

            'product_name' => 'required|string|max:255',

            'price' => 'required|numeric|min:0',

            'description' => 'required|string',

            'product_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'

        ]);

        // Step 2: Check whether a new image was uploaded
        if ($request->hasFile('product_image')) {

            // Store the new image
            $imagePath = $request->file('product_image')
                ->store('products', 'public');

            // Delete the previous image
            if ($product->product_image) {
                \Illuminate\Support\Facades\Storage::disk('public')
                    ->delete($product->product_image);
            }

            // Update image path
            $validatedData['product_image'] = $imagePath;
        }

        // Step 3: Update product in MySQL
        $product->update($validatedData);

        // Step 4: Redirect with success message
        return redirect()
            ->route('admin.products.table')
            ->with('success', 'Product updated successfully!');
    }


    public function deleteProduct(Product $product)
    {

        // Delete associated image
        if ($product->product_image) {
            Storage::disk('public')->delete($product->product_image);
        }
        $product->delete();

        return redirect()
            ->route('admin.products.table')
            ->with('success', 'Product deleted successfully!');
    }

    public function catalog()
    {
        return view('product-catalog', ['products' => Product::latest()->get()]);
    }

    public function detail(Product $product)
    {
        return view('product-detail', compact('product'));
    }


}
