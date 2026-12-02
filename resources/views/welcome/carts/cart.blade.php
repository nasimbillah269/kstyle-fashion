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
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    input[type=number] { -moz-appearance: textfield; }
    textarea:focus, input:focus { outline: none; }

    .kcart-page { padding: 32px 0 56px; background: var(--ks-surface, #F5F7FB); }
    .kcart-page .cart-page { max-width: none; margin: 0; padding: 0; box-shadow: none; }

    .kcart-head { display: flex; align-items: baseline; gap: 12px; margin-bottom: 20px; }
    .kcart-title { margin: 0; font-size: 26px; font-weight: 700; color: var(--ks-navy, #0B1C3D); }
    .kcart-count { font-size: 14px; color: var(--ks-muted, #6B7488); }

    .kcart-card { background: #fff; border: 1px solid var(--ks-line, #E6EAF2); border-radius: var(--ks-radius, 14px); box-shadow: var(--ks-shadow-sm); }

    .kcart-list-head,
    .kcart-item { display: grid; grid-template-columns: minmax(0,1fr) 110px 140px 120px 40px; align-items: center; gap: 16px; padding: 0 24px; }
    .kcart-list-head { padding-top: 14px; padding-bottom: 14px; border-bottom: 1px solid var(--ks-line, #E6EAF2); font-size: 12px; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; color: var(--ks-muted, #6B7488); }
    .kcart-item { padding-top: 20px; padding-bottom: 20px; border-bottom: 1px solid var(--ks-line, #E6EAF2); }
    .kcart-item:last-child { border-bottom: 0; }

    .kcart-product { display: flex; align-items: center; gap: 16px; min-width: 0; }
    .kcart-thumb { flex: 0 0 84px; width: 84px; height: 84px; border-radius: var(--ks-radius-sm, 10px); overflow: hidden; background: var(--ks-surface, #F5F7FB); border: 1px solid var(--ks-line, #E6EAF2); }
    .kcart-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .kcart-info { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
    .kcart-name { font-size: 15px; font-weight: 600; color: var(--ks-ink, #1B2433); line-height: 1.4; }
    .kcart-name:hover { color: var(--ks-blue, #1E7BE8); text-decoration: none; }
    .kcart-meta { font-size: 13px; color: var(--ks-muted, #6B7488); }
    .kcart-unit-mobile { display: none; font-size: 14px; color: var(--ks-muted, #6B7488); }

    .kcart-price { text-align: center; font-size: 15px; color: var(--ks-ink, #1B2433); }
    .kcart-subtotal { text-align: right; font-size: 16px; font-weight: 700; color: var(--ks-navy, #0B1C3D); }
    .kcart-qty-cell { display: flex; justify-content: center; }

    .kcart-qty { display: inline-flex; align-items: center; height: 40px; border: 1px solid var(--ks-line, #E6EAF2); border-radius: 999px; overflow: hidden; background: #fff; margin: 0; }
    .kcart-qty input { height: 100%; border: 0; background: transparent; color: var(--ks-ink, #1B2433); padding: 0; }
    .kcart-qty input[type=button] { width: 38px; font-size: 18px; cursor: pointer; transition: background .2s; }
    .kcart-qty input[type=button]:hover { background: var(--ks-blue-soft, #E8F1FD); color: var(--ks-blue, #1E7BE8); }
    .kcart-qty input[type=number] { width: 44px; text-align: center; font-weight: 600; font-size: 15px; }

    .kcart-remove { display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; border-radius: 50%; color: var(--ks-muted, #6B7488); font-size: 17px; transition: all .2s; }
    .kcart-remove:hover { background: #FDECEC; color: var(--ks-danger, #E5484D); text-decoration: none; }

    .kcart-continue { display: inline-flex; align-items: center; gap: 8px; margin-top: 18px; font-weight: 600; color: var(--ks-navy, #0B1C3D); }
    .kcart-continue:hover { color: var(--ks-blue, #1E7BE8); text-decoration: none; }

    .kcart-summary { padding: 24px; position: sticky; top: 124px; }
    .kcart-summary-title { margin: 0 0 18px; font-size: 18px; font-weight: 700; color: var(--ks-navy, #0B1C3D); }
    .kcart-line { display: flex; justify-content: space-between; gap: 12px; padding: 8px 0; font-size: 14px; color: var(--ks-ink, #1B2433); }
    .kcart-muted { color: var(--ks-muted, #6B7488); font-size: 13px; }
    .kcart-total { display: flex; justify-content: space-between; margin: 12px 0 20px; padding-top: 16px; border-top: 1px dashed var(--ks-line, #E6EAF2); font-size: 18px; font-weight: 700; color: var(--ks-navy, #0B1C3D); }

    a.kcart-checkout { display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; height: 50px; border-radius: var(--ks-radius-sm, 10px); background: var(--ks-navy, #0B1C3D); color: #fff !important; font-weight: 600; font-size: 15px; letter-spacing: .02em; transition: background .2s, transform .2s; }
    a.kcart-checkout:hover { background: var(--ks-blue, #1E7BE8); text-decoration: none; transform: translateY(-1px); }

    .kcart-trust { list-style: none; margin: 20px 0 0; padding: 16px 0 0; border-top: 1px solid var(--ks-line, #E6EAF2); }
    .kcart-trust li { display: flex; align-items: center; gap: 10px; padding: 5px 0; font-size: 13px; color: var(--ks-muted, #6B7488); }
    .kcart-trust i { width: 16px; text-align: center; color: var(--ks-blue, #1E7BE8); }

    .kcart-empty { max-width: 460px; margin: 20px auto; padding: 48px 24px; text-align: center; background: #fff; border: 1px solid var(--ks-line, #E6EAF2); border-radius: var(--ks-radius, 14px); }
    .kcart-empty-icon { width: 88px; height: 88px; margin: 0 auto 18px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: var(--ks-blue-soft, #E8F1FD); color: var(--ks-blue, #1E7BE8); font-size: 38px; }
    .kcart-empty h2 { font-size: 22px; font-weight: 700; color: var(--ks-navy, #0B1C3D); margin-bottom: 6px; }
    .kcart-empty p { color: var(--ks-muted, #6B7488); margin-bottom: 22px; }
    .kcart-empty-btn { max-width: 260px; margin: 0 auto; }

    @media (max-width: 991px) {
        .kcart-summary { position: static; margin-top: 20px; }
    }
    @media (max-width: 767px) {
        .kcart-page { padding: 18px 0 32px; }
        .kcart-title { font-size: 21px; }
        .kcart-list-head { display: none; }
        .kcart-item { grid-template-columns: minmax(0,1fr) auto; grid-template-areas: "product remove" "qty subtotal"; gap: 12px; padding: 16px; }
        .kcart-product { grid-area: product; }
        .kcart-remove { grid-area: remove; align-self: start; }
        .kcart-price { display: none; }
        .kcart-qty-cell { grid-area: qty; justify-content: flex-start; }
        .kcart-subtotal { grid-area: subtotal; align-self: center; }
        .kcart-thumb { flex-basis: 72px; width: 72px; height: 72px; }
        .kcart-unit-mobile { display: block; }
        .kcart-summary { padding: 18px; }
    }
</style>

@endpush 

@section('contents')

<div class="main-home-page kcart-page">
    <div class="container">
    	<div class="cart-page">
    		
    		 @if (session('info'))
            <div class="alert alert-danger alert-dismissable">
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                <strong>Oops! </strong> {{Session::get('info') }}.
            </div>
            @endif
    		
    		<div class="productList-table">

    		     @include(App\Models\General::first()->theme.'.carts.includes.cartItems')

    		</div>
    		
    	</div>
    </div>
</div>

@endsection 

@push('js') 

<script>
    $(document).ready(function(){
        
            $(document).on('change','.cartQtyChange',function(){

                  var url = $(this).data('url');
                  var qty = $(this).val();
                  var Dcharge =parseInt($('.cartDeliveryCharge').text());

                  if (isNaN(Dcharge)){
                    Dcharge =0;
                  }
                
                if(qty==''){
                    qty=1;
                }

                
                $.ajax({
                  url: url,
                  type: 'GET',
                  dataType: 'json',
                  cache: false,
                  data: {'qty':qty},
                })
                .done(function(data) {

                    $(".productList-table").empty().append(data.cartItems);
                    $(".HeaderCartItems").empty().append(data.HeadercartItems);
                    $(".HeaderCartItems2").empty().append(data.HeadercartItems2);
                })
                .fail(function() {
                  // alert("error");
                });


            });
    });
</script>

@endpush