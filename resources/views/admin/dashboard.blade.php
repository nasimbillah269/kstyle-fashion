@extends('admin.layouts.app')
@section('title')
<title>Dashboard - {{general()->title}} | {{general()->subtitle}}</title>
@endsection

@php
    $cur = general()->currency;
    $hour = (int) now()->format('G');
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $statusTone = [
        'pending' => 'amber', 'confirmed' => 'blue', 'shipped' => 'violet',
        'delivered' => 'green', 'cancelled' => 'red', 'returned' => 'red',
    ];
    $pipeline = [
        ['key' => 'pending',   'label' => 'Pending',   'icon' => 'fa-hourglass-half', 'tone' => 'amber'],
        ['key' => 'confirmed', 'label' => 'Confirmed', 'icon' => 'fa-circle-check',   'tone' => 'blue'],
        ['key' => 'shipped',   'label' => 'Shipped',   'icon' => 'fa-truck-fast',     'tone' => 'violet'],
        ['key' => 'delivered', 'label' => 'Delivered', 'icon' => 'fa-box-open',       'tone' => 'green'],
        ['key' => 'cancelled', 'label' => 'Cancelled', 'icon' => 'fa-ban',            'tone' => 'red'],
    ];
@endphp

@section('contents')
<div class="content-body kad-dash">

    {{-- Welcome --}}
    <section class="kad-welcome">
        <div>
            <span class="kad-welcome-date"><i class="fa-regular fa-calendar"></i> {{ now()->format('l, d F Y') }}</span>
            <h1>{{ $greeting }}, {{ Str::limit(Auth::user()->name, 20) }} 👋</h1>
            <p>Here's what's happening with your store today.</p>
        </div>
        <div class="kad-welcome-actions">
            <a href="{{ route('admin.productsCreate') }}" class="kad-btn kad-btn-light"><i class="fa fa-plus"></i> New Product</a>
            <a href="{{ route('admin.orders', 'pending') }}" class="kad-btn kad-btn-ghost"><i class="fa fa-bell"></i> Pending Orders
                @if($store['pending'])<span class="kad-btn-count">{{ $store['pending'] }}</span>@endif
            </a>
        </div>
    </section>

    {{-- KPIs --}}
    <div class="kad-kpis">
        <div class="kad-kpi kad-tone-green">
            <span class="kad-kpi-ico"><i class="fa fa-wallet"></i></span>
            <div class="kad-kpi-body">
                <span class="kad-kpi-label">Total Revenue</span>
                <strong class="kad-kpi-num">{{ $cur }} {{ number_format($store['revenue']) }}</strong>
                <span class="kad-kpi-foot"><b>{{ $cur }} {{ number_format($store['revenueMonth']) }}</b> this month</span>
            </div>
        </div>
        <a href="{{ route('admin.orders') }}" class="kad-kpi kad-tone-blue">
            <span class="kad-kpi-ico"><i class="fa fa-bag-shopping"></i></span>
            <div class="kad-kpi-body">
                <span class="kad-kpi-label">Total Orders</span>
                <strong class="kad-kpi-num">{{ number_format($store['orders']) }}</strong>
                <span class="kad-kpi-foot"><b>{{ $store['ordersToday'] }}</b> placed today</span>
            </div>
        </a>
        <a href="{{ route('admin.usersCustomer') }}" class="kad-kpi kad-tone-violet">
            <span class="kad-kpi-ico"><i class="fa fa-users"></i></span>
            <div class="kad-kpi-body">
                <span class="kad-kpi-label">Customers</span>
                <strong class="kad-kpi-num">{{ number_format($store['customers']) }}</strong>
                <span class="kad-kpi-foot"><b>+{{ $store['customersMonth'] }}</b> joined this month</span>
            </div>
        </a>
        <a href="{{ route('admin.products') }}" class="kad-kpi kad-tone-amber">
            <span class="kad-kpi-ico"><i class="fa fa-shirt"></i></span>
            <div class="kad-kpi-body">
                <span class="kad-kpi-label">Active Products</span>
                <strong class="kad-kpi-num">{{ number_format($store['products']) }}</strong>
                <span class="kad-kpi-foot"><b>+{{ $store['productsMonth'] }}</b> added this month</span>
            </div>
        </a>
    </div>

    <div class="row">
        {{-- Sales chart --}}
        <div class="col-xl-8 mb-2">
            <section class="kad-panel h-100">
                <header class="kad-panel-head">
                    <div>
                        <h2>Sales Overview</h2>
                        <span class="kad-panel-sub">Revenue over the last 7 days</span>
                    </div>
                    <span class="kad-chip"><i class="fa fa-chart-line"></i> {{ $cur }} {{ number_format(array_sum($salesChart['revenue'])) }} · {{ array_sum($salesChart['orders']) }} orders</span>
                </header>
                <div id="kadSalesChart" class="kad-chart"></div>
            </section>
        </div>

        {{-- Order pipeline --}}
        <div class="col-xl-4 mb-2">
            <section class="kad-panel h-100">
                <header class="kad-panel-head">
                    <div>
                        <h2>Order Status</h2>
                        <span class="kad-panel-sub">All-time order pipeline</span>
                    </div>
                </header>
                <div class="kad-pipeline">
                    @foreach($pipeline as $step)
                    @php $pct = $store['orders'] ? round($store[$step['key']] / $store['orders'] * 100) : 0; @endphp
                    <a href="{{ route('admin.orders', $step['key']) }}" class="kad-pipe kad-tone-{{ $step['tone'] }}">
                        <span class="kad-pipe-ico"><i class="fa {{ $step['icon'] }}"></i></span>
                        <span class="kad-pipe-main">
                            <span class="kad-pipe-row"><span>{{ $step['label'] }}</span><b>{{ $store[$step['key']] }}</b></span>
                            <span class="kad-bar"><span style="width: {{ $pct }}%"></span></span>
                        </span>
                    </a>
                    @endforeach
                </div>
                <a href="{{ route('admin.orders', 'unpaid') }}" class="kad-alert">
                    <i class="fa fa-triangle-exclamation"></i>
                    <span><b>{{ $store['unpaid'] }}</b> unpaid order{{ $store['unpaid'] == 1 ? '' : 's' }} need attention</span>
                    <i class="fa fa-angle-right ml-auto"></i>
                </a>
            </section>
        </div>
    </div>

    <div class="row">
        {{-- Recent orders --}}
        <div class="col-xl-8 mb-2">
            <section class="kad-panel h-100">
                <header class="kad-panel-head">
                    <div>
                        <h2>Recent Orders</h2>
                        <span class="kad-panel-sub">Latest orders from your store</span>
                    </div>
                    <a href="{{ route('admin.orders') }}" class="kad-link">View all <i class="fa fa-arrow-right"></i></a>
                </header>
                @if($recentOrders->count())
                <div class="table-responsive">
                    <table class="table kad-table mb-0">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th class="text-right">Amount</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                            <tr>
                                <td><a href="{{ route('admin.invoice', $order->id) }}" class="kad-strong">#{{ $order->invoice }}</a></td>
                                <td>
                                    <span class="kad-cust">
                                        <span class="kad-avatar">{{ strtoupper(mb_substr($order->name ?: 'G', 0, 1)) }}</span>
                                        <span>
                                            <span class="kad-strong d-block">{{ Str::limit($order->name ?: 'Guest', 22) }}</span>
                                            <small class="kad-muted">{{ $order->mobile }}</small>
                                        </span>
                                    </span>
                                </td>
                                <td class="kad-muted text-nowrap">{{ $order->created_at->format('d M, h:i A') }}</td>
                                <td class="text-right kad-strong">{{ $cur }} {{ number_format($order->grand_total) }}</td>
                                <td><span class="kad-pill kad-tone-{{ $order->payment_status == 'paid' ? 'green' : ($order->payment_status == 'partial' ? 'amber' : 'red') }}">{{ ucfirst($order->payment_status ?: 'unpaid') }}</span></td>
                                <td><span class="kad-pill kad-tone-{{ $statusTone[$order->order_status] ?? 'amber' }}">{{ ucfirst($order->order_status) }}</span></td>
                                <td class="text-right"><a href="{{ route('admin.ordersManage', $order->id) }}" class="kad-icon-btn" title="Manage"><i class="fa fa-pen-to-square"></i></a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="kad-empty"><i class="fa fa-bag-shopping"></i><p>No orders yet</p></div>
                @endif
            </section>
        </div>

        {{-- Quick actions + low stock --}}
        <div class="col-xl-4 mb-2">
            <section class="kad-panel mb-2">
                <header class="kad-panel-head">
                    <div><h2>Quick Actions</h2></div>
                </header>
                <div class="kad-quick">
                    <a href="{{ route('admin.productsCreate') }}"><i class="fa fa-plus"></i><span>Add Product</span></a>
                    <a href="{{ route('admin.orders') }}"><i class="fa fa-receipt"></i><span>Orders</span></a>
                    <a href="{{ route('admin.productsCategories') }}"><i class="fa fa-layer-group"></i><span>Categories</span></a>
                    <a href="{{ route('admin.reportsAll', 'summery') }}"><i class="fa fa-chart-pie"></i><span>Reports</span></a>
                    <a href="{{ route('admin.stockList') }}"><i class="fa fa-boxes-stacked"></i><span>Stock</span></a>
                    <a href="{{ route('index') }}" target="_blank"><i class="fa fa-store"></i><span>View Store</span></a>
                </div>
            </section>

            <section class="kad-panel">
                <header class="kad-panel-head">
                    <div>
                        <h2>Low Stock</h2>
                        <span class="kad-panel-sub">Products with 5 or fewer left</span>
                    </div>
                    <a href="{{ route('admin.stockList') }}" class="kad-link">Stock <i class="fa fa-arrow-right"></i></a>
                </header>
                @forelse($lowStock as $item)
                <a href="{{ route('admin.productsEdit', $item->id) }}" class="kad-stock">
                    <img src="{{ asset($item->image()) }}" alt="" />
                    <span class="kad-stock-name">{{ Str::limit($item->name, 28) }}</span>
                    <span class="kad-pill kad-tone-{{ (int) $item->quantity <= 0 ? 'red' : 'amber' }}">{{ (int) $item->quantity <= 0 ? 'Out' : (int) $item->quantity . ' left' }}</span>
                </a>
                @empty
                <div class="kad-empty kad-empty-sm"><i class="fa fa-circle-check"></i><p>All products are well stocked</p></div>
                @endforelse
            </section>
        </div>
    </div>

    {{-- Latest products --}}
    <section class="kad-panel mb-2">
        <header class="kad-panel-head">
            <div>
                <h2>Latest Products</h2>
                <span class="kad-panel-sub">Recently added to your catalogue</span>
            </div>
            <a href="{{ route('admin.products') }}" class="kad-link">All products <i class="fa fa-arrow-right"></i></a>
        </header>
        <div class="table-responsive">
            <table class="table kad-table mb-0">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th class="text-right">Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products->take(8) as $product)
                    <tr>
                        <td>
                            <span class="kad-prod">
                                <img src="{{ asset($product->image()) }}" alt="" />
                                <span>
                                    <a href="{{ route('productView', $product->slug ?: 'no-slug') }}" target="_blank" class="kad-strong d-block">{{ Str::limit($product->name, 40) }}</a>
                                    <small class="kad-muted">Added {{ $product->created_at->format('d M Y') }}</small>
                                </span>
                            </span>
                        </td>
                        <td class="kad-muted">{{ $product->productCategories->pluck('name')->implode(', ') ?: '—' }}</td>
                        <td class="text-right kad-strong">{{ $cur }} {{ priceFormat($product->final_price) }}</td>
                        <td class="kad-muted">{{ $product->quantity ?? '—' }}</td>
                        <td>
                            @if($product->status == 'active')
                            <span class="kad-pill kad-tone-green">Active</span>
                            @elseif($product->status == 'inactive')
                            <span class="kad-pill kad-tone-red">Inactive</span>
                            @else
                            <span class="kad-pill kad-tone-gray">Draft</span>
                            @endif
                        </td>
                        <td class="text-right text-nowrap">
                            <a href="{{ route('admin.productsView', $product->id) }}" class="kad-icon-btn" title="View"><i class="fa fa-eye"></i></a>
                            <a href="{{ route('admin.productsEdit', $product->id) }}" class="kad-icon-btn" title="Edit"><i class="fa fa-pen"></i></a>
                            @if(myRole())
                            @isset(json_decode(myRole()->permission, true)['products']['delete'])
                            <a href="{{ route('admin.productsDelete', $product->id) }}" class="kad-icon-btn kad-icon-danger" title="Delete" onclick="return confirm('Are You Want To Delete?')"><i class="fa fa-trash"></i></a>
                            @endisset
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection

@push('js')
<script>
    (function () {
        var el = document.getElementById('kadSalesChart');
        if (!el || typeof ApexCharts === 'undefined') return;
        var data = @json($salesChart);
        var cur = @json($cur);
        new ApexCharts(el, {
            chart: { type: 'area', height: 290, toolbar: { show: false }, fontFamily: 'Inter, sans-serif', zoom: { enabled: false } },
            series: [{ name: 'Revenue', data: data.revenue }],
            xaxis: { categories: data.labels, axisBorder: { show: false }, axisTicks: { show: false }, labels: { style: { colors: '#6B7488' } } },
            yaxis: { min: 0, max: Math.max.apply(null, data.revenue) > 0 ? undefined : 1000, tickAmount: 4, labels: { style: { colors: '#6B7488' }, formatter: function (v) { return cur + ' ' + Math.round(v).toLocaleString(); } } },
            colors: ['#1E7BE8'],
            stroke: { curve: 'smooth', width: 3 },
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: .35, opacityTo: .02, stops: [0, 95] } },
            dataLabels: { enabled: false },
            markers: { size: 4, strokeWidth: 2, strokeColors: '#fff', hover: { size: 6 } },
            grid: { borderColor: '#EEF1F6', strokeDashArray: 4, padding: { left: 6, right: 6 } },
            tooltip: {
                y: { formatter: function (v, o) { return cur + ' ' + v.toLocaleString() + ' · ' + data.orders[o.dataPointIndex] + ' orders'; } }
            }
        }).render();
    })();
</script>
@endpush
