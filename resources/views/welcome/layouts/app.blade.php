<!DOCTYPE html>
<html lang="en">
    <head>
        
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{csrf_token()}}" />
        @yield('title')
        <!-- Favicon -->
        <link rel="shortcut icon" type="image/x-icon" href="{{asset(general()->favicon())}}" />
        @yield('SEO')
        <meta name="theme-color" content="#0B1C3D" />
        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&family=Hind+Siliguri:wght@400;500;600&family=Oswald&display=swap" rel="stylesheet" />

        <!-- Bootstrap CS CDN -->
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
        <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

        <!-- Font Awesome CSS CDN-->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
        
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

        <!-- Slick Slider CSS CDN-->
        <link rel="stylesheet" type="text/css" href="{{asset('css/slick.css')}}" />
        <link rel="stylesheet" type="text/css" href="{{asset('css/slick-theme.css')}}" />
        
        <link rel="stylesheet" type="text/css" href="{{asset('css/jquery.fancybox.css')}}" />

        <!-- Matis Menus CSS -->
        <link rel="stylesheet" href="{{asset('css/metisMenu.css')}}" />

        <!-- Custom Css for this Design -->
        <link rel="stylesheet" href="{{asset('css/style-v4.3.css')}}" />
        <link rel="stylesheet" href="{{asset('css/coustome4.css')}}" />
        <!-- Kstyle brand theme (keep last) -->
        <link rel="stylesheet" href="{{asset('css/kstyle-theme.css')}}?v={{ @filemtime(public_path('css/kstyle-theme.css')) }}" />

        <!-- Jquery Script  CDN-->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        
        <style>
        
header.sticky-header.stick {
    position: relative;
}
            .main-container {
                min-height: 700px;
            }
            .whatsapp-fixed {
                position: fixed;
                bottom: 80px;
                right: 20px;
                width: 50px;
                height: 50px;
                background-color: #25D366;
                color: white;
                font-size: 24px;
                padding: 15px;
                border-radius: 50%;
                text-align: center;
                z-index: 1000;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
                text-decoration: none;
                transition: background-color 0.3s ease;
                    display: flex;
                    align-items: center;
                    justify-content: center;
            }
            .whatsapp-fixed i {
                color: #ffff;
                font-size: 30px;
            }
            .footer-widget p {
                font-size: 14px;
            }
            
            
            
            
            
            /* Floating WhatsApp Button */
.whatsapp-float {
    position: fixed;
    right: 20px;
    bottom: 20px;
    z-index: 9999;

    width: 60px;
    height: 60px;
    background: #25D366;
    color: #fff;
    border-radius: 50%;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 30px;
    text-decoration: none;

    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    animation: floatUpDown 2s infinite;
    overflow: visible;
}

/* WhatsApp icon hover */
.whatsapp-float:hover {
    transform: scale(1.1);
    background: #1ebe5d;
}

/* Animated Text */
.whatsapp-text {
    position: absolute;
    right: 70px;

    background: #0B1C3D;
    color: #fff;

    padding: 15px 25px;
    border-radius: 20px;

    font-size: 18px;
    font-weight: 500;

    white-space: nowrap;

    box-shadow: 0 5px 15px rgba(0,0,0,0.2);

    animation: textFadeMove 3s infinite;
}

/* Floating animation */
@keyframes floatUpDown {
    0% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0); }
}

/* Text animation (fade + slide) */
@keyframes textFadeMove {
    0% {
        opacity: 0;
        transform: translateX(20px);
    }
    20% {
        opacity: 1;
        transform: translateX(0);
    }
    80% {
        opacity: 1;
        transform: translateX(0);
    }
    100% {
        opacity: 0;
        transform: translateX(20px);
    }
}

            
            
            
            
            
            
            
            
            
            
            
            
            
            
            @media only screen and (max-width: 768px) {
                .breadcrumb-area h1 {
                    font-size: 20px;
                }
            }
        </style>
        @stack('css')
    </head>
    
    <body>
        
        
    @php($waNumber = preg_replace('/^0/', '880', preg_replace('/\D/', '', general()->mobile ?: '8801958602474')))
    <a href="https://wa.me/{{ $waNumber }}" class="whatsapp-float" target="_blank" rel="noopener">
    <i class="fa-brands fa-whatsapp"></i>
    <span class="whatsapp-text">Contact with us</span>
</a>
        
        
        <!-- WhatsApp Fixed Button -->
        <!--<a href="https://wa.me/88{{general()->mobile}}" class="whatsapp-fixed" target="_blank">-->
        <!--  <i class="fa-brands fa-whatsapp"></i>-->
        <!--</a>-->
                
        
        <!--Header Part Include Start-->
        @include(general()->theme.'.layouts.header')

        <!--Main Contant Section Start-->
        <div class="main-container">
        @yield('contents')
        </div>
        <!--Main Contant Section End-->
        
         <!--Footer Part Include Start-->
        @include(general()->theme.'.layouts.footer')
        
        

        <!-- Bootstrap Script  CDN-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

        <!-- Metis Menus Script -->
        <script src="{{asset('js/metisMenu.min.js')}}"></script>

        <!-- Sweet Alert CDN -->
        <script src="//cdn.jsdelivr.net/npm/sweetalert2@10"></script>

        <!-- Slick slider CDN -->
        <script type="text/javascript" src="{{asset('js/slick.min.js')}}"></script>

        <!--iconify Script CDN-->
        <script src="https://code.iconify.design/1/1.0.7/iconify.min.js"></script>

        <!-- Custom Script for this Design -->
        <script src="{{asset('js/myjquery.js')}}?v={{ @filemtime(public_path('js/myjquery.js')) }}"></script>
        
        
        
        
        <script>
          $(document).ready(function() {
            // Hide by default
            $(".siderBarCetgoryList").hide();
        
            // Toggle show/hide on click
            $(".sidebarCtg").click(function() {
              $(".siderBarCetgoryList").slideToggle(300);
            });
          });
        </script>
        

        <script>
        
        /*
         * Lazy image loader.
         * - Finds the image's skeleton whether it is a direct sibling (slider, category list)
         *   or a sibling of the image's link wrapper (product cards).
         * - Removes the skeleton on load AND on error, and also handles images that were
         *   already cached/complete, so a skeleton can never get stuck.
         * - Safe to call repeatedly (after AJAX loads): each image is bound only once.
         */
        var kLazyObserver = null;
        // Track per element (not via jQuery data/attributes) so slider clones are handled too.
        var kLazyBound = (typeof WeakSet !== 'undefined') ? new WeakSet() : null;
        var kLazyStarted = (typeof WeakSet !== 'undefined') ? new WeakSet() : null;
        var kLazySkeleton = (typeof WeakMap !== 'undefined') ? new WeakMap() : null;
        function kHas(set, el) { return set ? set.has(el) : !!el['__k' + (set === kLazyBound ? 'b' : 's')]; }
        function kAdd(set, el) { if (set) set.add(el); else el['__k' + (set === kLazyBound ? 'b' : 's')] = true; }

        function kFindSkeleton($img, skeletonClass) {
            var sel = '.' + skeletonClass;
            var $sk = $img.prevAll(sel).first();
            if (!$sk.length) $sk = $img.parent().prevAll(sel).first();
            if (!$sk.length) $sk = $img.parent().siblings(sel).first();
            return $sk;
        }

        function kRevealImage(img, skeletonClass) {
            var $img = $(img);
            if (kHas(kLazyStarted, img)) return;
            kAdd(kLazyStarted, img);

            var $sk = kFindSkeleton($img, skeletonClass);
            var done = function () {
                $img.css('opacity', '1');
                if ($sk.length) $sk.fadeOut(250, function () { $(this).remove(); });
            };

            $img.css('opacity', '0')
                .one('load', done)
                .one('error', function () {
                    var fallback = "{{ asset('medies/noimage.jpg') }}";
                    if (this.src.indexOf('noimage') === -1) { this.src = fallback; } else { done(); }
                });

            if (!$img.attr('src')) $img.attr('src', $img.data('src'));
            if (img.complete && img.naturalWidth > 0) done();   // already cached
        }

        function lazyLoadImages($selector, skeletonClass) {
            skeletonClass = skeletonClass || 'skeleton';
            var $imgs = $($selector).filter(function () { return !kHas(kLazyBound, this); });
            $imgs.each(function () { kAdd(kLazyBound, this); });

            if ('IntersectionObserver' in window) {
                if (!kLazyObserver) {
                    kLazyObserver = new IntersectionObserver(function (entries) {
                        entries.forEach(function (entry) {
                            if (entry.isIntersecting) {
                                kLazyObserver.unobserve(entry.target);
                                kRevealImage(entry.target, (kLazySkeleton && kLazySkeleton.get(entry.target)) || 'skeleton');
                            }
                        });
                    }, { rootMargin: '300px 0px' });
                }
                $imgs.each(function () {
                    if (kLazySkeleton) kLazySkeleton.set(this, skeletonClass);
                    kLazyObserver.observe(this);
                });
            } else {
                // very old browsers: just load everything
                $imgs.each(function () { kRevealImage(this, skeletonClass); });
            }

            // Images added after the page finished loading (AJAX, slider clones):
            // don't rely only on the observer, reveal them shortly after.
            if (document.readyState === 'complete' && $imgs.length) {
                setTimeout(function () { $imgs.each(function () { kRevealImage(this, skeletonClass); }); }, 600);
            }
        }

        // Load every remaining lazy image (used once the page is idle). Visible images
        // are already loaded first by the observer; this guarantees images inside
        // sliders, carousels and scroll boxes never stay stuck on the skeleton.
        function kRevealAll() {
            $('.lazy').each(function () {
                kRevealImage(this, (kLazySkeleton && kLazySkeleton.get(this)) || 'skeleton');
            });
        }

        $(function () {
            lazyLoadImages(".lazy", "skeleton");

            // Don't wait for window "load" (a slow CDN/font can delay it a lot):
            // shortly after the DOM is ready, load the remaining images too.
            setTimeout(kRevealAll, 2500);

            // Pick up images added later (slider clones, AJAX "load more", filters).
            if ('MutationObserver' in window) {
                var kPending = false;
                new MutationObserver(function () {
                    if (kPending) return;
                    kPending = true;
                    requestAnimationFrame(function () { kPending = false; lazyLoadImages(".lazy", "skeleton"); });
                }).observe(document.body, { childList: true, subtree: true });
            }
        });

        // Last-resort fallback: once the page has fully loaded, any skeleton whose
        // image has finished loading must go. Bound outside document.ready so it
        // can't miss the load event.
        $(window).on("load", function () {
            $(".lazy").each(function () {
                if (this.complete && this.naturalWidth > 0) {
                    $(this).css('opacity', '1');
                    kFindSkeleton($(this), 'skeleton').fadeOut(250, function () { $(this).remove(); });
                }
            });
            // then quietly load everything else
            (window.requestIdleCallback || function (cb) { return setTimeout(cb, 300); })(kRevealAll);
        });
        
        $(document).ready(function(){
            
            
                
                $("#district").on("change", function(){
                var id = $(this).val();
                  if(id==''){
                   $('#city').empty().append('<option value="">No City</option>');
                  }
                  var url ='{{url('geo/filter')}}' + '/'+id;
                  $.get(url,function(data){
                    $('#city').empty().append(data.geoData);  
                  });   
            });
            
                $(document).on("click", ".Quantityplus", function () {
                    var that =$(this);
                    var m = that.attr("data-max");
                    var id = that.attr("data-id");
                    var cls ='input.qty_'+id;
                    var q = parseInt($(cls).val());
                    
                    q = isNaN(q) ? 1 : q;
                    
                    var access = m - q;
                    
                    if (access > 0) {
                        q++;
                        $(cls).val(q)
                    }
                    
                });
                
                
                $(document).on("click", ".Quantityminus", function () {
                    var that =$(this);
                    var n = that.attr("data-min");
                    var id = that.attr("data-id");
                    var cls ='input.qty_'+id;
                    var q = parseInt($(cls).val());
                    
                    q = isNaN(q) ? 1 : q;
                    
                    if (q > n) {
                        q--;
                        $(cls).val(q)
                        
                    }
                    
                });
            
            $(document).on('click', function(e) {

        	    var container = $(".search-section");
        	    var containerClose = $(".SearchResultDiv");
        	    
        	    if (!$(e.target).closest(container).length) {
        	        containerClose.hide();
        	    }
        
        	});
            
            // Live product search: debounced, cancels stale requests, keyboard friendly.
            var kssTimer = null, kssXhr = null;
            function kssBox(input) { return $(input).closest('.search-section').find('.SearchResultDiv'); }

            $(document).on('input', '.AjaxSearchProduct', function () {
                var input = this, box = kssBox(input), search = $.trim($(input).val());
                clearTimeout(kssTimer);
                if (kssXhr) { kssXhr.abort(); kssXhr = null; }

                if (search.length < 2) { box.empty().hide(); return; }

                box.html('<div class="SearchResult kss"><div class="kss-loading"><span class="kss-spin"></span> Searching…</div></div>').show();

                kssTimer = setTimeout(function () {
                    kssXhr = $.ajax({
                        url: $(input).data('url'),
                        type: 'GET',
                        dataType: 'json',
                        cache: false,
                        data: { search: search }
                    }).done(function (data) {
                        if ($.trim($(input).val()) !== search) return;
                        box.html(data.searchProducts).show();
                    }).always(function () { kssXhr = null; });
                }, 250);
            });

            $(document).on('focus', '.AjaxSearchProduct', function () {
                var box = kssBox(this);
                if ($.trim($(this).val()).length > 1 && box.children().length) box.show();
            });

            $(document).on('keydown', '.AjaxSearchProduct', function (e) {
                var box = kssBox(this), items = box.find('.kss-item'), cur = items.index(items.filter('.is-active'));
                if (e.key === 'Escape') { box.hide(); return; }
                if (!box.is(':visible') || !items.length) return;
                if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                    e.preventDefault();
                    var next = e.key === 'ArrowDown' ? Math.min(cur + 1, items.length - 1) : Math.max(cur - 1, 0);
                    items.removeClass('is-active').eq(next).addClass('is-active')[0].scrollIntoView({ block: 'nearest' });
                } else if (e.key === 'Enter' && cur > -1) {
                    e.preventDefault();
                    window.location.href = items.eq(cur).attr('href');
                }
            });
            
            $(document).on('click','.wishlistCompareUpdate',function(){
                  var url = $(this).data('url');

                  var that = $( this );

                  $.ajax({
                      url: url,
                      type: 'GET',
                      dataType: 'json',
                      cache: false,
                    })
                    .done(function(data) {
                        if(data.success){

                            $(".viewItemsLists").empty().append(data.itemsView);

                            if(data.status==true){
                              $(that).html('<i class="fa fa-heart"></i>');
                            }else{
                              $(that).html('<i class="fa fa-heart-o"></i>');
                            }
                            if(data.statusType==0){
                              $(".wlcounter").empty().append(data.count);
                              if(data.alert==true){
                                alert('Wishlist Are Full. Cannot Added Over 48 Items.');
                              }
                            }else{
                              $(".cpcounter").empty().append(data.count);
                              if(data.alert==true){
                                alert('Compare Are Full. Cannot Added Over 20 Items.');
                              }
                            }
                        }
                    })
                    .fail(function() {
                      // alert("error");
                    });


            });
                
            $(document).on("click", ".singleaddCart, .singleBuyCart", function (e) {
                    e.preventDefault(); 
                    var that =$(this);
                    var id = that.attr("data-id");
                    var url = that.attr("data-url");
                    
                    var cls ='.addToCartProduct_'+ id;
                    var clsMS ='.MessageSuccess'+ id;
                    var clsCMS ='.CMessageSuccess'+ id;
                    var clsLoading ='.LoadingaddCartHide_'+ id;
                    var clsAction ='.addCartShow_'+ id;

                    var data = $(cls).serialize();
                    $.ajax({
                        url: url,
                        method: "POST",
                        data: data,
                        beforeSend: function() {
                            // $(clsAction).hide();
                            $(clsLoading).show();
                            that.find('img').show(); 
                            $(clsMS).empty();
                        },
                    })
                    .done(function (data) {
                        that.find('img').hide();
                        $(clsMS).empty().append('<div style="border: 1px solid #28a745;padding: 5px 10px;margin-bottom:5px;">Product Added Success</div>');
                        $(clsCMS).empty().append('<a href="{{route('carts')}}" style="padding: 8px 10px;margin-bottom:5px;display:inline-block; background: #0B1C3D;  color: #fff;     width: 100%;    border-radius: 10px;    text-align: center;">View Cart <i class="fa fa-long-arrow-right" aria-hidden="true"></i> </a>');
                        $(".HeaderCartItems").empty().append(data.HeadercartItems);
                        $(".HeaderCartItems2").empty().append(data.HeadercartItems2);
                        
                        if(data.singleAddToCard){
                            $(".homeFlexButton_"+id).empty().append(data.singleAddToCard);
                        }
                        
                        $(clsLoading).hide();
                        // $(clsAction).show();
                        
                        if(data.add_type){
                            window.location.href = "{{ route('checkout') }}";
                        }
                        
                    })
                    .fail(function () {
                        $(clsLoading).hide();
                        // $(clsAction).show();
                        location.reload(true);
                        that.find('img').hide(); 
                    });
                    
            });
            
            $(document).on('click','.cartUpdate',function(){

                var url = $(this).data('url');
                var Dcharge =parseInt($('.cartDeliveryCharge').text());

                if (isNaN(Dcharge)){
                    Dcharge =0;
                }

                $.ajax({
                  url: url,
                  type: 'GET',
                  dataType: 'json',
                  cache: false,
                })
                .done(function(data) {

                    $(".productList-table").empty().append(data.cartItems);
                    $(".HeaderCartItems").empty().append(data.HeadercartItems);
                    $(".HeaderCartItems2").empty().append(data.HeadercartItems2);
                    
                    if(data.singleAddToCard){
                        $(".homeFlexButton_"+data.pro_id).empty().append(data.singleAddToCard);
                    }
                    
                })
                .fail(function() {
                  // alert("error");
                });

            });
            
            
            
        });
            jQuery(document).ready(($) => {
                // $(".quantity").on("click", ".plus", function (e) {
                //     let $input = $(this).prev("input.qty");
                //     let val = parseInt($input.val());
                //     $input.val(val + 1).change();
                // });
                
                
                
                        
                
                // $(".quantity").on("click", ".minus", function (e) {
                //     let $input = $(this).next("input.qty");
                //     var val = parseInt($input.val());
                //     if (val > 0) {
                //         $input.val(val - 1).change();
                //     }
                // });
            });
        </script>
        {{-- mobile header stickiness is handled by CSS (position: sticky) + myjquery.js --}}
        
        
        <script>
            $(".cgt-slider").slick({
                dots: false,
                autoplay: true,
                autoplaySpeed: 2500,
                infinite: true,
                speed: 300,
                slidesToShow: 7,
                slidesToScroll: 1,
                responsive: [
                    {
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 3,
                            infinite: true,
                            dots: true,
                        },
                    },
                    {
                        breakpoint: 600,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 1,
                        },
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 1,
                        },
                    },
                    // You can unslick at a given breakpoint now by adding:
                    // settings: "unslick"
                    // instead of a settings object
                ],
            });
        </script>
        <script>
            $(".products-slider").slick({
                dots: false,
                autoplay: true,
                autoplaySpeed: 2500,
                infinite: true,
                speed: 300,
                slidesToShow: 5,
                slidesToScroll: 1,
                responsive: [
                    {
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 3,
                            infinite: true,
                            dots: true,
                        },
                    },
                    {
                        breakpoint: 600,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 1,
                        },
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 1,
                        },
                    },
                    // You can unslick at a given breakpoint now by adding:
                    // settings: "unslick"
                    // instead of a settings object
                ],
            });
        </script>
        <script>
            $(".sale-slider").slick({
                dots: false,
                autoplay: true,
                autoplaySpeed: 2500,
                infinite: true,
                speed: 300,
                slidesToShow: 4,
                slidesToScroll: 4,
                responsive: [
                    {
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 3,
                            infinite: true,
                            dots: true,
                        },
                    },
                    {
                        breakpoint: 600,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1,
                        },
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1,
                        },
                    },
                    // You can unslick at a given breakpoint now by adding:
                    // settings: "unslick"
                    // instead of a settings object
                ],
            });
        </script>

        <script>
            $(".slider-one").slick({
                dots: false,
                autoplay: true,
                autoplaySpeed: 2500,
                infinite: true,
                speed: 300,
                slidesToShow: 4,
                slidesToScroll: 4,
                responsive: [
                    {
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 3,
                            infinite: true,
                            dots: true,
                        },
                    },
                    {
                        breakpoint: 600,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1,
                        },
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1,
                        },
                    },
                    // You can unslick at a given breakpoint now by adding:
                    // settings: "unslick"
                    // instead of a settings object
                ],
            });
        </script>
        
        @stack('js')
        
        
    </body>
</html>
