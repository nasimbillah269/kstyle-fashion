@extends(general()->theme.'.layouts.app') @section('title')
<title>{{$product->name}} - {{general()->title}}</title>
@endsection @section('SEO')
        <meta name="description" content="{!!$product->seo_desc?:$product->name.' '.general()->meta_description!!}" />
        <meta name="keywords" content="{{$product->seo_keyword?:$product->name.' '.general()->meta_keyword}}" />
        <meta property="og:title" content="{{$product->seo_title?:$product->name}}" />
        <meta property="og:description" content="{!!$product->seo_desc?:$product->name.' '.general()->meta_description!!}" />
        <meta property="og:image" content="{{asset($product->image())}}" />
        <meta property="og:url" content="{{route('productView',$product->slug?:Str::slug($product->name))}}" />
@endsection 

@push('css')


<link rel="stylesheet" type="text/css" href="{{asset('magnificjs/xzoom.css')}}" media="all" /> 
<link type="text/css" rel="stylesheet" media="all" href="{{asset('magnificjs/fancybox/source/jquery.fancybox.css')}}" />
<link type="text/css" rel="stylesheet" media="all" href="{{asset('magnificjs/magnific-popup/css/magnific-popup.css')}}" />


<style>
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    input[type=number] { -moz-appearance: textfield; }
    textarea:focus, input:focus { outline: none; }

    .kpd-page { padding: 24px 0 48px; background: linear-gradient(180deg, var(--ks-surface, #F5F7FB) 0, #fff 420px); }

    /* breadcrumb */
    .kpd-crumb { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin: 0 0 22px; padding: 0; list-style: none; font-size: 13px; color: var(--ks-muted, #6B7488); }
    .kpd-crumb a { color: var(--ks-muted, #6B7488); }
    .kpd-crumb a:hover { color: var(--ks-blue, #1E7BE8); text-decoration: none; }
    .kpd-crumb li + li::before { content: "\f105"; font-family: FontAwesome; margin-right: 8px; opacity: .6; }
    .kpd-crumb li:last-child { color: var(--ks-navy, #0B1C3D); font-weight: 600; }

    /* gallery */
    .kpd-gallery { position: sticky; top: 124px; }
    .kpd-gallery .xzoom-container { display: block; }
    .kpd-main { position: relative; background: #fff; border: 1px solid var(--ks-line, #E6EAF2); border-radius: 18px; overflow: hidden; box-shadow: var(--ks-shadow-sm); }
    .kpd-main .xzoom4 { display: block; width: 100% !important; aspect-ratio: 1 / 1; object-fit: cover; border: 0 !important; cursor: zoom-in; }
    .kpd-badge-off { position: absolute; top: 16px; left: 16px; z-index: 2; padding: 6px 12px; border-radius: 999px; background: var(--ks-danger, #E5484D); color: #fff; font-size: 13px; font-weight: 700; letter-spacing: .02em; }
    .kpd-zoom-hint { position: absolute; right: 14px; bottom: 14px; z-index: 2; display: flex; align-items: center; gap: 6px; padding: 6px 12px; border-radius: 999px; background: rgba(255,255,255,.92); color: var(--ks-navy, #0B1C3D); font-size: 12px; font-weight: 600; box-shadow: var(--ks-shadow-sm); pointer-events: none; }
    .kpd-gallery .xzoom-thumbs { display: flex; flex-wrap: wrap; gap: 10px; padding: 14px 0 0; }
    .kpd-gallery .xzoom-thumbs a { display: block; }
    .kpd-gallery .xzoom-thumbs a img { display: block; width: 78px; height: 78px; object-fit: cover; border: 2px solid var(--ks-line, #E6EAF2); border-radius: 12px; transition: border-color .2s, transform .2s; }
    .kpd-gallery .xzoom-thumbs a img:hover,
    .kpd-gallery .xzoom-thumbs a img.xactive { border-color: var(--ks-blue, #1E7BE8); }

    /* info */
    .kpd-info { padding-left: 16px; }
    .kpd-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 12px; }
    .kpd-chips { display: flex; flex-wrap: wrap; gap: 8px; }
    .kpd-chip { padding: 5px 12px; border-radius: 999px; background: var(--ks-blue-soft, #E8F1FD); color: var(--ks-blue, #1E7BE8); font-size: 12px; font-weight: 600; letter-spacing: .03em; text-transform: uppercase; }
    .kpd-chip:hover { background: var(--ks-blue, #1E7BE8); color: #fff; text-decoration: none; }
    .kpd-edit { display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; border-radius: 8px; border: 1px solid var(--ks-line, #E6EAF2); color: var(--ks-muted, #6B7488); font-size: 12px; font-weight: 600; }
    .kpd-edit:hover { color: var(--ks-blue, #1E7BE8); border-color: var(--ks-blue, #1E7BE8); text-decoration: none; }

    .kpd-title { margin: 0 0 12px; font-size: 32px; line-height: 1.2; font-weight: 700; color: var(--ks-navy, #0B1C3D); letter-spacing: -.01em; }
    .kpd-rating { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; font-size: 14px; color: var(--ks-muted, #6B7488); }
    .kpd-rating .stars i { color: #F5A524; font-size: 15px; margin-right: 1px; }
    .kpd-rating .sep { width: 1px; height: 14px; background: var(--ks-line, #E6EAF2); }

    .kpd-price-box { display: flex; align-items: center; flex-wrap: wrap; gap: 12px 14px; padding: 18px 20px; margin-bottom: 20px; border-radius: 14px; background: var(--ks-surface, #F5F7FB); border: 1px solid var(--ks-line, #E6EAF2); }
    .kpd-price { font-size: 30px; font-weight: 800; color: var(--ks-navy, #0B1C3D); line-height: 1; }
    .kpd-old { font-size: 18px; color: var(--ks-muted, #6B7488); text-decoration: line-through; }
    .kpd-save { padding: 4px 10px; border-radius: 6px; background: #FDECEC; color: var(--ks-danger, #E5484D); font-size: 13px; font-weight: 700; }
    .kpd-stock { margin-left: auto; display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600; }
    .kpd-stock .dot { width: 9px; height: 9px; border-radius: 50%; }
    .kpd-stock.in { color: #1E7A3E; } .kpd-stock.in .dot { background: #22A05A; box-shadow: 0 0 0 4px rgba(34,160,90,.15); }
    .kpd-stock.out { color: var(--ks-danger, #E5484D); } .kpd-stock.out .dot { background: var(--ks-danger, #E5484D); box-shadow: 0 0 0 4px rgba(229,72,77,.15); }

    .kpd-excerpt { margin-bottom: 22px; font-size: 15px; line-height: 1.7; color: #4A5468; }
    .kpd-excerpt p:last-child { margin-bottom: 0; }

    .kpd-label { display: block; margin-bottom: 8px; font-size: 13px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: var(--ks-ink, #1B2433); }
    .kpd-buy { display: flex; flex-wrap: wrap; gap: 12px; align-items: stretch; }
    .kpd-qty { display: inline-flex; align-items: center; height: 54px; border: 1.5px solid var(--ks-line, #E6EAF2); border-radius: 12px; background: #fff; overflow: hidden; margin: 0; }
    .kpd-qty input { height: 100% !important; border: 0; background: transparent; color: var(--ks-ink, #1B2433); padding: 0; margin: 0; }
    .kpd-qty input[type=button] { width: 46px; font-size: 20px; cursor: pointer; transition: background .2s, color .2s; }
    .kpd-qty input[type=button]:hover { background: var(--ks-blue-soft, #E8F1FD); color: var(--ks-blue, #1E7BE8); }
    .kpd-qty input[type=number] { width: 52px; text-align: center; font-size: 17px; font-weight: 700; }

    .kpd-qty { flex: 0 0 auto; }
    /* buttons never wrap their text; when the row is too narrow, Buy Now drops to its own full-width row */
    .kpd-page a.kpd-btn { position: relative; flex: 1 1 auto; min-width: 0; display: flex; align-items: center; justify-content: center; gap: 10px; height: 54px; margin: 0; padding: 0 20px; border-radius: 12px; font-size: 16px; line-height: 1; font-weight: 600; letter-spacing: .01em; text-transform: none; white-space: nowrap; box-shadow: none; transition: background .2s, color .2s, transform .2s, box-shadow .2s; }
    .kpd-page a.kpd-btn span { white-space: nowrap; }
    .kpd-page a.kpd-btn:hover { transform: translateY(-1px); text-decoration: none; }
    .kpd-page a.kpd-btn img { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); width: 22px; }
    .kpd-page a.kpd-cart { background: #fff !important; color: var(--ks-navy, #0B1C3D) !important; border: 1.5px solid var(--ks-navy, #0B1C3D) !important; }
    .kpd-page a.kpd-cart:hover { background: var(--ks-navy, #0B1C3D) !important; color: #fff !important; }
    .kpd-page a.kpd-now { background: var(--ks-blue, #1E7BE8) !important; color: #fff !important; border: 1.5px solid var(--ks-blue, #1E7BE8) !important; box-shadow: 0 10px 22px -10px rgba(30,123,232,.7); }
    .kpd-page a.kpd-now:hover { background: var(--ks-blue-dark, #1565C8) !important; border-color: var(--ks-blue-dark, #1565C8) !important; }
    .kpd-out { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; height: 54px; border-radius: 12px; background: #FDECEC; color: var(--ks-danger, #E5484D); font-weight: 700; letter-spacing: .04em; }
    .kpd-msg:empty { display: none; }
    .kpd-msg > div { margin-top: 12px !important; padding: 10px 14px !important; border: 0 !important; border-radius: 10px; background: #EEF9F1; color: #1E7A3E; font-weight: 600; }
    .kpd-msg > div::before { content: "\f00c"; font-family: FontAwesome; margin-right: 8px; }

    .kpd-perks { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-top: 24px; padding: 0; list-style: none; }
    .kpd-perk { display: flex; align-items: center; gap: 12px; padding: 14px; border: 1px solid var(--ks-line, #E6EAF2); border-radius: 12px; background: #fff; }
    .kpd-perk i { flex: 0 0 38px; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 10px; background: var(--ks-blue-soft, #E8F1FD); color: var(--ks-blue, #1E7BE8); font-size: 16px; }
    .kpd-perk b { display: block; font-size: 14px; color: var(--ks-ink, #1B2433); }
    .kpd-perk span { display: block; font-size: 12px; color: var(--ks-muted, #6B7488); }

    /* description */
    .kpd-desc { margin-top: 48px; background: #fff; border: 1px solid var(--ks-line, #E6EAF2); border-radius: 18px; box-shadow: var(--ks-shadow-sm); overflow: hidden; }
    .kpd-desc-head { display: flex; gap: 28px; padding: 0 28px; border-bottom: 1px solid var(--ks-line, #E6EAF2); }
    .kpd-desc-head span { position: relative; padding: 18px 0; font-size: 16px; font-weight: 700; color: var(--ks-navy, #0B1C3D); }
    .kpd-desc-head span::after { content: ""; position: absolute; left: 0; right: 0; bottom: -1px; height: 3px; border-radius: 3px 3px 0 0; background: var(--ks-blue, #1E7BE8); }
    .kpd-desc-body { padding: 26px 28px; font-size: 15px; line-height: 1.8; color: #4A5468; }
    .kpd-desc-body ul, .kpd-desc-body ol { padding-left: 20px; }
    .kpd-desc-body li { margin-bottom: 4px; }
    .kpd-desc-body strong, .kpd-desc-body b { color: var(--ks-ink, #1B2433); }
    .kpd-desc-body img { max-width: 100%; height: auto; border-radius: 12px; }

    .kpd-related { padding: 8px 0 40px; }
    .kpd-related .section-title h3 { font-size: 24px; font-weight: 700; color: var(--ks-navy, #0B1C3D); }

    @media (max-width: 991px) {
        .kpd-info { padding-left: 0; margin-top: 24px; }
        .kpd-gallery { position: static; }
        .kpd-title { font-size: 26px; }
    }
    @media (max-width: 575px) {
        .kpd-page { padding-top: 14px; }
        .kpd-crumb { margin-bottom: 14px; }
        .kpd-title { font-size: 22px; }
        .kpd-price { font-size: 26px; }
        .kpd-price-box { padding: 14px 16px; }
        .kpd-stock { margin-left: 0; width: 100%; }
        .kpd-qty { width: 100%; justify-content: space-between; }
        .kpd-qty input[type=number] { flex: 1; }
        .kpd-perks { grid-template-columns: 1fr; }
        .kpd-gallery .xzoom-thumbs a img { width: 64px; height: 64px; }
        .kpd-desc { margin-top: 32px; }
        .kpd-desc-head, .kpd-desc-body { padding-left: 18px; padding-right: 18px; }
    }
</style>


@endpush 

@section('contents')

<div class="singleProductPage kpd-page">
    <div class="container">

        <ul class="kpd-crumb">
            <li><a href="{{route('index')}}">Home</a></li>
            @foreach($product->productCategories as $ctg)
            <li><a href="{{route('productCategory',$ctg->slug)}}">{{$ctg->name}}</a></li>
            @endforeach
            <li>{{ Str::limit($product->name,40) }}</li>
        </ul>

        @php
            $kpdOff = ($product->regular_price > $product->final_price && $product->regular_price > 0)
                ? round(($product->regular_price - $product->final_price) / $product->regular_price * 100) : 0;
        @endphp

        <div class="row">
            <!-- Gallery -->
            <div class="col-lg-6">
                <div class="kpd-gallery">
                    <div class="xzoom-container">
                        <div class="kpd-main">
                            @if($kpdOff > 0)<span class="kpd-badge-off">-{{ $kpdOff }}%</span>@endif
                            <img class="xzoom4" id="xzoom-fancy" src="{{asset($product->image())}}" xoriginal="{{asset($product->image())}}" alt="{{ $product->name }}" />
                            <span class="kpd-zoom-hint"><i class="fa fa-search-plus"></i> Click to zoom</span>
                        </div>
                        <div class="xzoom-thumbs">
                            <a href="{{asset($product->image())}}"><img class="xzoom-gallery4" src="{{asset($product->image())}}" xpreview="{{asset($product->image())}}" alt="{{ $product->name }}"></a>
                            @foreach($product->galleryFiles as $gall)
                            <a href="{{asset($gall->image())}}"><img class="xzoom-gallery4" src="{{asset($gall->image())}}" alt="{{ $product->name }}"></a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Info -->
            <div class="col-lg-6">
                <div class="kpd-info products-process">
                    <div class="kpd-top">
                        <div class="kpd-chips">
                            @foreach($product->productCategories as $ctg)
                            <a class="kpd-chip" href="{{route('productCategory',$ctg->slug)}}">{{$ctg->name}}</a>
                            @endforeach
                        </div>
                        @if(Auth::check() && Auth::user()->admin)
                        <a href="{{route('admin.productsEdit',$product->id)}}" target="_blank" class="kpd-edit"><i class="fa fa-pencil"></i> Edit</a>
                        @endif
                    </div>

                    <h1 class="kpd-title">{{$product->name}}</h1>

                    <div class="kpd-rating">
                        <span class="stars">@include(general()->theme.'.products.includes.reviewstar')</span>
                        <span class="sep"></span>
                        <span>{{$product->reviewTotal()}} Reviews</span>
                    </div>

                    <div class="kpd-price-box">
                        <span class="kpd-price">{{priceFullFormat($product->final_price)}}</span>
                        @if($kpdOff > 0)
                        <span class="kpd-old">{{priceFullFormat($product->regular_price)}}</span>
                        <span class="kpd-save">Save {{ $kpdOff }}%</span>
                        @endif
                        @if($product->stockStatus()==false)
                        <span class="kpd-stock out"><span class="dot"></span>Out of stock</span>
                        @else
                        <span class="kpd-stock in"><span class="dot"></span>In stock ({{$product->quantity}} available)</span>
                        @endif
                    </div>

                    @if($product->short_description)
                    <div class="kpd-excerpt">{!!$product->short_description!!}</div>
                    @endif

                    <form action="" class="addToCartProduct_{{$product->id}}" onsubmit="return false;">
                        <span class="MessageQty{{$product->id}}"></span>
                        @if($product->stockStatus()==false)
                        <div class="kpd-out"><i class="fa fa-ban"></i> STOCK OUT</div>
                        @else
                        <span class="kpd-label">Quantity</span>
                        <div class="kpd-buy">
                            <div class="kpd-qty">
                                <input type="button" value="−" class="Quantityminus" data-min="{{$product->productMinQty()}}" data-id="{{$product->id}}" field="quantity" aria-label="Decrease quantity" />
                                @if($hCart =hasCart(request()->cookie('carts'),$product->id))
                                <input type="number" name="quantity" value="{{$hCart->quantity}}" class="qty qty_{{$product->id}}" aria-label="Quantity" />
                                @else
                                <input type="number" name="quantity" value="{{$product->productMinQty()}}" class="qty qty_{{$product->id}}" aria-label="Quantity" />
                                @endif
                                <input type="button" value="+" class="Quantityplus" data-max="{{$product->productMaxQty()}}" data-id="{{$product->id}}" field="quantity" aria-label="Increase quantity" />
                            </div>
                            <a href="javascript:void(0)" class="kpd-btn kpd-cart singleaddCart" data-id="{{$product->id}}" data-url="{{route('addToCart',$product->id)}}">
                                <img src="{{asset('medies/loading.gif')}}" style="display:none;" alt="">
                                <i class="fa fa-shopping-cart"></i><span>Add to Cart</span>
                            </a>
                            <a href="javascript:void(0)" class="kpd-btn kpd-now singleBuyCart addCartShow_{{$product->id}}" data-id="{{$product->id}}" data-url="{{route('addToCart',[$product->id,'orderNow'=>true])}}">
                                <img src="{{asset('medies/loading.gif')}}" style="display:none;" alt="">
                                <i class="fa fa-bolt"></i><span>Buy Now</span>
                            </a>
                        </div>
                        @endif
                        <span class="kpd-msg MessageSuccess{{$product->id}}" style="display:block;"></span>
                    </form>

                    <ul class="kpd-perks">
                        <li class="kpd-perk"><i class="fa fa-truck"></i><div><b>Inside Dhaka</b><span>Delivery charge {{priceFullFormat(general()->inside_dhaka_shipping_charge)}}</span></div></li>
                        <li class="kpd-perk"><i class="fa fa-map-marker"></i><div><b>Outside Dhaka</b><span>Delivery charge {{priceFullFormat(general()->outside_dhaka_shipping_charge)}}</span></div></li>
                        <li class="kpd-perk"><i class="fa fa-money"></i><div><b>Cash on Delivery</b><span>Pay when you receive</span></div></li>
                        <li class="kpd-perk"><i class="fa fa-shield"></i><div><b>Quality Assured</b><span>Checked before dispatch</span></div></li>
                    </ul>
                </div>
            </div>
        </div>

        @if($product->description)
        <div class="kpd-desc">
            <div class="kpd-desc-head"><span>Product Description</span></div>
            <div class="kpd-desc-body proudctVeiwDescription">{!!$product->description!!}</div>
        </div>
        @endif
    </div>
    
    <div class="singleRelated kpd-related">
        <div class="container">
            
        <div class="section-title" style="margin-bottom: 0">
            <h3>Recommended for you</h3>

        </div>
        
        <div class="slider-one product-grids">
                    @foreach($relatedProducts as $product)
                    <div class="slick-box">
                        
                      @include(general()->theme.'.products.includes.productCard1')
                    
                    
                    </div>
                    @endforeach
                    
                </div>
        </div>
    </div>
</div>

@endsection 

@push('js') 
  <script type="text/javascript" src="{{asset('magnificjs/xzoom.min.js')}}"></script>
  <script type="text/javascript" src="{{asset('magnificjs/fancybox/source/jquery.fancybox.js')}}"></script>
  <script type="text/javascript" src="{{asset('magnificjs/magnific-popup/js/magnific-popup.js')}}"></script>  


	<script>

    $(document).ready(function() {

        $('.xzoom4, .xzoom-gallery4').xzoom({tint: '#006699', Xoffset: 15,zoomWidth: 200,zoomHeight:200,position: 'lens',  sourceClass: 'xzoom-hidden'});

        //Integration with hammer.js
        var isTouchSupported = 'ontouchstart' in window;

        if (isTouchSupported) {
            //If touch device
            $('.xzoom4').each(function(){
                var xzoom = $(this).data('xzoom');
                xzoom.eventunbind();
            });
            

        $('.xzoom4').each(function() {
            var xzoom = $(this).data('xzoom');
            $(this).hammer().on("tap", function(event) {
                event.pageX = event.gesture.center.pageX;
                event.pageY = event.gesture.center.pageY;
                var s = 1, ls;

                xzoom.eventmove = function(element) {
                    element.hammer().on('drag', function(event) {
                        event.pageX = event.gesture.center.pageX;
                        event.pageY = event.gesture.center.pageY;
                        xzoom.movezoom(event);
                        event.gesture.preventDefault();
                    });
                }

                var counter = 0;
                xzoom.eventclick = function(element) {
                    element.hammer().on('tap', function() {
                        counter++;
                        if (counter == 1) setTimeout(openfancy,100);
                        event.gesture.preventDefault();
                    });
                }

                function openfancy() {
                    if (counter == 2) {
                        xzoom.closezoom();
                        $.fancybox.open(xzoom.gallery().cgallery);
                    } else {
                        xzoom.closezoom();
                    }
                    counter = 0;
                }
            xzoom.openzoom(event);
            });
        });
        
        

        } else {
            //If not touch device

            //Integration with fancybox plugin
            $('#xzoom-fancy').bind('click', function(event) {
                var xzoom = $(this).data('xzoom');
                xzoom.closezoom();
                $.fancybox.open(xzoom.gallery().cgallery, {padding: 0, helpers: {overlay: {locked: false}}});
                event.preventDefault();
            });
           
            //Integration with magnific popup plugin
            // $('#xzoom-magnific').bind('click', function(event) {
            //     var xzoom = $(this).data('xzoom');
            //     xzoom.closezoom();
            //     var gallery = xzoom.gallery().cgallery;
            //     var i, images = new Array();
            //     for (i in gallery) {
            //         images[i] = {src: gallery[i]};
            //     }
            //     $.magnificPopup.open({items: images, type:'image', gallery: {enabled: true}});
            //     event.preventDefault();
            // });
        }
    });

	</script>

@endpush