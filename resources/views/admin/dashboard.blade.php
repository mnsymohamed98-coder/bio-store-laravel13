@extends('layouts.admin')

@section('title', 'لوحة التحكم')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800">لوحة التحكم</h1>
        <p class="mb-0 text-muted">مرحبًا {{ Auth::user()->name }}، هذا ملخص منتجاتك في متجر بيو.</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-bio shadow-sm">
        <i class="fas fa-plus fa-sm ml-1"></i> إضافة منتج
    </a>
</div>

<div class="row">
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card stat-card stat-green shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-bio text-uppercase mb-1">عدد منتجاتي</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $productsCount }}</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-box fa-2x text-bio-light"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card stat-card stat-olive shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-olive text-uppercase mb-1">عدد الأصناف</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $categoriesCount }}</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-tags fa-2x text-olive-light"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card stat-card stat-sand shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-sand text-uppercase mb-1">إجمالي الكمية بالمخزون</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalQuantity) }}</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-warehouse fa-2x text-sand-light"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-7 col-lg-7 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-bio">توزيع المنتجات حسب الأصناف</h6>
            </div>
            <div class="card-body">
                @if ($categoriesCount > 0)
                    <div class="bio-chart-wrap"><canvas id="categoryProductsChart"></canvas></div>
                @else
                    <div class="text-center text-muted py-5">أضف أصنافًا ومنتجات لعرض الرسم البياني.</div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-xl-5 col-lg-5 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-bio">ملخص المتجر</h6>
            </div>
            <div class="card-body d-flex flex-column justify-content-center">
                <div class="d-flex justify-content-between border-bottom py-3"><span>إجمالي منتجاتي</span><strong>{{ number_format($productsCount) }}</strong></div>
                <div class="d-flex justify-content-between border-bottom py-3"><span>عدد الأصناف</span><strong>{{ number_format($categoriesCount) }}</strong></div>
                <div class="d-flex justify-content-between py-3"><span>إجمالي الكمية</span><strong>{{ number_format($totalQuantity) }}</strong></div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header py-3 d-flex align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-bio">أحدث المنتجات المضافة</h6>
        <a href="{{ route('admin.products.index') }}" class="small">عرض كل المنتجات</a>
    </div>
    <div class="card-body">
        @if ($latestProducts->isEmpty())
            <div class="text-center text-muted py-4">لا توجد منتجات حتى الآن.</div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center mb-0">
                    <thead class="thead-light">
                    <tr>
                        <th>#</th><th>اسم المنتج</th><th>الصنف</th><th>الكمية</th><th>السعر</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($latestProducts as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category?->name ?? '—' }}</td>
                            <td>{{ $product->quantity }}</td>
                            <td>{{ number_format((float) $product->price, 2) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('sb-admin-2/vendor/chart.js/Chart.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var canvas = document.getElementById('categoryProductsChart');
    if (!canvas || typeof Chart === 'undefined') return;

    var labels = @json($categoryChartLabels);
    var values = @json($categoryChartValues);
    var palette = ['#3f704d', '#788b54', '#b38a4c', '#557b8a', '#8c6b55', '#9aa77a'];

    new Chart(canvas, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: values,
                backgroundColor: labels.map(function (_, index) { return palette[index % palette.length]; }),
                borderColor: '#ffffff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: { position: 'bottom', labels: { usePointStyle: true, padding: 18 } },
            tooltips: { callbacks: { label: function (item, data) {
                var label = data.labels[item.index] || '';
                var value = data.datasets[0].data[item.index] || 0;
                return label + ': ' + value + ' منتج';
            } } }
        }
    });
});
</script>
@endpush
