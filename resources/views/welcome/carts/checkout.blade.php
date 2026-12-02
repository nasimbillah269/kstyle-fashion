@extends(general()->theme.'.layouts.app') @section('title')
<title>{{general()->title}} | {{general()->subtitle}}</title>
@endsection @section('SEO')
<meta name="description" content="{!!general()->meta_description!!}" />
<meta name="keywords" content="{{general()->meta_keyword}}" />
<meta property="og:title" content="{{general()->meta_title}}" />
<meta property="og:description" content="{!!general()->meta_description!!}" />
<meta property="og:image" content="{!!general()->meta_description!!}" />
<meta property="og:url" content="{{route('index')}}" />
@endsection
@push('css')
<style>
    .kco-page { padding: 32px 0 56px; background: var(--ks-surface, #F5F7FB); }
    .kco-steps { display: flex; align-items: center; gap: 10px; margin-bottom: 22px; font-size: 14px; color: var(--ks-muted, #6B7488); flex-wrap: wrap; }
    .kco-steps a { color: var(--ks-muted, #6B7488); }
    .kco-steps a:hover { color: var(--ks-blue, #1E7BE8); text-decoration: none; }
    .kco-steps .active { color: var(--ks-navy, #0B1C3D); font-weight: 600; }
    .kco-steps i { font-size: 11px; opacity: .6; }

    .kco-card { background: #fff; border: 1px solid var(--ks-line, #E6EAF2); border-radius: var(--ks-radius, 14px); box-shadow: var(--ks-shadow-sm); padding: 28px; }
    .kco-card-head { display: flex; align-items: center; gap: 12px; margin-bottom: 6px; }
    .kco-ico { width: 40px; height: 40px; flex: 0 0 40px; display: flex; align-items: center; justify-content: center; border-radius: 10px; background: var(--ks-blue-soft, #E8F1FD); color: var(--ks-blue, #1E7BE8); font-size: 17px; }
    .kco-card-title { margin: 0; font-size: 19px; font-weight: 700; color: var(--ks-navy, #0B1C3D); }
    .kco-sub { margin: 0 0 22px 52px; font-size: 14px; color: var(--ks-muted, #6B7488); }

    .kco-field { margin-bottom: 18px; }
    .kco-label { display: block; margin-bottom: 7px; font-size: 14px; font-weight: 600; color: var(--ks-ink, #1B2433); }
    .kco-label .opt { font-weight: 400; color: var(--ks-muted, #6B7488); }
    .kco-page .req { color: var(--ks-danger, #E5484D); }
    .kco-input-wrap { position: relative; }
    .kco-input-wrap > i { position: absolute; left: 15px; top: 16px; color: var(--ks-muted, #6B7488); font-size: 15px; pointer-events: none; }
    .kco-page .kco-input { display: block; width: 100%; height: 48px; padding: 0 14px 0 42px; border: 1px solid var(--ks-line, #E6EAF2); border-radius: var(--ks-radius-sm, 10px); background: #fff; font-size: 15px; color: var(--ks-ink, #1B2433); transition: border-color .2s, box-shadow .2s; }
    .kco-page textarea.kco-input { height: 96px; padding-top: 12px; resize: vertical; }
    .kco-page .kco-input:focus { border-color: var(--ks-blue, #1E7BE8); box-shadow: 0 0 0 3px rgba(30,123,232,.15); outline: none; }
    .kco-err { margin: 6px 0 0; font-size: 13px; color: var(--ks-danger, #E5484D); }

    .kco-areas { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .kco-area { position: relative; margin: 0; cursor: pointer; }
    .kco-area input { position: absolute; opacity: 0; pointer-events: none; }
    .kco-area-box { display: flex; align-items: center; gap: 12px; height: 100%; padding: 14px 16px; border: 1.5px solid var(--ks-line, #E6EAF2); border-radius: var(--ks-radius-sm, 10px); transition: all .2s; }
    .kco-area-box .dot { width: 18px; height: 18px; flex: 0 0 18px; border-radius: 50%; border: 2px solid #C5CCDA; transition: all .2s; }
    .kco-area-box .t { display: block; font-weight: 600; font-size: 15px; color: var(--ks-ink, #1B2433); }
    .kco-area-box .p { display: block; font-size: 13px; color: var(--ks-muted, #6B7488); }
    .kco-area:hover .kco-area-box { border-color: #B8C7E0; }
    .kco-area input:checked + .kco-area-box { border-color: var(--ks-blue, #1E7BE8); background: var(--ks-blue-soft, #E8F1FD); }
    .kco-area input:checked + .kco-area-box .dot { border-color: var(--ks-blue, #1E7BE8); background: var(--ks-blue, #1E7BE8); box-shadow: inset 0 0 0 3px #fff; }
    .kco-area input:focus-visible + .kco-area-box { box-shadow: 0 0 0 3px rgba(30,123,232,.25); }

    .kco-summary { position: sticky; top: 124px; }
    .kco-items { list-style: none; margin: 18px 0 0; padding: 8px 8px 0 0; max-height: 300px; overflow-y: auto; }
    .kco-item { display: flex; align-items: center; gap: 14px; padding: 12px 0; border-bottom: 1px solid var(--ks-line, #E6EAF2); }
    .kco-thumb { position: relative; flex: 0 0 60px; width: 60px; height: 60px; border-radius: 10px; border: 1px solid var(--ks-line, #E6EAF2); background: var(--ks-surface, #F5F7FB); }
    .kco-thumb img { width: 100%; height: 100%; object-fit: cover; border-radius: 9px; }
    .kco-thumb .qty { position: absolute; top: -8px; right: -8px; min-width: 22px; height: 22px; padding: 0 6px; border-radius: 11px; background: var(--ks-navy, #0B1C3D); color: #fff; font-size: 12px; font-weight: 600; display: flex; align-items: center; justify-content: center; }
    .kco-item-info { flex: 1; min-width: 0; }
    .kco-item-name { display: block; font-size: 14px; font-weight: 600; color: var(--ks-ink, #1B2433); line-height: 1.35; }
    .kco-item-name:hover { color: var(--ks-blue, #1E7BE8); text-decoration: none; }
    .kco-item-unit { font-size: 13px; color: var(--ks-muted, #6B7488); }
    .kco-item-total { font-size: 15px; font-weight: 700; color: var(--ks-navy, #0B1C3D); white-space: nowrap; }

    .kco-lines { margin-top: 14px; }
    .kco-line { display: flex; justify-content: space-between; gap: 12px; padding: 7px 0; font-size: 15px; color: var(--ks-ink, #1B2433); }
    .kco-total { display: flex; justify-content: space-between; align-items: baseline; margin: 10px 0 18px; padding-top: 16px; border-top: 1px dashed #D5DCE8; font-size: 20px; font-weight: 700; color: var(--ks-navy, #0B1C3D); }

    .kco-cod { display: flex; align-items: center; gap: 12px; margin-bottom: 18px; padding: 12px 14px; border-radius: var(--ks-radius-sm, 10px); background: #EEF9F1; color: #1E7A3E; font-size: 14px; }
    .kco-cod i { font-size: 18px; }

    .kco-agree { display: flex; align-items: flex-start; gap: 10px; margin: 0 0 18px; font-size: 14px; font-weight: 400; color: var(--ks-ink, #1B2433); cursor: pointer; line-height: 1.45; }
    .kco-agree input { width: 17px; height: 17px; margin-top: 2px; flex: 0 0 17px; accent-color: var(--ks-blue, #1E7BE8); }

    .kco-page button.kco-place { display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; height: 54px; margin: 0; border: 0; border-radius: var(--ks-radius-sm, 10px); background: var(--ks-navy, #0B1C3D); color: #fff; font-size: 17px; font-weight: 600; cursor: pointer; transition: background .2s, transform .2s; }
    .kco-page button.kco-place:hover { background: var(--ks-blue, #1E7BE8); transform: translateY(-1px); }

    .kco-trust { display: flex; justify-content: space-between; gap: 8px; margin: 18px 0 0; padding: 16px 0 0; border-top: 1px solid var(--ks-line, #E6EAF2); list-style: none; }
    .kco-trust li { flex: 1; text-align: center; font-size: 12px; color: var(--ks-muted, #6B7488); }
    .kco-trust i { display: block; margin-bottom: 5px; font-size: 18px; color: var(--ks-blue, #1E7BE8); }

    .kco-alert { margin-bottom: 18px; padding: 12px 16px; border-radius: var(--ks-radius-sm, 10px); background: #FDECEC; color: #B4262B; font-size: 14px; }
    .kco-alert p, .kco-alert span { margin: 0; display: block; }

    @media (max-width: 991px) {
        .kco-summary { position: static; margin-top: 20px; }
    }
    @media (max-width: 575px) {
        .kco-page { padding: 16px 0 32px; }
        .kco-card { padding: 18px; }
        .kco-sub { margin-left: 0; }
        .kco-areas { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('contents')

<div class="checkoutPage kco-page">
    <div class="container">

        <nav class="kco-steps" aria-label="Checkout steps">
            <a href="{{ route('carts') }}">Cart</a>
            <i class="fa fa-chevron-right"></i>
            <span class="active">Checkout</span>
            <i class="fa fa-chevron-right"></i>
            <span>Order Complete</span>
        </nav>

        @if($errors->any() || session('error') || session('loginfail') || session('loginfailP'))
        <div class="kco-alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
            @if (session('error'))<span><strong>Oops! </strong>{{ Session::get('error') }}.</span>@endif
            @if (session('loginfail'))<span>{{ session('loginfail') }}</span>@endif
            @if (session('loginfailP'))<span>{{ session('loginfailP') }}</span>@endif
        </div>
        @endif

        <form action="{{route('checkoutPost')}}" method="post">
            @csrf
        <div class="row">
            <!-- Customer details -->
            <div class="col-lg-7">
                <div class="kco-card">
                    <div class="kco-card-head">
                        <span class="kco-ico"><i class="fa fa-map-marker"></i></span>
                        <h2 class="kco-card-title">ডেলিভারি তথ্য</h2>
                    </div>
                    <p class="kco-sub">নিচের তথ্যগুলো সঠিকভাবে পূরণ করে <b>কনফার্ম অর্ডার</b> বাটনে ক্লিক করুন।</p>

                    <div class="row">
                        <div class="col-md-6 kco-field">
                            <label class="kco-label" for="name">আপনার নাম <span class="req">*</span></label>
                            <div class="kco-input-wrap">
                                <i class="fa fa-user-o"></i>
                                <input type="text" id="name" value="{{Auth::user()?$user->name:old('name')}}" name="name" class="kco-input" placeholder="আপনার পূর্ণ নাম লিখুন" required="">
                            </div>
                            @if ($errors->has('name'))<p class="kco-err">{{ $errors->first('name') }}</p>@endif
                            @if(Session::has('nameError'))<p class="kco-err">{{Session::get('nameError') }}</p>@endif
                        </div>

                        <div class="col-md-6 kco-field">
                            <label class="kco-label" for="mobile">মোবাইল নম্বর <span class="req">*</span></label>
                            <div class="kco-input-wrap">
                                <i class="fa fa-phone"></i>
                                <input type="tel" id="mobile" name="mobile" class="kco-input" value="{{Auth::user()?$user->mobile:old('mobile')}}" placeholder="01XXXXXXXXX" required="">
                            </div>
                            @if ($errors->has('mobile'))<p class="kco-err">{{ $errors->first('mobile') }}</p>@endif
                        </div>
                    </div>

                    <div class="kco-field">
                        <span class="kco-label">ডেলিভারি এরিয়া <span class="req">*</span></span>
                        @if ($errors->has('delivery_area'))<p class="kco-err" style="margin:-2px 0 8px;">{{ $errors->first('delivery_area') }}</p>@endif
                        <div class="kco-areas">
                            <label class="kco-area">
                                <input type="radio" class="shippingCheck" id="inside-dhaka" name="delivery_area" value="Inside Dhaka" required data-shipping="{{priceFullFormat(general()->inside_dhaka_shipping_charge)}}" data-total="{{priceFullFormat($grandTotal+general()->inside_dhaka_shipping_charge)}}" {{ old('delivery_area')=='Inside Dhaka' ? 'checked' : '' }}>
                                <span class="kco-area-box">
                                    <span class="dot"></span>
                                    <span><span class="t">ঢাকা শহর</span><span class="p">ডেলিভারি চার্জ {{en2bnNumber(number_format(general()->inside_dhaka_shipping_charge))}} টাকা</span></span>
                                </span>
                            </label>
                            <label class="kco-area">
                                <input type="radio" class="shippingCheck" id="outside-dhaka" name="delivery_area" value="Outside Dhaka" data-shipping="{{priceFullFormat(general()->outside_dhaka_shipping_charge)}}" data-total="{{priceFullFormat($grandTotal+general()->outside_dhaka_shipping_charge)}}" {{ old('delivery_area')=='Outside Dhaka' ? 'checked' : '' }}>
                                <span class="kco-area-box">
                                    <span class="dot"></span>
                                    <span><span class="t">ঢাকার বাইরে</span><span class="p">ডেলিভারি চার্জ {{en2bnNumber(number_format(general()->outside_dhaka_shipping_charge))}} টাকা</span></span>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="kco-field">
                        <label class="kco-label" for="address">সম্পূর্ণ ঠিকানা <span class="req">*</span></label>
                        <div class="kco-input-wrap">
                            <i class="fa fa-home"></i>
                            <textarea id="address" name="address" class="kco-input" placeholder="বাসা/রোড নং, এলাকা, থানা, জেলা" required="">{{Auth::user()?$user->address_line1:old('address')}}</textarea>
                        </div>
                        @if ($errors->has('address'))<p class="kco-err">{{ $errors->first('address') }}</p>@endif
                    </div>

                    <div class="kco-field mb-0">
                        <label class="kco-label" for="note">নোট <span class="opt">(অপশনাল)</span></label>
                        <div class="kco-input-wrap">
                            <i class="fa fa-pencil"></i>
                            <textarea id="note" name="note" class="kco-input" placeholder="আপনি চাইলে কোন নোট লিখতে পারেন।">{{ old('note') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order summary -->
            <div class="col-lg-5">
                <div class="kco-card kco-summary">
                    <div class="kco-card-head">
                        <span class="kco-ico"><i class="fa fa-shopping-bag"></i></span>
                        <h2 class="kco-card-title">আপনার অর্ডার</h2>
                    </div>

                    <ul class="kco-items">
                        @foreach($carts as $cart)
                        @if($cart->product)
                        <li class="kco-item">
                            <div class="kco-thumb">
                                <img src="{{asset($cart->product->image())}}" alt="{{ $cart->product->name }}">
                                <span class="qty">{{ $cart->quantity }}</span>
                            </div>
                            <div class="kco-item-info">
                                <a class="kco-item-name" href="{{route('productView',$cart->product->slug?:Str::slug($cart->product->name))}}">{{ Str::limit($cart->product->name,50) }}</a>
                                <span class="kco-item-unit">{{ $cart->quantity }} × {{ priceFullFormat($cart->product->offerPrice()) }}</span>
                            </div>
                            <div class="kco-item-total">{{ priceFullFormat($cart->quantity * $cart->product->offerPrice()) }}</div>
                        </li>
                        @endif
                        @endforeach
                    </ul>

                    <div class="kco-lines">
                        <div class="kco-line">
                            <span>Subtotal</span>
                            <span>{{priceFullFormat($cartTotalPrice)}}</span>
                        </div>
                        <div class="kco-line">
                            <span>Shipping</span>
                            <span class="shippingAmount">@if($shippingCharge>0){{priceFullFormat($shippingCharge)}}@else এরিয়া সিলেক্ট করুন @endif</span>
                        </div>
                        @if($cartTax > 0)
                        <div class="kco-line">
                            <span>Tax</span>
                            <span>{{priceFullFormat($cartTax)}}</span>
                        </div>
                        @endif
                    </div>

                    <div class="kco-total">
                        <span>Total</span>
                        <span class="grandTotalAmount">{{priceFullFormat($grandTotal)}}</span>
                    </div>

                    <div class="kco-cod">
                        <i class="fa fa-money"></i>
                        <span>ক্যাশ অন ডেলিভারি — পণ্য হাতে পেয়ে মূল্য পরিশোধ করুন</span>
                    </div>

                    <label class="kco-agree">
                        <input type="checkbox" name="agree" required="">
                        <span>I have read and agree to the website terms and conditions <span class="req">*</span></span>
                    </label>

                    <button type="submit" class="kco-place">
                        <i class="fa fa-lock"></i> কনফার্ম অর্ডার
                    </button>

                    <ul class="kco-trust">
                        <li><i class="fa fa-shield"></i>Secure checkout</li>
                        <li><i class="fa fa-truck"></i>Fast delivery</li>
                        <li><i class="fa fa-check-circle"></i>Quality product</li>
                    </ul>
                </div>
            </div>
        </div>
        </form>
    </div>
</div>


@endsection

@push('js')

<script>
    $(document).ready(function(){
        $('.shippingCheck').change(function () {
            var shipping = $('.shippingCheck:checked').data('shipping');
            var total = $('.shippingCheck:checked').data('total');
            $('.shippingAmount').empty().append(shipping);
            $('.grandTotalAmount').empty().append(total);

        });
    });
</script>

@endpush
