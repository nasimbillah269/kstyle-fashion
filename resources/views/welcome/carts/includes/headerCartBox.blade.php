@php
    $kmcItems = isset($carts) ? $carts->filter(function($c){ return $c->product; }) : collect();
    $kmcQty = $kmcItems->sum('quantity');
@endphp
<a href="{{route('carts')}}" class="kmc-trigger">
    <div class="headCart">
        <div class="headCartInfo">
            <span>কার্ট দেখুন</span>
            <i class="fa ml-1 fa-shopping-cart" style="color: white;"></i>
            <span class="cartCounts">@isset($carts){{ $carts->count() ?: "" }}@endisset</span>
        </div>
    </div>
</a>

<div class="kmc-drop" role="dialog" aria-label="Shopping cart">
    <div class="kmc-panel">
        @if($kmcItems->count() > 0)

        <div class="kmc-head">
            <span class="kmc-title">My Cart</span>
            <span class="kmc-count">{{ $kmcQty }} {{ $kmcQty > 1 ? 'items' : 'item' }}</span>
        </div>

        <ul class="kmc-list">
            @foreach($kmcItems as $cart)
            @php $kmcLink = route('productView',$cart->product->slug?:Str::slug($cart->product->name)); @endphp
            <li class="kmc-item">
                <a href="{{ $kmcLink }}" class="kmc-thumb"><img src="{{asset($cart->product->image())}}" alt="{{ $cart->product->name }}"></a>
                <div class="kmc-info">
                    <a href="{{ $kmcLink }}" class="kmc-name">{{ Str::limit($cart->product->name,38) }}</a>
                    <span class="kmc-meta">{{ $cart->quantity }} × {{ priceFullFormat($cart->product->offerPrice()) }}</span>
                </div>
                <div class="kmc-right">
                    <span class="kmc-line">{{ priceFullFormat($cart->quantity * $cart->product->offerPrice()) }}</span>
                    <button type="button" class="kmc-remove cartUpdate" data-url="{{ route('changeToCart', [$cart, 'delete']) }}" title="Remove" aria-label="Remove {{ $cart->product->name }}">
                        <i class="fa fa-trash-o"></i>
                    </button>
                </div>
            </li>
            @endforeach
        </ul>

        <div class="kmc-foot">
            <div class="kmc-subtotal">
                <span>Subtotal</span>
                <strong>@isset($cartTotalPrice){{priceFullFormat($cartTotalPrice)}}@endisset</strong>
            </div>
            <p class="kmc-note">ডেলিভারি চার্জ চেকআউটে যোগ হবে</p>
            <div class="kmc-actions">
                <a class="kmc-btn kmc-btn-ghost" href="{{route('carts')}}">View Cart</a>
                <a class="kmc-btn kmc-btn-primary" href="{{route('checkout')}}">Checkout <i class="fa fa-long-arrow-right"></i></a>
            </div>
        </div>

        @else
        <div class="kmc-empty">
            <span class="kmc-empty-ico"><i class="fa fa-shopping-bag"></i></span>
            <b>Your cart is empty</b>
            <span>Add some products to get started.</span>
        </div>
        @endif
    </div>
</div>
