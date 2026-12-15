@extends('layouts.admin')
@section('title', 'إضافة صنف')

@section('content')
<div class="mb-4">
    <h1 class="h3 text-gray-800">إضافة صنف جديد</h1>
    <p class="text-muted mb-0">أدخل اسم الصنف ثم اضغط حفظ.</p>
</div>
<div class="card shadow-sm form-card">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-bio">بيانات الصنف</h6></div>
    <div class="card-body">
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">اسم الصنف</label>
                <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required maxlength="100" placeholder="مثال: ملابس">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-bio"><i class="fas fa-save ml-1"></i> حفظ</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-light border">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection
