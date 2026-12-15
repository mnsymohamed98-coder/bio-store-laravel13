@extends('layouts.admin')
@section('title', 'تعديل صنف')

@section('content')
<div class="mb-4">
    <h1 class="h3 text-gray-800">تعديل الصنف</h1>
    <p class="text-muted mb-0">عدّل اسم الصنف ثم احفظ التغييرات.</p>
</div>
<div class="card shadow-sm form-card">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-bio">بيانات الصنف</h6></div>
    <div class="card-body">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label for="name">اسم الصنف</label>
                <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $category->name) }}" required maxlength="100">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-bio"><i class="fas fa-save ml-1"></i> حفظ التعديل</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-light border">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection
