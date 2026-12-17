<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->paginate(5);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
        ], [
            'name.required' => 'يرجى إدخال اسم الصنف.',
            'name.unique' => 'هذا الصنف موجود مسبقًا.',
            'name.max' => 'اسم الصنف يجب ألا يتجاوز 100 حرف.',
        ]);

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'تمت إضافة الصنف بنجاح.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
        ], [
            'name.required' => 'يرجى إدخال اسم الصنف.',
            'name.unique' => 'يوجد صنف آخر بالاسم نفسه.',
            'name.max' => 'اسم الصنف يجب ألا يتجاوز 100 حرف.',
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'تم تعديل الصنف بنجاح.');
    }

    public function destroy(Category $category)
    {
        if (Product::where('category_id', $category->id)->exists()) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'لا يمكن حذف هذا الصنف لأنه يحتوي على منتجات. انقل المنتجات إلى صنف آخر أولًا.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'تم حذف الصنف بنجاح.');
    }
}
