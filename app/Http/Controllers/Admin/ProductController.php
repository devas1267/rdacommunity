<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        return view('admin.products.index', [
            'products' => Product::latest()->get()
        ]);
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'required|string',
            'price'         => 'required|numeric|min:1',
            'cv_percentage' => 'required|numeric|min:1|max:100',
            'cover_image'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'pdf_file'      => 'nullable|mimes:pdf|max:10000',
        ]);

        $imagePath = null;
        $filePath  = null;

        if ($request->hasFile('cover_image')) {
            $imagePath = $request->file('cover_image')->store('products/images', 'public');
        }

        if ($request->hasFile('pdf_file')) {
            $filePath = $request->file('pdf_file')->store('products/files', 'public');
        }

        $commissionableValue = ($request->price * $request->cv_percentage) / 100;

        Product::create([
            'name'                  => $request->name,
            'description'           => $request->description,
            'price'                 => $request->price,
            'cv_percentage'         => $request->cv_percentage,
            'commissionable_value'  => $commissionableValue,
            'cover_image'           => $imagePath,
            'pdf_file'              => $filePath,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully!');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'required|string',
            'price'         => 'required|numeric|min:1',
            'cv_percentage' => 'required|numeric|min:1|max:100',
            'cover_image'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'pdf_file'      => 'nullable|mimes:pdf|max:10000',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($product->cover_image && Storage::disk('public')->exists($product->cover_image)) {
                Storage::disk('public')->delete($product->cover_image);
            }
            $product->cover_image = $request->file('cover_image')->store('products/images', 'public');
        }

        if ($request->hasFile('pdf_file')) {
            if ($product->pdf_file && Storage::disk('public')->exists($product->pdf_file)) {
                Storage::disk('public')->delete($product->pdf_file);
            }
            $product->pdf_file = $request->file('pdf_file')->store('products/files', 'public');
        }

        $commissionableValue = ($request->price * $request->cv_percentage) / 100;

        $product->update([
            'name'                  => $request->name,
            'description'           => $request->description,
            'price'                 => $request->price,
            'cv_percentage'         => $request->cv_percentage,
            'commissionable_value'  => $commissionableValue,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        if ($product->cover_image && Storage::disk('public')->exists($product->cover_image)) {
            Storage::disk('public')->delete($product->cover_image);
        }

        if ($product->pdf_file && Storage::disk('public')->exists($product->pdf_file)) {
            Storage::disk('public')->delete($product->pdf_file);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully!');
    }
}
