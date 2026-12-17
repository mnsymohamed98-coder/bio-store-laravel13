@extends('layouts.admin')
@section('title', 'الأصناف')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800">الأصناف</h1>
        <p class="mb-0 text-muted">إضافة الأصناف وتعديلها وحذفها.</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-bio"><i class="fas fa-plus ml-1"></i> إضافة صنف</a>
</div>

<div class="card shadow-sm">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-bio">قائمة الأصناف</h6></div>
    <div class="card-body">
        @if ($categories->isEmpty())
            <p class="text-center text-muted my-4">لا توجد أصناف مضافة.</p>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center">
                    <thead class="thead-light"><tr><th>#</th><th>اسم الصنف</th><th>عدد المنتجات</th><th>الأحداث</th></tr></thead>
                    <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>{{ $categories->firstItem() + $loop->index }}</td>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->products_count }}</td>
                            <td class="actions-cell">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-success"><i class="fas fa-edit"></i> تعديل</a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف الصنف؟')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit"><i class="fas fa-trash"></i> حذف</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
        <div class="d-flex justify-content-center mt-3">{{ $categories->links() }}</div>
    </div>
</div>
@endsection
