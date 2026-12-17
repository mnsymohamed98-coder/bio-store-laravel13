@extends('layouts.admin')
@section('title', 'المنتجات')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800">المنتجات</h1>
        <p class="mb-0 text-muted">إدارة المنتجات التي أضفتها إلى المتجر.</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-bio"><i class="fas fa-plus ml-1"></i> إضافة منتج</a>
</div>

<form action="{{ route('admin.products.index') }}" method="GET" class="form-inline mb-3">
    <label for="category_id" class="ml-2">الصنف:</label>
    <select id="category_id" name="category_id" class="form-control ml-2">
        <option value="">كل الأصناف</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected($selectedCategory == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-bio">عرض</button>
</form>
<div class="card shadow-sm">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-bio">قائمة المنتجات</h6></div>
    <div class="card-body">
        @if ($products->isEmpty())
            <p class="text-center text-muted my-4">لا توجد منتجات مضافة حتى الآن.</p>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center">
                    <thead class="thead-light">
                    <tr><th>#</th><th>الصورة</th><th>اسم المنتج</th><th>الصنف</th><th>الكمية</th><th>السعر</th><th>الأحداث</th></tr>
                    </thead>
                    <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>{{ $products->firstItem() + $loop->index }}</td>
                            <td>
                                @if ($product->image_path)
                                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="bio-table-image">
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="font-weight-bold">{{ $product->name }}</td>
                            <td>{{ $product->category?->name ?? '—' }}</td>
                            <td>{{ $product->quantity }}</td>
                            <td>{{ number_format((float) $product->price, 2) }}</td>
                            <td class="actions-cell">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-success"><i class="fas fa-edit"></i> تعديل</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف المنتج؟')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i> حذف</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
        <div class="d-flex justify-content-center mt-3">{{ $products->links() }}</div>
    </div>
</div>
@endsection
