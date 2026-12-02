@php
    $kaUser = Auth::user();
    $kaNav = [
        ['route' => 'customer.dashboard',      'icon' => 'fa-th-large',  'label' => 'My Dashboard',    'match' => ['customer.dashboard']],
        ['route' => 'customer.myOrders',        'icon' => 'fa-shopping-bag', 'label' => 'My Orders',   'match' => ['customer.myOrders', 'customer.order*', 'customer.invoice*']],
        ['route' => 'customer.myReviews',       'icon' => 'fa-star-o',    'label' => 'My Reviews',      'match' => ['customer.myReviews']],
        ['route' => 'customer.profileEdit',     'icon' => 'fa-user-o',    'label' => 'Edit Profile',    'match' => ['customer.profileEdit', 'customer.profileVerify*']],
        ['route' => 'customer.changePassword',  'icon' => 'fa-lock',      'label' => 'Change Password', 'match' => ['customer.changePassword']],
    ];
@endphp
<aside class="kacc-side">
    <div class="kacc-side-user">
        <img src="{{ asset($kaUser->image()) }}" alt="{{ $kaUser->name }}" class="kacc-side-avatar" />
        <div class="kacc-side-meta">
            <span class="kacc-side-hello">Hello,</span>
            <strong class="kacc-side-name">{{ $kaUser->name }}</strong>
        </div>
    </div>

    <nav class="kacc-nav">
        @if($kaUser->admin)
        <a href="{{ route('admin.dashboard') }}" class="kacc-nav-link kacc-nav-admin">
            <i class="fa fa-shield"></i><span>Admin Dashboard</span>
        </a>
        @endif

        @foreach($kaNav as $item)
        <a href="{{ route($item['route']) }}" class="kacc-nav-link {{ request()->routeIs(...$item['match']) ? 'active' : '' }}">
            <i class="fa {{ $item['icon'] }}"></i><span>{{ $item['label'] }}</span>
        </a>
        @endforeach

        <a href="{{ route('logout') }}" class="kacc-nav-link kacc-nav-logout"
           onclick="event.preventDefault(); document.getElementById('kacc-logout-form').submit();">
            <i class="fa fa-sign-out"></i><span>Log Out</span>
        </a>
        <form id="kacc-logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </nav>
</aside>
