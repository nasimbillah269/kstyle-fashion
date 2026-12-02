@extends(App\Models\General::first()->theme.'.layouts.app')
@section('title')
<title>Dashboard | {{App\Models\General::first()->title}} | {{App\Models\General::first()->subtitle}}</title>
@endsection
@section('SEO')
<meta name="description" content="{!!App\Models\General::latest()->first()->meta_dsc!!}">
<meta name="keywords" content="{{App\Models\General::latest()->first()->meta_key}}">
<meta property="og:title" content="{{App\Models\General::latest()->first()->name}}">
<meta property="og:description" content="{!!App\Models\General::latest()->first()->meta_dsc!!}">
<meta property="og:image" content="{!!App\Models\General::latest()->first()->meta_dsc!!}">
<meta property="og:url" content="{{route('index')}}">
@endsection

@php
    $me = Auth::user();
    $statusCounts = $me->orders()->reorder()
        ->selectRaw('order_status, COUNT(*) as total')
        ->groupBy('order_status')
        ->pluck('total', 'order_status');
    $allCount = $statusCounts->sum();
    $recentOrders = $me->orders()->with('items')->take(5)->get();

    $stats = [
        ['label' => 'All Orders', 'count' => $allCount,                              'icon' => 'fa-shopping-bag', 'tone' => 'navy',   'link' => route('customer.myOrders')],
        ['label' => 'Pending',    'count' => $statusCounts['pending'] ?? 0,          'icon' => 'fa-hourglass-half',     'tone' => 'amber',  'link' => route('customer.myOrders', ['type' => 'pending'])],
        ['label' => 'Confirmed',  'count' => $statusCounts['confirmed'] ?? 0,        'icon' => 'fa-check-circle', 'tone' => 'blue',   'link' => route('customer.myOrders', ['type' => 'confirmed'])],
        ['label' => 'Shipped',    'count' => $statusCounts['shipped'] ?? 0,          'icon' => 'fa-truck',        'tone' => 'violet', 'link' => route('customer.myOrders', ['type' => 'shipped'])],
        ['label' => 'Completed',  'count' => $statusCounts['delivered'] ?? 0,        'icon' => 'fa-gift',         'tone' => 'green',  'link' => route('customer.myOrders', ['type' => 'delivered'])],
    ];

    $statusTone = [
        'pending' => 'amber', 'confirmed' => 'blue', 'shipped' => 'violet',
        'delivered' => 'green', 'cancelled' => 'red', 'returned' => 'red',
    ];

    $hour = (int) now()->format('G');
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

    $hasAddress = $me->address_line1 || $me->city_name || $me->postal_code || $me->districtN;
@endphp

@section('contents')
<div class="kacc-page">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 mb-4">
                @include(App\Models\General::first()->theme.'.customer.includes.sidebar')
            </div>

            <div class="col-lg-9">
                @include(App\Models\General::first()->theme.'.alerts')

                {{-- Welcome --}}
                <section class="kacc-hero">
                    <div class="kacc-hero-main">
                        <img src="{{ asset($me->image()) }}" alt="{{ $me->name }}" class="kacc-hero-avatar" />
                        <div>
                            <span class="kacc-hero-greet">{{ $greeting }} 👋</span>
                            <h1 class="kacc-hero-name">{{ $me->name }}</h1>
                            <div class="kacc-hero-meta">
                                @if($me->email)<span><i class="fa fa-envelope-o"></i> {{ $me->email }}</span>@endif
                                @if($me->mobile)<span><i class="fa fa-phone"></i> {{ $me->mobile }}</span>@endif
                                @if($me->created_at)<span><i class="fa fa-calendar-o"></i> Member since {{ $me->created_at->format('M Y') }}</span>@endif
                            </div>
                        </div>
                    </div>
                    <div class="kacc-hero-actions">
                        <a href="{{ route('customer.profileEdit') }}" class="kacc-btn kacc-btn-light"><i class="fa fa-pencil"></i> Edit Profile</a>
                        <a href="{{ route('customer.changePassword') }}" class="kacc-btn kacc-btn-ghost"><i class="fa fa-lock"></i> Change Password</a>
                    </div>
                </section>

                {{-- Order stats --}}
                <section class="kacc-stats">
                    @foreach($stats as $stat)
                    <a href="{{ $stat['link'] }}" class="kacc-stat kacc-tone-{{ $stat['tone'] }}">
                        <span class="kacc-stat-ico"><i class="fa {{ $stat['icon'] }}"></i></span>
                        <span class="kacc-stat-num">{{ $stat['count'] }}</span>
                        <span class="kacc-stat-label">{{ $stat['label'] }}</span>
                    </a>
                    @endforeach
                </section>

                <div class="row">
                    {{-- Recent orders --}}
                    <div class="col-xl-8 mb-4">
                        <section class="kacc-card h-100">
                            <header class="kacc-card-head">
                                <h2><i class="fa fa-list-alt"></i> Recent Orders</h2>
                                @if($allCount)
                                <a href="{{ route('customer.myOrders') }}" class="kacc-link">View all <i class="fa fa-angle-right"></i></a>
                                @endif
                            </header>

                            @if($recentOrders->count())
                            <div class="kacc-orders">
                                @foreach($recentOrders as $order)
                                <a href="{{ route('customer.orderDetails', $order->id) }}" class="kacc-order">
                                    <span class="kacc-order-ico"><i class="fa fa-cube"></i></span>
                                    <span class="kacc-order-main">
                                        <strong>#{{ $order->invoice }}</strong>
                                        <small>{{ $order->created_at->format('d M Y, h:i A') }} · {{ $order->items->count() }} item{{ $order->items->count() == 1 ? '' : 's' }}</small>
                                    </span>
                                    <span class="kacc-order-side">
                                        <strong>{{ priceFullFormat($order->grand_total) }}</strong>
                                        <span class="kacc-pill kacc-tone-{{ $statusTone[$order->order_status] ?? 'amber' }}">{{ ucfirst($order->order_status) }}</span>
                                    </span>
                                </a>
                                @endforeach
                            </div>
                            @else
                            <div class="kacc-empty">
                                <span class="kacc-empty-ico"><i class="fa fa-shopping-bag"></i></span>
                                <h3>No orders yet</h3>
                                <p>Your orders will show up here once you place one.</p>
                                <a href="{{ route('shopProducts') }}" class="kacc-btn kacc-btn-primary"><i class="fa fa-shopping-cart"></i> Start Shopping</a>
                            </div>
                            @endif
                        </section>
                    </div>

                    {{-- Address --}}
                    <div class="col-xl-4 mb-4">
                        <section class="kacc-card h-100">
                            <header class="kacc-card-head">
                                <h2><i class="fa fa-map-marker"></i> Shipping Address</h2>
                                <a href="{{ route('customer.profileEdit') }}" class="kacc-link" title="Edit address"><i class="fa fa-pencil"></i></a>
                            </header>

                            @if($hasAddress)
                            <dl class="kacc-addr">
                                @if($me->address_line1)
                                <div><dt>Address</dt><dd>{{ $me->address_line1 }}</dd></div>
                                @endif
                                @if($me->city_name)
                                <div><dt>City</dt><dd>{{ $me->city_name }}</dd></div>
                                @endif
                                @if($me->districtN)
                                <div><dt>District</dt><dd>{{ $me->districtN->name }}</dd></div>
                                @endif
                                @if($me->postal_code)
                                <div><dt>Postal Code</dt><dd>{{ $me->postal_code }}</dd></div>
                                @endif
                                <div><dt>Country</dt><dd>Bangladesh</dd></div>
                            </dl>
                            @else
                            <div class="kacc-empty kacc-empty-sm">
                                <span class="kacc-empty-ico"><i class="fa fa-map-marker"></i></span>
                                <p>No shipping address saved yet.</p>
                                <a href="{{ route('customer.profileEdit') }}" class="kacc-btn kacc-btn-primary"><i class="fa fa-plus"></i> Add Address</a>
                            </div>
                            @endif
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
