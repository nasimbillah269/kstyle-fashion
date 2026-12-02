{{-- Shared filter panel: used by the desktop sidebar and the mobile modal. $kf = unique id prefix --}}
@php $kfTop = (int) ceil($topPrice ?: 0); @endphp
<form class="kf-panel kf-form" onsubmit="return false;" autocomplete="off">
    <div class="kf-head">
        <span class="kf-head-title"><i class="fa fa-sliders"></i> Filters</span>
        <button type="button" class="kf-reset">Reset</button>
    </div>

    @if(menu('Home Category') && menu('Home Category')->subMenus->count())
    <div class="kf-block">
        <div class="kf-title">Categories</div>
        <ul class="kf-cats">
            @foreach(menu('Home Category')->subMenus as $menu)
            @php $kfActive = $menu->productCtglink && $menu->productCtglink->id == $category->id; @endphp
            <li>
                <a href="{{ asset($menu->munuLink()) }}" class="{{ $kfActive ? 'active' : '' }}">
                    <span>{{ $menu->munuName() }}</span>
                    <i class="fa fa-angle-right"></i>
                </a>
            </li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="kf-block">
        <div class="kf-title">Sort by</div>
        <div class="kf-options">
            @foreach(['all'=>['Newest first','fa-clock-o'],'low_to_high'=>['Price: Low to High','fa-sort-amount-asc'],'high_to_low'=>['Price: High to Low','fa-sort-amount-desc'],'best_selling'=>['Top Selling','fa-fire']] as $val=>$opt)
            <label class="kf-option" for="{{ $kf }}_sort_{{ $val }}">
                <input type="radio" value="{{ $val }}" name="short_by" id="{{ $kf }}_sort_{{ $val }}" {{ $val=='all' ? 'checked' : '' }}>
                <span class="kf-option-box">
                    <i class="fa {{ $opt[1] }}"></i>
                    <span>{{ $opt[0] }}</span>
                    <span class="kf-radio"></span>
                </span>
            </label>
            @endforeach
        </div>
    </div>

    <div class="kf-block priceFilter" data-top="{{ $kfTop }}">
        <div class="kf-title">Price range</div>
        <div class="slider-container">
            <div class="track"></div>
            <div class="range"></div>
            <div class="slider">
                <input type="range" min="0" max="{{ $kfTop }}" step="10" name="min_price" value="0" class="minRange" aria-label="Minimum price">
                <input type="range" min="0" max="{{ $kfTop }}" step="10" name="max_price" value="{{ $kfTop }}" class="maxRange" aria-label="Maximum price">
            </div>
        </div>
        <div class="kf-price-boxes">
            <div class="kf-price-box"><small>Min</small><span class="minValue">৳ 0</span></div>
            <span class="kf-dash"></span>
            <div class="kf-price-box"><small>Max</small><span class="maxValue">৳ {{ $kfTop }}</span></div>
        </div>
    </div>

    <div class="kf-block mb-0">
        <div class="kf-title">Offers</div>
        <div class="kf-chips">
            <label class="kf-chip" for="{{ $kf }}_offer_best">
                <input type="radio" value="best_sale" name="offer" id="{{ $kf }}_offer_best">
                <span><i class="fa fa-star"></i> Best Sale</span>
            </label>
            <label class="kf-chip" for="{{ $kf }}_offer_disc">
                <input type="radio" value="discount" name="offer" id="{{ $kf }}_offer_disc">
                <span><i class="fa fa-tag"></i> Discount</span>
            </label>
        </div>
    </div>
</form>
