@extends('backend')

@section('page_title', 'Dashboard')

@section('page_heading', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')

<!-- ═══ Stat Cards ═══ -->
<div class="row">
    <!-- Total Products -->
    <div class="col-lg-3 col-md-6 col-sm-6">
        <div class="card stat-card" id="stat-products">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="stat-label">Total Products</p>
                    <h2 class="stat-value" data-count="{{ $productCount }}">{{ $productCount }}</h2>
                    <span class="stat-change positive"><i class="fas fa-arrow-up"></i> Active items</span>
                </div>
                <div class="stat-card-icon" style="background: var(--primary-gradient);">
                    <i class="fas fa-shopping-bag"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Categories -->
    <div class="col-lg-3 col-md-6 col-sm-6">
        <div class="card stat-card" id="stat-categories">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="stat-label">Total Categories</p>
                    <h2 class="stat-value" data-count="{{ $categoryCount }}">{{ $categoryCount }}</h2>
                    <span class="stat-change positive"><i class="fas fa-layer-group"></i> Organized</span>
                </div>
                <div class="stat-card-icon" style="background: var(--success-gradient);">
                    <i class="fas fa-layer-group"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Revenue -->
    <div class="col-lg-3 col-md-6 col-sm-6">
        <div class="card stat-card" id="stat-revenue">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="stat-label">Total Revenue</p>
                    <h2 class="stat-value">${{ number_format($totalRevenue, 2) }}</h2>
                    <span class="stat-change positive"><i class="fas fa-chart-line"></i> Product value</span>
                </div>
                <div class="stat-card-icon" style="background: var(--info-gradient);">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-3 col-md-6 col-sm-6">
        <div class="card stat-card" id="stat-actions">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="stat-label">Quick Actions</p>
                    <div class="d-flex gap-2 mt-2" style="gap: 8px;">
                        <a href="{{ url('/product/create') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus"></i> Product
                        </a>
                        <a href="{{ url('/category/create') }}" class="btn btn-sm btn-success">
                            <i class="fas fa-plus"></i> Category
                        </a>
                    </div>
                </div>
                <div class="stat-card-icon" style="background: var(--warning-gradient);">
                    <i class="fas fa-bolt"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ═══ Charts Row ═══ -->
<div class="row">
    <!-- Revenue Chart -->
    <div class="col-lg-8 col-md-7">
        <div class="card" id="revenue-chart-card">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title"><i class="fas fa-chart-area mr-2 text-gradient"></i> Product Value Overview</h3>
            </div>
            <div class="card-body" style="height: 340px;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Category Distribution -->
    <div class="col-lg-4 col-md-5">
        <div class="card" id="category-chart-card">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title"><i class="fas fa-chart-pie mr-2 text-gradient"></i> Category Distribution</h3>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center" style="height: 340px;">
                @if(count($categoryLabels) > 0)
                    <canvas id="categoryChart"></canvas>
                @else
                    <div class="text-center text-muted">
                        <i class="fas fa-chart-pie fa-3x mb-3" style="opacity: 0.2;"></i>
                        <p>No categories yet</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- ═══ Recent Products ═══ -->
<div class="row">
    <div class="col-12">
        <div class="card" id="recent-products-card">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title"><i class="fas fa-clock mr-2 text-gradient"></i> Recent Products</h3>
                <a href="{{ url('/product') }}" class="btn btn-sm btn-primary ml-auto">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="card-body p-0">
                @if(count($recentProducts) > 0)
                <table class="table table-striped mb-0" id="recent-products-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Added</th>
                            <th style="width: 100px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentProducts as $product)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($product->image)
                                        <img src="{{ asset('img/'.$product->image) }}" class="img-thumbnail mr-3" style="width:40px; height:40px; object-fit:cover;" alt="{{ $product->name }}">
                                    @else
                                        <div class="mr-3 d-flex align-items-center justify-content-center" style="width:40px; height:40px; border-radius:8px; background: rgba(99,102,241,0.08);">
                                            <i class="fas fa-box" style="color: var(--primary); opacity: 0.5;"></i>
                                        </div>
                                    @endif
                                    <a href="{{ url('/product/'.$product->id) }}" class="font-weight-bold" style="color: var(--text-primary);">{{ $product->name }}</a>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-primary">{{ optional($product->category)->name ?? 'N/A' }}</span>
                            </td>
                            <td class="font-weight-bold" style="color: var(--success);">
                                ${{ number_format($product->price, 2) }}
                            </td>
                            <td class="text-muted" style="font-size: 0.8125rem;">
                                {{ $product->created_at->diffForHumans() }}
                            </td>
                            <td>
                                <a href="{{ url('/product/'.$product->id.'/edit') }}" class="btn btn-sm btn-info" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="text-center p-5">
                    <div style="width:64px;height:64px;border-radius:16px;background:rgba(99,102,241,0.08);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                        <i class="fas fa-box-open fa-2x" style="color: var(--primary); opacity: 0.4;"></i>
                    </div>
                    <h5 class="text-muted mb-2">No products yet</h5>
                    <p class="text-muted mb-3" style="font-size: 0.875rem;">Get started by adding your first product.</p>
                    <a href="{{ url('/product/create') }}" class="btn btn-primary">
                        <i class="fas fa-plus mr-1"></i> Add Product
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .stat-card {
        border: none;
        position: relative;
        overflow: hidden;
    }
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
    }
    #stat-products::before  { background: var(--primary-gradient); }
    #stat-categories::before { background: var(--success-gradient); }
    #stat-revenue::before   { background: var(--info-gradient); }
    #stat-actions::before   { background: var(--warning-gradient); }

    .stat-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }
    .stat-value {
        font-size: 1.75rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 4px;
        letter-spacing: -0.02em;
    }
    .stat-change {
        font-size: 0.75rem;
        font-weight: 600;
    }
    .stat-change.positive { color: var(--success); }
    .stat-change.negative { color: var(--danger); }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ─── Revenue / Product Value Chart ───
    const revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        const gradient = revenueCtx.getContext('2d').createLinearGradient(0, 0, 0, 280);
        gradient.addColorStop(0, 'rgba(99, 102, 241, 0.25)');
        gradient.addColorStop(1, 'rgba(99, 102, 241, 0.01)');

        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($categoryLabels) !!},
                datasets: [{
                    label: 'Product Count',
                    data: {!! json_encode($categoryCounts) !!},
                    borderColor: '#6366f1',
                    backgroundColor: gradient,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#6366f1',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        titleFont: { family: 'Inter', weight: '600' },
                        bodyFont: { family: 'Inter' },
                        cornerRadius: 8,
                        padding: 12,
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: 'Inter', size: 12 }, color: '#94a3b8' }
                    },
                    y: {
                        grid: { color: 'rgba(226, 232, 240, 0.5)', drawBorder: false },
                        ticks: {
                            font: { family: 'Inter', size: 12 },
                            color: '#94a3b8',
                            stepSize: 1
                        },
                        beginAtZero: true
                    }
                }
            }
        });
    }

    // ─── Category Distribution Doughnut ───
    const catCtx = document.getElementById('categoryChart');
    if (catCtx) {
        const palette = [
            '#6366f1', '#8b5cf6', '#a78bfa', '#c4b5fd',
            '#3b82f6', '#60a5fa', '#10b981', '#34d399',
            '#f59e0b', '#fbbf24', '#ef4444', '#f87171'
        ];
        new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($categoryLabels) !!},
                datasets: [{
                    data: {!! json_encode($categoryCounts) !!},
                    backgroundColor: palette.slice(0, {!! count($categoryLabels) !!}),
                    borderWidth: 0,
                    hoverOffset: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { family: 'Inter', size: 11, weight: '600' },
                            color: '#64748b',
                            padding: 16,
                            usePointStyle: true,
                            pointStyle: 'circle',
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        titleFont: { family: 'Inter', weight: '600' },
                        bodyFont: { family: 'Inter' },
                        cornerRadius: 8,
                        padding: 12,
                    }
                }
            }
        });
    }
});
</script>
@endpush