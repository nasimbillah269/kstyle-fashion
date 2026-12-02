@isset($carts)
@php
    $kcartItems = $carts->filter(function($c){ return $c->product; });
    $kcartQty = $kcartItems->sum('quantity');
@endphp
@if($kcartItems->count() > 0)

<div class="kcart-head">
    <h1 class="kcart-title">Shopping Cart</h1>
    <span class="kcart-count">{{ $kcartQty }} {{ $kcartQty > 1 ? 'items' : 'item' }}</span>
</div>

<div class="row kcart-row">
    <!-- Items -->
    <div class="col-lg-8">
        <div class="kcart-card">
            <div class="kcart-list-head">
                <span>Product</span>
                <span class="text-center">Price</span>
                <span class="text-center">Quantity</span>
                <span class="text-right">Subtotal</span>
                <span></span>
            </div>

            @foreach($kcartItems as $cart)
            @php $kcartLink = route('productView',$cart->product->slug?:Str::slug($cart->product->name)); @endphp
            <div class="kcart-item">
                <div class="kcart-product">
                    <a href="{{ $kcartLink }}" class="kcart-thumb">
                        <img src="{{ asset($cart->product->image()) }}" alt="{{ $cart->product->name }}">
                    </a>
                    <div class="kcart-info">
                        <a href="{{ $kcartLink }}" class="kcart-name">{{ Str::limit($cart->product->name,60) }}</a>
                        @if($cart->product->weight_unit && $cart->product->weight_amount)
                        <span class="kcart-meta">{{ $cart->product->weight_amount }} {{ $cart->product->weight_unit }}</span>
                        @endif
                        <span class="kcart-unit-mobile">{{ priceFullFormat($cart->product->offerPrice()) }}</span>
                    </div>
                </div>

                <div class="kcart-price">{{ priceFullFormat($cart->product->offerPrice()) }}</div>

                <div class="kcart-qty-cell">
                    <form class="kcart-qty" onsubmit="return false;">
                        <input type="button" value="−" class="cartUpdate" data-url="{{ route('changeToCart', [$cart, 'decrement']) }}" aria-label="Decrease quantity" />
                        <input type="number" name="quantity" min="1" value="{{ $cart->quantity }}" class="cartQtyChange" data-url="{{ route('changeToCart', [$cart, 'quantity']) }}" aria-label="Quantity" />
                        <input type="button" value="+" class="cartUpdate" data-url="{{ route('changeToCart', [$cart, 'increment']) }}" aria-label="Increase quantity" />
                    </form>
                </div>

                <div class="kcart-subtotal">{{ priceFullFormat($cart->quantity * $cart->product->offerPrice()) }}</div>

                <a href="javascript:void(0)" class="kcart-remove cartUpdate" data-url="{{ route('changeToCart', [$cart, 'delete']) }}" title="Remove item" aria-label="Remove item">
                    <i class="fa fa-trash-o"></i>
                </a>
            </div>
            @endforeach
        </div>

        <a href="{{ url('/') }}" class="kcart-continue">
            <i class="fa fa-long-arrow-left"></i>
            @if(session()->get('locale')=='bn') আরো শপিং করুন @else Continue Shopping @endif
        </a>
    </div>

    <!-- Summary -->
    <div class="col-lg-4">
        <div class="kcart-card kcart-summary">
            <h3 class="kcart-summary-title">Order Summary</h3>

            <div class="kcart-line">
                <span>Subtotal ({{ $kcartQty }} {{ $kcartQty > 1 ? 'items' : 'item' }})</span>
                <span>{{ priceFullFormat($cartTotalPrice) }}</span>
            </div>
            <div class="kcart-line">
                <span>Delivery charge</span>
                <span class="kcart-muted">Calculated at checkout</span>
            </div>

            <div class="kcart-total">
                <span>Total</span>
                <span>{{ priceFullFormat($cartTotalPrice) }}</span>
            </div>

            <a class="kcart-checkout" href="{{ route('checkout') }}">
                Proceed to Checkout <i class="fa fa-long-arrow-right"></i>
            </a>

            <ul class="kcart-trust">
                <li><i class="fa fa-lock"></i> Secure checkout</li>
                <li><i class="fa fa-truck"></i> Fast delivery all over Bangladesh</li>
                <li><i class="fa fa-money"></i> Cash on delivery available</li>
            </ul>
        </div>
    </div>
</div>

@else
<div class="kcart-empty">
    <div class="kcart-empty-icon"><i class="fa fa-shopping-bag"></i></div>
    <h2>Your cart is empty</h2>
    <p>Looks like you haven't added anything to your cart yet.</p>
    <a href="{{ url('/') }}" class="kcart-checkout kcart-empty-btn">
        @if(session()->get('locale')=='bn') আরো শপিং করুন @else Continue Shopping @endif
    </a>
</div>
@endif
@endisset
