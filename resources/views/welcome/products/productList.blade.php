@extends(general()->theme.'.layouts.app') @section('title')
<title>{{ $listTitle }} - {{general()->title}}</title>
@endsection @section('SEO')
<meta name="description" content="{{ $listSubtitle }} - {{ general()->title }}" />
<meta name="keywords" content="{{ $listTitle }} {{general()->meta_keyword}}" />
<meta property="og:title" content="{{ $listTitle }} - {{ general()->title }}" />
<meta property="og:description" content="{{ $listSubtitle }}" />
<meta property="og:url" content="{{ $listUrl }}" />
@endsection

@push('css')
<style>
    .kpl-page { padding: 24px 0 56px; }
    .kpl-hero { position: relative; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 22px; padding: 26px 28px; border-radius: 18px; overflow: hidden; background: linear-gradient(120deg, var(--ks-navy, #0B1C3D) 0%, #13294F 60%, var(--ks-blue, #1E7BE8) 140%); color: #fff; }
    .kpl-hero::after { content: ""; position: absolute; right: -60px; top: -60px; width: 220px; height: 220px; border-radius: 50%; background: rgba(255,255,255,.06); }
    .kpl-hero-left { position: relative; z-index: 1; display: flex; align-items: center; gap: 16px; }
    .kpl-hero-ico { width: 54px; height: 54px; flex: 0 0 54px; display: flex; align-items: center; justify-content: center; border-radius: 14px; background: rgba(255,255,255,.12); color: #fff; font-size: 22px; }
    .kpl-crumb { display: flex; gap: 8px; margin: 0 0 4px; padding: 0; list-style: none; font-size: 13px; color: rgba(255,255,255,.7); }
    .kpl-crumb a { color: rgba(255,255,255,.7); }
    .kpl-crumb a:hover { color: #fff; text-decoration: none; }
    .kpl-crumb li + li::before { content: "\f105"; font-family: FontAwesome; margin-right: 8px; opacity: .6; }
    .kpl-h1 { margin: 0; font-size: 28px; font-weight: 700; color: #fff; }
    .kpl-sub { margin: 4px 0 0; font-size: 14px; color: rgba(255,255,255,.78); }
    .kpl-count { position: relative; z-index: 1; padding: 8px 16px; border-radius: 999px; background: rgba(255,255,255,.12); font-size: 14px; font-weight: 600; white-space: nowrap; }

    .kpl-tabs { display: flex; gap: 8px; margin-bottom: 20px; }
    .kpl-tab { display: inline-flex; align-items: center; gap: 8px; height: 40px; padding: 0 18px; border: 1.5px solid var(--ks-line, #E6EAF2); border-radius: 999px; background: #fff; color: var(--ks-ink, #1B2433); font-size: 14px; font-weight: 600; transition: all .2s; }
    .kpl-tab:hover { border-color: var(--ks-navy, #0B1C3D); color: var(--ks-navy, #0B1C3D); text-decoration: none; }
    .kpl-tab.active { background: var(--ks-navy, #0B1C3D); border-color: var(--ks-navy, #0B1C3D); color: #fff; }
    .kpl-tab.active i { color: #F5A524; }

    .kpl-empty { max-width: 460px; margin: 30px auto; padding: 44px 24px; text-align: center; background: #fff; border: 1px solid var(--ks-line, #E6EAF2); border-radius: 18px; }
    .kpl-empty-ico { width: 80px; height: 80px; margin: 0 auto 16px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: var(--ks-blue-soft, #E8F1FD); color: var(--ks-blue, #1E7BE8); font-size: 32px; }
    .kpl-empty h2 { font-size: 20px; font-weight: 700; color: var(--ks-navy, #0B1C3D); margin-bottom: 6px; }
    .kpl-empty p { color: var(--ks-muted, #6B7488); margin-bottom: 20px; }
    .kpl-empty a { display: inline-flex; align-items: center; gap: 8px; height: 46px; padding: 0 24px; border-radius: 12px; background: var(--ks-navy, #0B1C3D); color: #fff; font-weight: 600; }
    .kpl-empty a:hover { background: var(--ks-blue, #1E7BE8); color: #fff; text-decoration: none; }

    .kpl-pagination { display: flex; justify-content: center; margin-top: 28px; }

    @media (max-width: 575px) {
        .kpl-hero { padding: 18px; }
        .kpl-h1 { font-size: 22px; }
        .kpl-hero-ico { width: 44px; height: 44px; flex-basis: 44px; font-size: 18px; }
    }
</style>
@endpush

@section('contents')
<div class="kpl-page">
    <div class="container">

        <div class="kpl-hero">
            <div class="kpl-hero-left">
                <span class="kpl-hero-ico"><i class="fa {{ $listIcon }}"></i></span>
                <div>
                    <ul class="kpl-crumb">
                        <li><a href="{{ route('index') }}">Home</a></li>
                        <li>{{ $listTitle }}</li>
                    </ul>
                    <h1 class="kpl-h1">{{ $listTitleBn }}</h1>
                    <p class="kpl-sub">{{ $listSubtitle }}</p>
                </div>
            </div>
            <span class="kpl-count">{{ $products->total() }} products</span>
        </div>

        <div class="kpl-tabs">
            <a href="{{ route('shopProducts') }}" class="kpl-tab {{ empty($isOffer) ? 'active' : '' }}"><i class="fa fa-shopping-bag"></i> সব প্রোডাক্ট</a>
            <a href="{{ route('offerProducts') }}" class="kpl-tab {{ !empty($isOffer) ? 'active' : '' }}"><i class="fa fa-tags"></i> অফার</a>
        </div>

        @if($products->count())
        <div class="row productRow">
            @foreach($products as $product)
            <div class="col-lg-3 col-md-4 col-6">
                @include(general()->theme.'.products.includes.productCard1')
            </div>
            @endforeach
        </div>

        @if($products->hasPages())
        <div class="kpl-pagination">
            {{ $products->links('pagination') }}
        </div>
        @endif

        @else
        <div class="kpl-empty">
            <div class="kpl-empty-ico"><i class="fa {{ !empty($isOffer) ? 'fa-tags' : 'fa-shopping-bag' }}"></i></div>
            @if(!empty($isOffer))
            <h2>এই মুহূর্তে কোনো অফার নেই</h2>
            <p>শীঘ্রই নতুন অফার আসছে। ততক্ষণ আমাদের সব প্রোডাক্ট দেখুন।</p>
            <a href="{{ route('shopProducts') }}"><i class="fa fa-shopping-bag"></i> সব প্রোডাক্ট দেখুন</a>
            @else
            <h2>কোনো প্রোডাক্ট পাওয়া যায়নি</h2>
            <p>শীঘ্রই নতুন প্রোডাক্ট যোগ হবে।</p>
            <a href="{{ route('index') }}"><i class="fa fa-home"></i> হোমে ফিরে যান</a>
            @endif
        </div>
        @endif

    </div>
</div>
@endsection

@push('js')
<script>
    $(function () {
        if (typeof lazyLoadImages === 'function') lazyLoadImages('.lazy', 'skeleton');
        $(window).on('load', function () { $('.skeleton').fadeOut(500); });
    });
</script>
@endpush
