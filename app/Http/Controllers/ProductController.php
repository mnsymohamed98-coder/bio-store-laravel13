<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $selectedCategory = $request->query('category_id');
        if (!is_string($selectedCategory) || !ctype_digit($selectedCategory) || !$categories->contains('id', (int) $selectedCategory)) {
            $selectedCategory = null;
        }

        $query = Product::with('category')->where('user_id', Auth::id())->latest();
        if ($selectedCategory) {
            $query->where('category_id', $selectedCategory);
        }
        $products = $query->paginate(5)->withQueryString();

        return view('admin.products.index', compact('products', 'categories', 'selectedCategory'));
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
            'quantity' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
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
            $path = $request->file('image')->store('products', 'public');
            if (!$path) {
                return back()->withInput()->withErrors(['image' => 'تعذر حفظ الصورة. تحقق من صلاحيات مجلد التخزين.']);
            }
            $validated['image_path'] = $path;
        }
        unset($validated['image']);

        $validated['user_id'] = Auth::id();
        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'تمت إضافة المنتج بنجاح.');
    }

    public function edit(Product $product)
    {
        abort_unless((int) $product->user_id === (int) Auth::id(), 403);

        $categories = Category::orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        abort_unless((int) $product->user_id === (int) Auth::id(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'quantity' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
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

        $oldImage = $product->image_path;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            if (!$path) {
                return back()->withInput()->withErrors(['image' => 'تعذر حفظ الصورة. تحقق من صلاحيات مجلد التخزين.']);
            }
            $validated['image_path'] = $path;
        }

        $product->update($validated);
        if (isset($validated['image_path']) && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'تم تعديل المنتج بنجاح.');
    }

    public function destroy(Product $product)
    {
        abort_unless((int) $product->user_id === (int) Auth::id(), 403);

        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'تم حذف المنتج بنجاح.');
    }
}
