@php
    $search = $search ?? '';
    $total = $total ?? $products->count();
    // Highlight the typed text inside an already-escaped product name.
    $kssMark = function ($text) use ($search) {
        $safe = e($text);
        if (trim($search) === '') return $safe;
        return preg_replace('/' . preg_quote(e(trim($search)), '/') . '/iu', '<mark>$0</mark>', $safe);
    };
@endphp
<div class="SearchResult kss">
    @if($products->count())
    <div class="kss-head">
        <span><i class="fa fa-search"></i> Products</span>
        <span class="kss-count">{{ $total }} found</span>
    </div>
    <ul class="kss-list">
        @foreach($products as $product)
        @php
            $hasDiscount = $product->regular_price > $product->final_price;
            $off = $hasDiscount && $product->regular_price > 0 ? round(($product->regular_price - $product->final_price) / $product->regular_price * 100) : 0;
            $inStock = $product->stock_status && ($product->quantity === null || $product->quantity > 0);
            $ctg = $product->productCategories->first();
        @endphp
        <li>
            <a href="{{ route('productView', $product->slug ?: Str::slug($product->name)) }}" class="kss-item">
                <span class="kss-thumb">
                    <img src="{{ asset($product->image()) }}" alt="{{ $product->name }}" loading="lazy" />
                    @if($off > 0)<span class="kss-off">-{{ $off }}%</span>@endif
                </span>
                <span class="kss-info">
                    @if($ctg)<span class="kss-ctg">{{ $ctg->name }}</span>@endif
                    <span class="kss-name">{!! $kssMark(Str::limit($product->name, 60)) !!}</span>
                    <span class="kss-price">
                        <strong>{{ priceFullFormat($product->final_price) }}</strong>
                        @if($hasDiscount)<del>{{ priceFullFormat($product->regular_price) }}</del>@endif
                        <span class="kss-stock {{ $inStock ? 'in' : 'out' }}">{{ $inStock ? 'In stock' : 'Out of stock' }}</span>
                    </span>
                </span>
                <i class="fa fa-angle-right kss-arrow"></i>
            </a>
        </li>
        @endforeach
    </ul>
    <a href="{{ route('productSearch', ['search' => $search]) }}" class="kss-all">
        See all {{ $total }} result{{ $total == 1 ? '' : 's' }} for <b>“{{ Str::limit($search, 30) }}”</b> <i class="fa fa-arrow-right"></i>
    </a>
    @else
    <div class="kss-empty">
        <span class="kss-empty-ico"><i class="fa fa-search"></i></span>
        <strong>No products found</strong>
        <p>We couldn't find anything for "{{ Str::limit($search, 30) }}". Try a different word, like "jeans" or "pants".</p>
    </div>
    @endif
</div>
