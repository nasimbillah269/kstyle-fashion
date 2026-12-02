@extends(general()->theme.'.layouts.app') @section('title')
<title>{{$category->name}} - {{general()->title}}</title>
@endsection @section('SEO')
        <meta name="description" content="{!!general()->meta_description!!}" />
        <meta name="keywords" content="{{$category->name.' '.general()->meta_keyword}}" />
        <meta property="og:title" content="{{$category->name}}" />
        <meta property="og:description" content="{!!$category->name.' '.general()->meta_description!!}" />
        <meta property="og:image" content="{{asset($category->image())}}" />
        <meta property="og:url" content="{{route('productCategory',$category->slug)}}" />
@endsection @push('css')

<style>
    .kf-page { padding: 24px 0 48px; }

    /* ---------- page heading ---------- */
    .kf-pagehead { display: flex; align-items: flex-end; justify-content: space-between; gap: 12px; margin-bottom: 18px; padding: 16px 20px; flex-wrap: wrap; background: #fff; border: 1px solid var(--ks-line, #E6EAF2); border-radius: 18px; box-shadow: 0 1px 2px rgba(11,28,61,.04); }
    .kf-head-right { display: flex; align-items: center; gap: 12px; }
    .kf-page .categoryProductGrid { margin-top: 0; padding-top: 0; }
    .kf-crumb { display: flex; gap: 8px; margin: 0 0 6px; padding: 0; list-style: none; font-size: 13px; color: var(--ks-muted, #6B7488); }
    .kf-crumb a { color: var(--ks-muted, #6B7488); }
    .kf-crumb a:hover { color: var(--ks-blue, #1E7BE8); text-decoration: none; }
    .kf-crumb li + li::before { content: "\f105"; font-family: FontAwesome; margin-right: 8px; opacity: .6; }
    .kf-h1 { margin: 0; font-size: 28px; font-weight: 700; color: var(--ks-navy, #0B1C3D); }
    .kf-total { font-size: 14px; color: var(--ks-muted, #6B7488); }
    .kf-total b { color: var(--ks-navy, #0B1C3D); }
    .kf-mobile-btn { display: none; align-items: center; gap: 8px; height: 42px; padding: 0 18px; border: 1.5px solid var(--ks-line, #E6EAF2); border-radius: 999px; background: #fff; color: var(--ks-navy, #0B1C3D); font-weight: 600; font-size: 14px; }

    /* ---------- filter panel ---------- */
    .kf-page .categoryFillterSidebar.kf-sticky { position: sticky; top: 124px; margin: 0; padding: 0; height: auto; background: transparent; border: 0; border-radius: 0; box-shadow: none; }
    .kf-panel { margin: 0; padding: 0; background: #fff; border: 1px solid var(--ks-line, #E6EAF2); border-radius: 18px; box-shadow: 0 1px 2px rgba(11,28,61,.04), 0 8px 24px -12px rgba(11,28,61,.12); overflow: hidden; }
    .kf-head { display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; background: var(--ks-navy, #0B1C3D); }
    .kf-head-title { display: flex; align-items: center; gap: 10px; color: #fff; font-family: var(--ks-font-head, 'Poppins', sans-serif); font-size: 15px; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; }
    .kf-head-title i { color: #7DB4F5; }
    .kf-reset { padding: 5px 12px; border: 1px solid rgba(255,255,255,.25); border-radius: 999px; background: transparent; color: #fff; font-size: 12px; font-weight: 600; cursor: pointer; transition: background .2s; }
    .kf-reset:hover { background: rgba(255,255,255,.12); }

    .kf-block { padding: 20px; border-bottom: 1px solid var(--ks-line, #E6EAF2); }
    .kf-block.mb-0 { border-bottom: 0; }
    .kf-title { margin-bottom: 14px; font-size: 12px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--ks-muted, #6B7488); }

    /* categories */
    .kf-cats { list-style: none; margin: 0; padding: 0; max-height: 236px; overflow-y: auto; scrollbar-width: thin; }
    .kf-cats a { display: flex; align-items: center; justify-content: space-between; padding: 9px 12px; border-radius: 10px; color: var(--ks-ink, #1B2433); font-size: 14px; font-weight: 500; transition: background .2s, color .2s; }
    .kf-cats a i { color: #B3BCCB; transition: transform .2s, color .2s; }
    .kf-cats a:hover { background: var(--ks-surface, #F5F7FB); color: var(--ks-blue, #1E7BE8); text-decoration: none; }
    .kf-cats a:hover i { transform: translateX(3px); color: var(--ks-blue, #1E7BE8); }
    .kf-cats a.active { background: var(--ks-blue-soft, #E8F1FD); color: var(--ks-blue, #1E7BE8); font-weight: 600; }
    .kf-cats a.active i { color: var(--ks-blue, #1E7BE8); }

    /* sort options */
    .kf-options { display: flex; flex-direction: column; gap: 8px; }
    .kf-option { position: relative; margin: 0; cursor: pointer; }
    .kf-option input, .kf-chip input { position: absolute; opacity: 0; pointer-events: none; }
    .kf-option-box { display: flex; align-items: center; gap: 12px; padding: 11px 14px; border: 1.5px solid var(--ks-line, #E6EAF2); border-radius: 12px; font-size: 14px; font-weight: 500; color: var(--ks-ink, #1B2433); transition: all .2s; }
    .kf-option-box > i { width: 16px; text-align: center; color: var(--ks-muted, #6B7488); }
    .kf-option-box > span:not(.kf-radio) { flex: 1; }
    .kf-radio { width: 18px; height: 18px; flex: 0 0 18px; border-radius: 50%; border: 2px solid #C5CCDA; transition: all .2s; }
    .kf-option:hover .kf-option-box { border-color: #B8C7E0; }
    .kf-option input:checked + .kf-option-box { border-color: var(--ks-blue, #1E7BE8); background: var(--ks-blue-soft, #E8F1FD); color: var(--ks-navy, #0B1C3D); font-weight: 600; }
    .kf-option input:checked + .kf-option-box > i { color: var(--ks-blue, #1E7BE8); }
    .kf-option input:checked + .kf-option-box .kf-radio { border-color: var(--ks-blue, #1E7BE8); background: var(--ks-blue, #1E7BE8); box-shadow: inset 0 0 0 3px #fff; }
    .kf-option input:focus-visible + .kf-option-box, .kf-chip input:focus-visible + span { box-shadow: 0 0 0 3px rgba(30,123,232,.25); }

    /* price slider */
    .priceFilter .slider-container { position: relative; height: 6px; margin: 10px 9px 0; }
    .priceFilter .track { position: absolute; inset: 0; background: #E3E8F0; border-radius: 6px; }
    .priceFilter .range { position: absolute; top: 0; height: 6px; background: linear-gradient(90deg, var(--ks-navy, #0B1C3D), var(--ks-blue, #1E7BE8)); border-radius: 6px; }
    .priceFilter .slider input[type=range] { position: absolute; left: -9px; top: -6px; width: calc(100% + 18px); height: 18px; margin: 0; background: none; pointer-events: none; -webkit-appearance: none; appearance: none; }
    .priceFilter .slider input[type=range]::-webkit-slider-runnable-track { background: none; border: 0; }
    .priceFilter .slider input[type=range]::-webkit-slider-thumb { pointer-events: auto; -webkit-appearance: none; width: 20px; height: 20px; border-radius: 50%; background: #fff; border: 5px solid var(--ks-blue, #1E7BE8); box-shadow: 0 2px 8px rgba(11,28,61,.25); cursor: grab; transition: transform .15s; }
    .priceFilter .slider input[type=range]::-webkit-slider-thumb:active { cursor: grabbing; transform: scale(1.15); }
    .priceFilter .slider input[type=range]::-moz-range-track { background: none; border: 0; }
    .priceFilter .slider input[type=range]::-moz-range-thumb { pointer-events: auto; width: 12px; height: 12px; border-radius: 50%; background: #fff; border: 5px solid var(--ks-blue, #1E7BE8); box-shadow: 0 2px 8px rgba(11,28,61,.25); cursor: grab; }
    .kf-price-boxes { display: flex; align-items: center; gap: 10px; margin-top: 24px; }
    .kf-price-box { flex: 1; padding: 8px 12px; border: 1px solid var(--ks-line, #E6EAF2); border-radius: 10px; background: var(--ks-surface, #F5F7FB); }
    .kf-price-box small { display: block; font-size: 11px; font-weight: 600; letter-spacing: .05em; text-transform: uppercase; color: var(--ks-muted, #6B7488); }
    .kf-price-box span { font-size: 15px; font-weight: 700; color: var(--ks-navy, #0B1C3D); }
    .kf-dash { width: 10px; height: 2px; background: #C5CCDA; border-radius: 2px; }

    /* offer chips */
    .kf-chips { display: flex; flex-wrap: wrap; gap: 8px; }
    .kf-chip { margin: 0; cursor: pointer; position: relative; }
    .kf-chip span { display: inline-flex; align-items: center; gap: 7px; padding: 9px 16px; border: 1.5px solid var(--ks-line, #E6EAF2); border-radius: 999px; font-size: 14px; font-weight: 500; color: var(--ks-ink, #1B2433); transition: all .2s; }
    .kf-chip span i { color: var(--ks-muted, #6B7488); }
    .kf-chip:hover span { border-color: #B8C7E0; }
    .kf-chip input:checked + span { background: var(--ks-navy, #0B1C3D); border-color: var(--ks-navy, #0B1C3D); color: #fff; }
    .kf-chip input:checked + span i { color: #F5A524; }

    /* results loading state */
    .products-load { transition: opacity .2s; }
    .products-load.loading { opacity: .45; pointer-events: none; }
    .kf-noresult { width: 100%; padding: 48px 16px; text-align: center; color: var(--ks-muted, #6B7488); }

    /* mobile modal */
    #filterModal .modal-dialog { max-width: 380px; }
    #filterModal .modal-content { border: 0; border-radius: 18px; overflow: hidden; }
    #filterModal .modal-body { padding: 0; }
    #filterModal .kf-panel { border: 0; border-radius: 0; box-shadow: none; }
    #filterModal .kf-close { margin-left: 10px; border: 0; background: transparent; color: #fff; font-size: 24px; line-height: 1; opacity: .85; }
    .kf-apply { display: block; width: calc(100% - 40px); height: 48px; margin: 0 20px 20px; border: 0; border-radius: 12px; background: var(--ks-blue, #1E7BE8); color: #fff; font-weight: 600; }

    @media (max-width: 767px) {
        .kf-page { padding-top: 14px; }
        .kf-h1 { font-size: 22px; }
        .kf-pagehead { padding: 14px 16px; }
        .kf-mobile-btn { display: inline-flex; }
        .categoryFillterSidebar { display: none; }
    }
</style>

@endpush

@section('contents')

<div class="categoryPage kf-page">
    <div class="container">

        <!-- Mobile filter modal -->
        <div class="modal fade" id="filterModal" tabindex="-1" role="dialog" aria-label="Product filters">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        @include(general()->theme.'.products.includes.categoryFilter', ['kf' => 'm'])
                        <button type="button" class="kf-apply" data-dismiss="modal">Show results</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-lg-3">
                <div class="categoryFillterSidebar kf-sticky">
                    @include(general()->theme.'.products.includes.categoryFilter', ['kf' => 'd'])
                </div>
            </div>
            <div class="col-md-8 col-lg-9">
                <div class="product-grids categoryProductGrid">
                    <div class="kf-pagehead">
                        <div>
                            <ul class="kf-crumb">
                                <li><a href="{{ route('index') }}">Home</a></li>
                                <li>{{ $category->name }}</li>
                            </ul>
                            <h1 class="kf-h1">{{ $category->name }}</h1>
                        </div>
                        <div class="kf-head-right">
                            <span class="kf-total"><b class="totalCount">{{ $products->total() }}</b> products found</span>
                            <button type="button" class="kf-mobile-btn" data-toggle="modal" data-target="#filterModal">
                                <i class="fa fa-sliders"></i> Filters
                            </button>
                        </div>
                    </div>
                    <div class="row productRow products-load">
                        @foreach($products as $product)
                            <div class="col-lg-4 col-6">
                                @include(general()->theme.'.products.includes.productCard1')
                            </div>
                        @endforeach
                    </div>
                    <div>
                        <span style="display: block;text-align: center;"><img class="loadMoreProduct" data-page="{{$products->lastPage()}}" src="{{asset('medies/loading.gif')}}" alt=""></span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection @push('js')
<script>

        $(window).on("load", function () {
            $(".skeleton").fadeOut(500);
        });

    $(function () {

        // Close button inside the modal header
        $('#filterModal .kf-head').append('<button type="button" class="kf-close" data-dismiss="modal" aria-label="Close">&times;</button>');

        // Both panels (desktop + modal) are separate forms; read from the first, keep them in sync.
        const $forms = $('.kf-form');

        function getFilters(page = 1) {
            const $f = $forms.first();
            return {
                short_by: $f.find('input[name="short_by"]:checked').val() || 'all',
                min_price: $f.find('.minRange').val() || 0,
                max_price: $f.find('.maxRange').val() || '',
                offer: $f.find('input[name="offer"]:checked').val() || '',
                page: page
            };
        }

        function syncFrom($src) {
            const sort = $src.find('input[name="short_by"]:checked').val();
            const offer = $src.find('input[name="offer"]:checked').val();
            const min = $src.find('.minRange').val();
            const max = $src.find('.maxRange').val();
            $forms.not($src).each(function () {
                const $f = $(this);
                $f.find('input[name="short_by"]').prop('checked', false).filter('[value="' + sort + '"]').prop('checked', true);
                $f.find('input[name="offer"]').prop('checked', false).filter('[value="' + offer + '"]').prop('checked', true);
                $f.find('.minRange').val(min);
                $f.find('.maxRange').val(max);
                $f.find('.priceFilter').trigger('kf:update');
            });
        }

        let page        = 1;
        let loading     = false;
        const $loader   = $('.loadMoreProduct');
        const baseUrl   = "{{ route('productCategory',$category->slug) }}";

        function applyFilter() {
            page = 1;
            loading = false;

            $.ajax({
                url: baseUrl,
                type: 'GET',
                data: getFilters(page),
                beforeSend: function () {
                    $('.products-load').addClass('loading');
                },
                success: function (res) {
                    $('.products-load').html(res.total > 0 ? res.html : '<div class="kf-noresult"><i class="fa fa-search" style="font-size:28px;display:block;margin-bottom:10px;"></i>No products match these filters.</div>');
                    $loader.attr('data-page', res.page_total).data('page', res.page_total).toggle(!!res.hasMore);
                    $('.totalCount').text(res.total);
                    $(window).off('scroll.loadMore').on('scroll.loadMore', scrollHandler);
                    lazyLoadImages('.lazy', 'skeleton');
                    $('.skeleton').fadeOut(500);
                },
                complete: function () {
                    $('.products-load').removeClass('loading');
                },
                error: function (err) {
                    console.error(err);
                }
            });
        }

        // Price slider
        $('.priceFilter').each(function () {
            const $container = $(this);
            const $minRange = $container.find('.minRange');
            const $maxRange = $container.find('.maxRange');
            const $minValue = $container.find('.minValue');
            const $maxValue = $container.find('.maxValue');

            function updateRange(e) {
                let min = parseInt($minRange.val(), 10) || 0;
                let max = parseInt($maxRange.val(), 10) || 0;

                if (min > max) {
                    if (e && $(e.target).hasClass('minRange')) { $minRange.val(max); min = max; }
                    else { $maxRange.val(min); max = min; }
                }

                $minValue.text('৳ ' + min.toLocaleString());
                $maxValue.text('৳ ' + max.toLocaleString());

                const maxAttr = parseInt($maxRange.attr('max'), 10) || 1;
                const pMin = (min / maxAttr) * 100;
                const pMax = (max / maxAttr) * 100;
                $container.find('.range').css({ left: pMin + '%', width: (pMax - pMin) + '%' });
                // keep the min thumb reachable when both thumbs sit at the right end
                $minRange.css('z-index', min >= maxAttr - 1 ? 3 : 1);
                $maxRange.css('z-index', 2);
            }

            $minRange.add($maxRange).on('input', updateRange);
            $container.on('kf:update', function () { updateRange(); });
            updateRange();
        });

        // Reset
        $(document).on('click', '.kf-reset', function () {
            $forms.each(function () {
                const $f = $(this);
                $f.find('input[name="short_by"][value="all"]').prop('checked', true);
                $f.find('input[name="offer"]').prop('checked', false);
                $f.find('.minRange').val(0);
                $f.find('.maxRange').val($f.find('.maxRange').attr('max'));
                $f.find('.priceFilter').trigger('kf:update');
            });
            applyFilter();
        });

        // Infinite scroll
        function isLoaderVisible() {
            if (!$loader.is(':visible')) return false;
            const loaderTop = $loader.offset().top;
            const viewBottom = $(window).scrollTop() + $(window).height();
            return loaderTop < viewBottom;
        }

        function loadMore() {
            const totalPage = parseInt($loader.data('page'), 10);
            if (loading || page >= totalPage) { $loader.hide(); return; }

            loading = true;
            page++;

            $.ajax({
                url: baseUrl,
                type: 'GET',
                data: getFilters(page),
                success: function (res) {
                    $('.products-load').append(res.html);
                    if (res.page_total) $loader.attr('data-page', res.page_total).data('page', res.page_total);
                    if (page >= parseInt($loader.data('page'), 10) || !res.hasMore) {
                        $loader.hide();
                        $(window).off('scroll.loadMore');
                    }
                    loading = false;
                    lazyLoadImages('.lazy', 'skeleton');
                    $('.skeleton').fadeOut(300);
                },
                error: function () {
                    loading = false;
                }
            });
        }

        function scrollHandler() {
            if (isLoaderVisible()) loadMore();
        }

        $(window).on('scroll.loadMore', scrollHandler);
        if (isLoaderVisible()) loadMore();

        // Filter changes
        $(document).on('change', '.kf-form input[name="short_by"], .kf-form input[name="offer"], .kf-form .minRange, .kf-form .maxRange', function () {
            syncFrom($(this).closest('.kf-form'));
            applyFilter();
        });

    });

</script>
@endpush
