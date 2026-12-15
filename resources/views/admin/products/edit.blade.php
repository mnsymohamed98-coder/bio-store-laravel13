@extends('layouts.admin')
@section('title', 'تعديل منتج')

@section('content')
<div class="mb-4">
    <h1 class="h3 text-gray-800">تعديل المنتج</h1>
    <p class="text-muted mb-0">حدّث بيانات المنتج ثم احفظ التغييرات.</p>
</div>
<div class="card shadow-sm form-card">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-bio">بيانات المنتج</h6></div>
    <div class="card-body">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

<div class="form-group">
    <label for="name">اسم المنتج</label>
    <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name ?? '') }}" required maxlength="150" placeholder="أدخل اسم المنتج">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="form-row">
    <div class="form-group col-md-6">
        <label for="quantity">الكمية</label>
        <input id="quantity" name="quantity" type="number" min="0" step="1" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', $product->quantity ?? 0) }}" required>
        @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="form-group col-md-6">
        <label for="price">السعر</label>
        <input id="price" name="price" type="number" min="0" step="0.01" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price ?? '') }}" required>
        <small class="form-text text-muted">أدخل الرقم فقط دون كتابة رمز العملة.</small>
        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="form-group">
    <label for="description">وصف المنتج</label>
    <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror" maxlength="2000" placeholder="اكتب وصفًا مختصرًا للمنتج">{{ old('description', $product->description ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="form-group">
    <label for="image">صورة المنتج</label>
    <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-control-file @error('image') is-invalid @enderror">
    <small class="form-text text-muted">الصيغ المدعومة: JPG وPNG وWEBP، بحد أقصى 2 ميغابايت.</small>
    @error('image') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
    @if (isset($product) && $product->image_path)
        <div class="mt-3">
            <p class="mb-2">الصورة الحالية:</p>
            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="bio-current-image">
        </div>
    @endif
</div>
<div class="form-group">
    <label for="category_id">اختر الصنف</label>
    <select id="category_id" name="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
        <option value="">-- اختر الصنف --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" {{ (string) old('category_id', $product->category_id ?? '') === (string) $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    @if ($categories->isEmpty())
        <small class="form-text text-danger">أضف صنفًا أولًا قبل إضافة المنتج.</small>
    @endif
</div>
<div class="mt-4">
    <button type="submit" class="btn btn-bio" {{ $categories->isEmpty() ? 'disabled' : '' }}><i class="fas fa-save ml-1"></i> حفظ</button>
    <a href="{{ route('admin.products.index') }}" class="btn btn-light border">إلغاء</a>
</div>

        </form>
    </div>
</div>
@endsection
