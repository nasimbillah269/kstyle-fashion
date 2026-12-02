@extends(general()->theme.'.layouts.app') @section('title')
<title>{{ $page->name }} | {{general()->title}}</title>
@endsection @section('SEO')
<meta name="title" property="og:title" content="{{$page->seo_title?:$page->name.' | '.general()->title}}" />
<meta name="description" property="og:description" content="{!!$page->seo_desc?:general()->meta_description!!}" />
<meta name="keywords" content="{{$page->seo_keyword?:general()->meta_keyword}}" />
<meta name="image" property="og:image" content="{{asset($page->image())}}" />
<meta name="url" property="og:url" content="{{route('pageView',$page->slug?:'no-title')}}" />
<link rel="canonical" href="{{route('pageView',$page->slug?:'no-title')}}" />
@endsection

@php
    // Help & information pages shown in the sidebar, in display order.
    $kpMeta = [
        2819 => ['icon' => 'fa-info-circle',   'sub' => 'Get to know the people and the promise behind Kstyle Fashion.'],
        2818 => ['icon' => 'fa-truck',         'sub' => 'How we process, ship and deliver your orders across Bangladesh.'],
        41   => ['icon' => 'fa-refresh',       'sub' => 'Everything you need to know about returns, refunds and replacements.'],
        1    => ['icon' => 'fa-shield',        'sub' => 'How we collect, use and protect your personal information.'],
        17   => ['icon' => 'fa-file-lines',   'sub' => 'The terms that apply when you use our website and shop with us.'],
    ];
    $kpLinks = App\Models\Post::whereIn('id', array_keys($kpMeta))->where('status', 'active')->get(['id', 'name', 'slug'])
        ->sortBy(fn ($p) => array_search($p->id, array_keys($kpMeta)));
    $kpCurrent = $kpMeta[$page->id] ?? ['icon' => 'fa-file-lines', 'sub' => null];
    $kpWhatsapp = general()->whatsapp_link ?? null;
@endphp

@push('css')
<style>
    .kp-page { background: #F6F8FC; padding-bottom: 60px; }

    /* hero */
    .kp-hero { position: relative; overflow: hidden; padding: 46px 0 86px; color: #fff; background: radial-gradient(110% 130% at 100% 0%, #2A63C9 0%, rgba(42,99,201,0) 55%), linear-gradient(120deg, var(--ks-navy, #0B1C3D) 0%, #1A3263 100%); }
    .kp-hero.has-banner { background-size: cover; background-position: center; }
    .kp-hero.has-banner::before { content: ""; position: absolute; inset: 0; background: linear-gradient(120deg, rgba(11,28,61,.92), rgba(26,50,99,.78)); }
    .kp-hero::after { content: ""; position: absolute; right: -80px; bottom: -120px; width: 320px; height: 320px; border-radius: 50%; background: rgba(255,255,255,.05); }
    .kp-hero .container { position: relative; z-index: 1; }
    .kp-crumb { display: flex; flex-wrap: wrap; gap: 8px; margin: 0 0 14px; padding: 0; list-style: none; font-size: 13px; color: rgba(255,255,255,.65); }
    .kp-crumb a { color: rgba(255,255,255,.75); }
    .kp-crumb a:hover { color: #fff; text-decoration: none; }
    .kp-crumb li + li::before { content: "\f105"; font-family: FontAwesome; margin-right: 8px; opacity: .6; }
    .kp-hero-row { display: flex; align-items: center; gap: 18px; }
    .kp-hero-ico { width: 60px; height: 60px; flex: 0 0 60px; display: flex; align-items: center; justify-content: center; border-radius: 16px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.18); font-size: 24px; }
    .kp-hero h1 { margin: 0; font-size: 34px; font-weight: 700; color: #fff; letter-spacing: -.01em; }
    .kp-hero p { margin: 6px 0 0; max-width: 620px; font-size: 15px; color: rgba(255,255,255,.78); }

    /* layout */
    .kp-body { margin-top: -54px; position: relative; z-index: 2; }
    .kp-card { background: #fff; border: 1px solid var(--ks-line, #E6EAF2); border-radius: 18px; box-shadow: 0 10px 30px rgba(11,28,61,.06); }
    .kp-main { padding: 36px 40px; }
    .kp-updated { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 22px; padding: 6px 12px; border-radius: 999px; background: var(--ks-blue-soft, #E8F1FD); color: var(--ks-blue, #1E7BE8); font-size: 12.5px; font-weight: 600; }

    /* typography for admin-authored content */
    .kp-content { color: #3A4458; font-size: 15.5px; line-height: 1.8; word-wrap: break-word; }
    .kp-content > *:first-child { margin-top: 0; }
    .kp-content p { margin: 0 0 14px; }
    .kp-content .kp-lead { font-size: 17px; color: var(--ks-ink, #1B2433); }
    .kp-content h1, .kp-content h2 { position: relative; margin: 34px 0 14px; padding-left: 14px; font-size: 21px; font-weight: 700; line-height: 1.35; color: var(--ks-navy, #0B1C3D) !important; }
    .kp-content h1::before, .kp-content h2::before { content: ""; position: absolute; left: 0; top: 4px; bottom: 4px; width: 4px; border-radius: 4px; background: var(--ks-blue, #1E7BE8); }
    .kp-content h3, .kp-content h4, .kp-content h5, .kp-content h6 { margin: 22px 0 8px; font-size: 17px; font-weight: 700; color: var(--ks-navy, #0B1C3D) !important; }
    .kp-content strong, .kp-content b { color: var(--ks-ink, #1B2433); font-weight: 600; }
    .kp-content a { color: var(--ks-blue, #1E7BE8); font-weight: 500; }
    .kp-content ul, .kp-content ol { margin: 0 0 18px; padding: 0; list-style: none; }
    .kp-content ul li, .kp-content ol li { position: relative; margin-bottom: 10px; padding-left: 30px; }
    .kp-content ul li::before { content: "\f00c"; font-family: FontAwesome; position: absolute; left: 0; top: 3px; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: var(--ks-blue-soft, #E8F1FD); color: var(--ks-blue, #1E7BE8); font-size: 10px; line-height: 1; }
    .kp-content ol { counter-reset: kp; }
    .kp-content ol li { counter-increment: kp; }
    .kp-content ol li::before { content: counter(kp); position: absolute; left: 0; top: 3px; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: var(--ks-navy, #0B1C3D); color: #fff; font-size: 11px; font-weight: 700; line-height: 1; }
    .kp-content hr { margin: 26px 0; border: 0; border-top: 1px dashed var(--ks-line, #E6EAF2); }
    .kp-content img { max-width: 100%; height: auto; border-radius: 12px; }
    .kp-content table { width: 100%; margin-bottom: 18px; border-collapse: collapse; }
    .kp-content table td, .kp-content table th { padding: 10px 12px; border: 1px solid var(--ks-line, #E6EAF2); }
    .kp-content .kp-note { margin: 22px 0; padding: 16px 18px; border-radius: 14px; background: #F6F8FC; border-left: 4px solid var(--ks-blue, #1E7BE8); color: var(--ks-ink, #1B2433); }
    .kp-content ul.kp-contact { margin-top: 8px; padding: 18px 20px; border-radius: 14px; background: #F6F8FC; border: 1px solid var(--ks-line, #E6EAF2); }
    .kp-content ul.kp-contact li { padding-left: 0; margin-bottom: 6px; }
    .kp-content ul.kp-contact li:last-child { margin-bottom: 0; }
    .kp-content ul.kp-contact li::before { display: none; }

    /* sidebar */
    .kp-side { position: sticky; top: 124px; }
    .kp-side-box { padding: 20px; margin-bottom: 18px; }
    .kp-side-title { margin: 0 0 12px; font-size: 13px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--ks-muted, #6B7488); }
    .kp-nav { margin: 0; padding: 0; list-style: none; }
    .kp-nav a { display: flex; align-items: center; gap: 12px; padding: 11px 12px; border-radius: 12px; color: var(--ks-ink, #1B2433); font-size: 14.5px; font-weight: 500; transition: background .2s, color .2s; }
    .kp-nav a i.kp-nav-ico { width: 34px; height: 34px; flex: 0 0 34px; display: flex; align-items: center; justify-content: center; border-radius: 10px; background: #F1F5FB; color: var(--ks-navy, #0B1C3D); font-size: 14px; transition: all .2s; }
    .kp-nav a .kp-nav-arrow { margin-left: auto; font-size: 13px; color: #B5BDCC; transition: transform .2s; }
    .kp-nav a:hover { background: #F6F8FC; color: var(--ks-navy, #0B1C3D); text-decoration: none; }
    .kp-nav a:hover .kp-nav-arrow { transform: translateX(3px); color: var(--ks-blue, #1E7BE8); }
    .kp-nav a.active { background: var(--ks-blue-soft, #E8F1FD); color: var(--ks-blue, #1E7BE8); font-weight: 600; }
    .kp-nav a.active i.kp-nav-ico { background: var(--ks-blue, #1E7BE8); color: #fff; }
    .kp-nav a.active .kp-nav-arrow { color: var(--ks-blue, #1E7BE8); }

    .kp-help { padding: 24px 22px; color: #fff; border: 0; background: linear-gradient(140deg, var(--ks-navy, #0B1C3D), #1A3263); }
    .kp-help-ico { width: 46px; height: 46px; display: flex; align-items: center; justify-content: center; margin-bottom: 14px; border-radius: 14px; background: rgba(255,255,255,.12); font-size: 20px; }
    .kp-help h3 { margin: 0 0 6px; font-size: 18px; font-weight: 700; color: #fff; }
    .kp-help p { margin: 0 0 16px; font-size: 13.5px; color: rgba(255,255,255,.75); }
    .kp-help a.kp-help-row { display: flex; align-items: center; gap: 10px; padding: 10px 12px; margin-bottom: 8px; border-radius: 12px; background: rgba(255,255,255,.08); color: #fff; font-size: 14px; word-break: break-all; transition: background .2s; }
    .kp-help a.kp-help-row:hover { background: rgba(255,255,255,.16); text-decoration: none; }
    .kp-help a.kp-help-row i { width: 18px; text-align: center; color: #F5A524; }
    .kp-help a.kp-help-wa { justify-content: center; margin: 14px 0 0; background: #25D366; font-weight: 600; }
    .kp-help a.kp-help-wa i { color: #fff; }
    .kp-help a.kp-help-wa:hover { background: #1EB857; }

    @media (max-width: 991px) {
        .kp-side { position: static; margin-top: 22px; }
    }
    @media (max-width: 767px) {
        .kp-hero { padding: 30px 0 70px; }
        .kp-hero h1 { font-size: 25px; }
        .kp-hero-ico { width: 48px; height: 48px; flex-basis: 48px; font-size: 19px; border-radius: 13px; }
        .kp-hero p { font-size: 14px; }
        .kp-main { padding: 24px 20px; }
        .kp-content { font-size: 15px; }
        .kp-content h1, .kp-content h2 { font-size: 19px; margin-top: 28px; }
    }
</style>
@endpush

@section('contents')
<div class="kp-page">
    <section class="kp-hero {{ $page->bannerFile ? 'has-banner' : '' }}" @if($page->bannerFile) style="background-image:url({{ asset($page->banner()) }});" @endif>
        <div class="container">
            <ul class="kp-crumb">
                <li><a href="{{ route('index') }}">Home</a></li>
                <li>{{ $page->name }}</li>
            </ul>
            <div class="kp-hero-row">
                <span class="kp-hero-ico"><i class="fa {{ $kpCurrent['icon'] }}"></i></span>
                <div>
                    <h1>{{ $page->name }}</h1>
                    @if($kpCurrent['sub'])<p>{{ $kpCurrent['sub'] }}</p>@endif
                </div>
            </div>
        </div>
    </section>

    <div class="container kp-body">
        <div class="row">
            <div class="col-lg-8">
                <article class="kp-card kp-main">
                    @if($page->updated_at)
                    <span class="kp-updated"><i class="fa fa-clock"></i> Last updated {{ $page->updated_at->format('d F Y') }}</span>
                    @endif
                    <div class="kp-content">
                        {!! $page->description !!}
                    </div>
                </article>
            </div>

            <div class="col-lg-4">
                <aside class="kp-side">
                    @if($kpLinks->count())
                    <div class="kp-card kp-side-box">
                        <h2 class="kp-side-title">Help &amp; Information</h2>
                        <ul class="kp-nav">
                            @foreach($kpLinks as $link)
                            <li>
                                <a href="{{ route('pageView', $link->slug) }}" class="{{ $link->id == $page->id ? 'active' : '' }}">
                                    <i class="fa {{ $kpMeta[$link->id]['icon'] }} kp-nav-ico"></i>
                                    <span>{{ $link->name }}</span>
                                    <i class="fa fa-angle-right kp-nav-arrow"></i>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="kp-card kp-help">
                        <span class="kp-help-ico"><i class="fa fa-headphones"></i></span>
                        <h3>Need help?</h3>
                        <p>Our support team is happy to answer any question about your order.</p>
                        @if(general()->mobile)
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', general()->mobile) }}" class="kp-help-row"><i class="fa fa-phone"></i> {{ general()->mobile }}</a>
                        @endif
                        @if(general()->email)
                        <a href="mailto:{{ general()->email }}" class="kp-help-row"><i class="fa fa-envelope"></i> {{ general()->email }}</a>
                        @endif
                        @if($kpWhatsapp)
                        <a href="{{ $kpWhatsapp }}" target="_blank" rel="noopener" class="kp-help-row kp-help-wa"><i class="fa fa-whatsapp"></i> Chat on WhatsApp</a>
                        @endif
                    </div>
                </aside>
            </div>
        </div>
    </div>
</div>
@endsection
