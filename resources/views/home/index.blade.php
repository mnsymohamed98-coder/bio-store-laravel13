@extends('layouts.front')
@section('title', 'الرئيسية')

@section('content')
<div id="bioStoreCarousel" class="carousel slide bio-carousel mb-5" data-ride="carousel">
    <ol class="carousel-indicators">
        <li data-target="#bioStoreCarousel" data-slide-to="0" class="active"></li>
        <li data-target="#bioStoreCarousel" data-slide-to="1"></li>
        <li data-target="#bioStoreCarousel" data-slide-to="2"></li>
    </ol>
    <div class="carousel-inner">
        <div class="carousel-item active bio-slide bio-slide-green">
            <div class="bio-slide-content"><span>متجر بيو</span><h2>منتجات مختارة بعناية</h2><p>تعرّف على المنتجات المتوفرة في متجرنا.</p><a href="#products" class="btn btn-light">تصفح المنتجات</a></div>
        </div>
        <div class="carousel-item bio-slide bio-slide-olive">
            <div class="bio-slide-content"><span>تسوق بسهولة</span><h2>اكتشف الأصناف المتنوعة</h2><p>استعرض المنتجات حسب الصنف الذي تبحث عنه.</p><a href="#products" class="btn btn-light">عرض الأصناف</a></div>
        </div>
        <div class="carousel-item bio-slide bio-slide-sand">
            <div class="bio-slide-content"><span>Bio Store</span><h2>كل المنتجات في مكان واحد</h2><p>تفاصيل المنتجات وأسعارها وكمياتها في صفحة واحدة.</p><a href="#products" class="btn btn-light">ابدأ التصفح</a></div>
        </div>
    </div>
    <a class="carousel-control-prev" href="#bioStoreCarousel" role="button" data-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="sr-only">السابق</span></a>
    <a class="carousel-control-next" href="#bioStoreCarousel" role="button" data-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span><span class="sr-only">التالي</span></a>
</div>

<section id="products">
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-4">
        <div>
            <h2 class="h3 font-weight-bold text-gray-800 mb-1">منتجات المتجر</h2>
            <p class="text-muted mb-0">المنتجات المضافة من لوحة إدارة المتجر.</p>
        </div>
        <form action="{{ route('home') }}#products" method="GET" class="form-inline bio-filter mt-3 mt-md-0">
            <label for="category_id" class="ml-2">اختر الصنف:</label>
            <select id="category_id" name="category_id" class="form-control ml-2">
                <option value="">كل الأصناف</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) $selectedCategory === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-bio mt-2 mt-sm-0">عرض</button>
        </form>
    </div>

    @if ($products->isEmpty())
        <div class="bio-empty text-center py-5">
            <i class="fas fa-box-open fa-3x mb-3"></i>
            <h3 class="h5">لا توجد منتجات للعرض</h3>
            <p class="text-muted mb-0">أضف منتجات من لوحة الإدارة أو غيّر الصنف المحدد.</p>
        </div>
    @else
        <div class="row">
            @foreach ($products as $product)
                <div class="col-lg-4 col-md-6 mb-4">
                    <article class="card bio-product-card h-100 shadow-sm">
                        @if ($product->image_path)
                            <img src="{{ asset('storage/' . $product->image_path) }}" class="bio-product-image" alt="{{ $product->name }}">
                        @else
                            <div class="bio-product-mark"><i class="fas fa-leaf"></i></div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <span class="bio-category">{{ $product->category?->name ?? 'بدون صنف' }}</span>
                            <h3 class="h5 font-weight-bold mt-2">{{ $product->name }}</h3>
                            <p class="text-muted flex-grow-1">{{ $product->description ?: 'لا يوجد وصف لهذا المنتج.' }}</p>
                            <div class="d-flex align-items-center justify-content-between mt-3 pt-3 border-top">
                                <span class="bio-price">{{ number_format((float) $product->price, 2) }}</span>
                                <small class="text-muted">المتوفر: {{ $product->quantity }}</small>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    @endif
    <div class="d-flex justify-content-center mt-4">{{ $products->links() }}</div>
</section>
@endsection
