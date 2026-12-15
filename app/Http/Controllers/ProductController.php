<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'quantity' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ], [
            'name.required' => 'يرجى إدخال اسم المنتج.',
            'quantity.required' => 'يرجى إدخال الكمية.',
            'quantity.integer' => 'الكمية يجب أن تكون رقمًا صحيحًا.',
            'quantity.min' => 'الكمية لا يمكن أن تكون سالبة.',
            'price.required' => 'يرجى إدخال السعر.',
            'price.numeric' => 'السعر يجب أن يكون رقمًا فقط.',
            'price.min' => 'السعر لا يمكن أن يكون سالبًا.',
            'image.image' => 'الملف المرفوع يجب أن يكون صورة.',
            'image.mimes' => 'امتداد الصورة يجب أن يكون JPG أو JPEG أو PNG أو WEBP.',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 2 ميغابايت.',
            'category_id.required' => 'يرجى اختيار الصنف.',
            'category_id.exists' => 'الصنف المحدد غير موجود.',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('products', 'public');
        }
        unset($validated['image']);

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'تمت إضافة المنتج بنجاح.');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'quantity' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ], [
            'name.required' => 'يرجى إدخال اسم المنتج.',
            'quantity.required' => 'يرجى إدخال الكمية.',
            'quantity.integer' => 'الكمية يجب أن تكون رقمًا صحيحًا.',
            'quantity.min' => 'الكمية لا يمكن أن تكون سالبة.',
            'price.required' => 'يرجى إدخال السعر.',
            'price.numeric' => 'السعر يجب أن يكون رقمًا فقط.',
            'price.min' => 'السعر لا يمكن أن يكون سالبًا.',
            'image.image' => 'الملف المرفوع يجب أن يكون صورة.',
            'image.mimes' => 'امتداد الصورة يجب أن يكون JPG أو JPEG أو PNG أو WEBP.',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 2 ميغابايت.',
            'category_id.required' => 'يرجى اختيار الصنف.',
            'category_id.exists' => 'الصنف المحدد غير موجود.',
        ]);

        unset($validated['image']);

        if ($request->hasFile('image')) {
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }

            $validated['image_path'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'تم تعديل المنتج بنجاح.');
    }

    public function destroy(Product $product)
    {
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'تم حذف المنتج بنجاح.');
    }
}
