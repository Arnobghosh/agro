@extends('layouts.mainweb')
@section('title', 'Single Product')
@section('content')

    <style>
        /* Add to Cart button */
        .add_to_cart{
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:10px 16px;
            background:#00284b; /* brand color */
            color:#fff;
            font-weight:600;
            font-size:15px;
            border:none;
            border-radius:8px;
            box-shadow:0 6px 18px rgba(11,123,107,0.16);
            cursor:pointer;
            transition:transform .12s ease, box-shadow .12s ease, background .12s ease;
            white-space:nowrap;
        }
        .add_to_cart i{ font-size:16px; }
        .add_to_cart:hover{
            transform:translateY(-2px);
            box-shadow:0 10px 24px rgba(11,123,107,0.18);
            background:#06614f;
        }

        /* Increment / Decrement wrapper */
        .cart_incremente_decrement{
            display:none;
            vertical-align:middle;
            margin-left:8px;
        }

        /* Counter control */
        .cart_control {
            display: flex;
            align-items: center;
            background: #00284b;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(0,0,0,0.06);
            border: 1px solid rgba(0,0,0,0.06);
            color: #fff;
            width: 22%;
        }

        /* +/- buttons */
        .cart_control .number,
        .cart_control .cart-minus,
        .cart_control .cart-plus{
            width:38px;
            height:38px;
            display:inline-flex;
            justify-content:center;
            align-items:center;
            background:transparent;
            border:none;
            color:#fff;
            font-weight:700;
            font-size:18px;
            cursor:pointer;
            transition:background .08s ease, color .08s ease;
        }
        .cart_control .number:hover,
        .cart_control .cart-minus:hover,
        .cart_control .cart-plus:hover{
            background:rgba(11,123,107,0.06);
            color:#fff;
        }

        /* Quantity input appearance */
        .cart_control .number_count{
            width:52px;
            height:38px;
            padding:0;
            margin:0;
            border:none;
            text-align:center;
            font-weight:700;
            font-size:14px;
            background:transparent;
            color:#fff;
            outline:none;
            -moz-appearance:textfield;
        }
        .right-text {
            background: #fff;
            padding: 20px;
            border-radius: 5px;
        }

        /* Disabled/hidden fallback */
        #cart_incremente_decrement_{{ $data->id }}[style*="display: none"] { display: none !important; }
        .add_to_cart[style*="display: none"] { display: none !important; }

        /* Responsive adjustments */
        @media (max-width:480px){
            .add_to_cart{ padding:8px 12px; font-size:14px; }
            .cart_control .number, .cart_control .cart-minus, .cart_control .cart-plus{ width:34px; height:34px; font-size:16px; }
            .cart_control .number_count{ width:44px; height:34px; font-size:13px; }
        }
    </style>
    @php
        $setting = App\Models\Setting::first();
        $cart = session()->get('cart', []);
    @endphp
    <!-- main area part start -->
    <main>
        <!-- history area start -->
        <section class="profile_area profile_view_area">
            <div class="container product">
                <header class="header_area">
                    <div class="logo d-flex justify-content-center w-100">
                        <a href="{{ url('/') }}" style="display: flex;align-items:center;gap:10px">
                        <a href="{{ url('/') }}" style="display: flex;align-items:center;gap:10px">
                            <img src="{{ asset('public/images/' . $setting->logo) }}" alt="{{ $setting->company_name }}"
                                width="40" height="40">
                            <h4 class="text-black website-title">{{ $setting->company_name }}</h4>
                        </a>
                    </div>
                    <hr>
                </header>


                <div class="row mt-3">

                    <div class="col-md-6">

                        <div class="left-imgs">
                            <img class="main-img img-fulid" alt="product image"
                                src="{{ asset('public/images/medicine') }}/{{ $data->image }}"
                                style="max-width:100%;height:auto" />
                            <div class="thumbnails">
                                @php
                                    $gallery = json_decode($data->gallery_img);
                                @endphp
                                @if (is_array($gallery))
                                    @foreach ($gallery as $item)
                                        <div class="thumb-img">
                                            <img alt="image-thumbnails" class="img-fulid"
                                                src="{{ asset('public/images/medicine/gallery') }}/{{ $item }}"
                                                style="max-width:100%;height:auto" />
                                        </div>
                                    @endforeach
                                @endif
                            </div>

                            <div class="video_frame">
                                <iframe src="{{ $data->video_link ?? '' }}" title="YouTube video player" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen>
                                </iframe>
                            </div>

                        </div>

                    </div>


                    <div class="col-md-6">
                        <div class="right-text">
                            <span class="">Delivery Charge <b
                                    style="font-size: 15px">{{ $data->delivery_charge ?? '' }}</b></span>
                            <span class="heading-secondary">Return Day <b
                                    style="font-size: 15px">{{ $data->return_day ?? '' }}</b></span>
                            <h4 class="heading-primary my-2">{{ $data->medicine_name ?? '' }}</h4>

                            @php
                                $distance_two_value = $data->mrp_price - $data->offer_price;
                                $calculation = ($distance_two_value / $data->mrp_price) * 100;
                            @endphp
                            @if ($calculation > 0)
                                <span class="tags">
                                    {{ number_format($calculation, 2) }} % Off
                                </span>
                            @endif

                            <h2 class="price-discount my-2">ট {{ $data->offer_price }} </h2>

                            <p class="price-original my-2">ট @if ($calculation > 0)
                                    {{ $data->mrp_price }}
                                @endif
                            </p>
                            <br>
                            @if(!isset($cart[$data->id]))
                                <button type="button" class="add_to_cart" id="add_to_cart_{{ $data->id }}" data-medicine-id="{{ $data->id }}"><i class="fas fa-cart-plus"></i> Add to Cart</button>
                                <div class="cart_incremente_decrement" id="cart_incremente_decrement_{{ $data->id }}">
                                <div class="cart_control">
                                    <button class="number cart-minus" data-medicine-id="{{ $data->id }}">-</button>
                                    <input type="text" class="number_count" id="number_count_{{ $data->id }}" value="1" readonly>
                                    <button class="number cart-plus" data-medicine-id="{{ $data->id }}">+</button>
                                </div>
                                </div>
                            @else
                                <button type="button" class="add_to_cart" id="add_to_cart_{{ $data->id }}" style="display: none" data-medicine-id="{{ $data->id }}"><i class="fas fa-cart-plus"></i> Add to Cart</button>
                                <div class="cart_incremente_decrement" id="cart_incremente_decrement_{{ $data->id }}" style="display: block">
                                <div class="cart_control">
                                    <button class="number cart-minus" data-medicine-id="{{ $data->id }}">-</button>
                                    <input type="text" class="number_count" id="number_count_{{ $data->id }}" value="{{ $cart[$data->id]['quantity'] }}" readonly>
                                    <button class="number cart-plus" data-medicine-id="{{ $data->id }}">+</button>
                                </div>
                                </div>
                            @endif
                        </div>
                        {{-- <div class="buttons">
                                <div class="btn-right">
                                    <ion-icon name="cart-outline"></ion-icon>
                                    <button class="add-cart">Add to cart</button>
                                </div>
                            </div> --}}

                    </div>
                </div>
            </div>
            </div>

{{-- ======================== Reletated Products =====================  --}}

<style>
    .slider-wrapper {
    overflow-x: auto;
    white-space: nowrap;
    scroll-behavior: smooth;
}
    .slider-wrapper2 {
    overflow-x: auto;
    white-space: nowrap;
    scroll-behavior: smooth;
}

.slider-content {
    display: flex;
    gap: 15px;
}

.slider-item {
    min-width: 200px;
    flex: 0 0 auto;
}

.slider-btn {
    background: #3498db;
    color: #fff;
    border: none;
    padding: 6px 12px;
    cursor: pointer;
    border-radius: 5px;
    margin-left: 5px;
}

.slider-btn:hover {
    background: #2980b9;
}

.slider-wrapper::-webkit-scrollbar {
    height: 5px;
}

.slider-wrapper::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 4px;
}
.slider-wrapper2::-webkit-scrollbar {
    height: 5px;
}

.slider-wrapper2::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 4px;
}

</style>


<div class="container">
    <h3>Related Products</h3>
    @if ($relatedProducts->count())
        <div class="related-products mt-5">
            <hr>
            <!-- SCROLL BUTTONS -->
            <div class="slider-controls text-right mb-2">
              <button class="slider-btn" onclick="relatedScrollLeft()">&#10094;</button>
                <button class="slider-btn" onclick="relatedScrollRight()">&#10095;</button>

            </div>

            <!-- SLIDER WRAPPER -->
            <div class="slider-wrapper">
                <div class="slider-content">
                    @foreach ($relatedProducts as $items)
                        <div class="slider-item col-xl-2 col-md-4 col-lg-3 col-6">
                            <div class="d-block w-100">
                                <div class="products_items position-relative">

                                    @php 
                                        $distance_two_value = ($items->mrp_price - $items->offer_price);
                                        $calculation = ($distance_two_value / $items->mrp_price) * 100;
                                    @endphp

                                    @if($calculation > 0)
                                        <span class="tags">{{ number_format($calculation, 2) }} % Off</span>
                                    @endif

                                    <div class="image">
                                        <img src="{{ asset('public/images/medicine/'.$items->image) }}" 
                                             alt="{{ $items->medicine_name }}" 
                                             class="img-fluid w-100" 
                                             style="width:201px;height:134px">
                                    </div>

                                    <div class="text">
                                        <div class="info">
                                            <a href="{{ route('SingleProduct',$items->id) }}">
                                                <h3 class="title" style="height: 50px">{{ $items->medicine_name }}</h3>
                                            </a>
                                            <span class="category">{{ $items->company->company_name }}</span>

                                            <h4 class="price">
                                                ট {{ $items->offer_price }} 
                                                @if($calculation > 0)
                                                    <small class="text-decoration-line-through">ট {{ $items->mrp_price }}</small>
                                                @endif
                                            </h4>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- SEE MORE BUTTON -->
            <div class="text-center mt-3">
                <a href="{{ route('relatedProducts',$data->id) }}" class="btn btn-primary px-4">See More</a>
            </div>

        </div>
    @else
    <center><h6>No Products found</h6></center>
    @endif
</div>


{{-- ======================== Reletated Products =====================  --}}


{{-- ======================== Top Selling Products =====================  --}}



<div class="container">
    <div class="related-products mt-5">
        <h3>Top Selling Products</h3>
        @if ($topSellingProducts->count())
            <hr>
            <!-- SCROLL BUTTONS -->
            <div class="slider-controls text-right mb-2">
              <button class="slider-btn" onclick="relatedScrollLeft2()">&#10094;</button>
                <button class="slider-btn" onclick="relatedScrollRight2()">&#10095;</button>

            </div>

            <!-- SLIDER WRAPPER -->
            <div class="slider-wrapper2">
                <div class="slider-content">
                    @foreach ($topSellingProducts as $items)
                        <div class="slider-item col-xl-2 col-md-4 col-lg-3 col-6">
                            <div class="d-block w-100">
                                <div class="products_items position-relative">

                                    @php 
                                        $distance_two_value = ($items->mrp_price - $items->offer_price);
                                        $calculation = ($distance_two_value / $items->mrp_price) * 100;
                                    @endphp

                                    @if($calculation > 0)
                                        <span class="tags">{{ number_format($calculation, 2) }} % Off</span>
                                    @endif

                                    <div class="image">
                                        <img src="{{ asset('public/images/medicine/'.$items->image) }}" 
                                             alt="{{ $items->medicine_name }}" 
                                             class="img-fluid w-100" 
                                             style="width:201px;height:134px">
                                    </div>

                                    <div class="text">
                                        <div class="info">
                                            <a href="{{ route('SingleProduct',$items->id) }}">
                                                <h3 class="title" style="height: 50px">{{ $items->medicine_name }}</h3>
                                            </a>
                                            <span class="category">{{ $items->company->company_name }}</span>

                                            <h4 class="price">
                                                ট {{ $items->offer_price }} 
                                                @if($calculation > 0)
                                                    <small class="text-decoration-line-through">ট {{ $items->mrp_price }}</small>
                                                @endif
                                            </h4>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- SEE MORE BUTTON -->
            <div class="text-center mt-3">
                <a href="{{ route('topSellingProducts') }}" class="btn btn-primary px-4">See More</a>
            </div>

        </div>
         @else
    <center><h6>No Products found</h6></center>
    @endif
</div>


        </section>
        <!-- history area end -->
    </main>
    <!-- main area part end -->

    <input type="hidden" id="user_check" value="{{ Auth::guard('web_customer')->check() ? '1' : '0' }}">

    <input type="hidden" id="user_check" value="{{ Auth::guard('web_customer')->check() ? '1' : '0' }}">
    <!-- main area part end -->
@endsection
@section('js')

<script>
function relatedScrollLeft() {
    document.querySelector('.slider-wrapper').scrollBy({
        left: -300,
        behavior: 'smooth'
    });
}

function relatedScrollRight() {
    document.querySelector('.slider-wrapper').scrollBy({
        left: 300,
        behavior: 'smooth'
    });
}
function relatedScrollLeft2() {
    document.querySelector('.slider-wrapper2').scrollBy({
        left: -300,
        behavior: 'smooth'
    });
}

function relatedScrollRight2() {
    document.querySelector('.slider-wrapper2').scrollBy({
        left: 300,
        behavior: 'smooth'
    });
}
</script>


    <script>
        // Select all thumbnail images
        const thumbnailImages = document.querySelectorAll('.thumb-img, .thumb-img-float');

        thumbnailImages.forEach((thumbnail) => {
            thumbnail.addEventListener('click', function() {
                thumbnailImages.forEach((thumb) => thumb.classList.remove('active-thumb'));

                this.classList.add('active-thumb');

                const isFloating = this.classList.contains('thumb-img-float');

                const mainImageSelector = isFloating ? '.main-img-float' : '.main-img';
                const mainImage = document.querySelector(mainImageSelector);

                if (mainImage) {
                    const clickedImageSrc = this.querySelector('img').getAttribute('src');
                    mainImage.setAttribute('src', clickedImageSrc);
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {

            $('body').on('click', '.add_to_cart', function(e) {
                e.preventDefault();



                if ($('#user_check').val() == '0') {
                    Swal.fire({
                        title: "Please Login",
                        text: 'You need to login first to add items to the cart.',
                        icon: "warning"
                    });
                    setTimeout(() => {
                        window.location.href = "{{ route('login') }}";
                    }, 1000); // redirect after 1.5 seconds
                    return;
                }



                $(this).hide(); // Hide the "Add to Cart" button
                $(this).siblings(".cart_incremente_decrement")
                    .show(); // Show the corresponding increment/decrement controls

                const medicine_id = $(this).data('medicine-id');
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    'url': "{{ url('/addToCart') }}",
                    'type': 'post',
                    'dataType': 'json',
                    data: {
                        medicine_id: medicine_id,
                        quantity: 1,
                    },
                    success: function(data) {
                        if (data.status == 'unavailable_stock') {
                            $("#cart_incremente_decrement_" + medicine_id).hide();
                            $("#add_to_cart_" + medicine_id).show();

                            Swal.fire({
                                title: "Sorry!",
                                text: 'Out of Stock.',
                                type: "warning"
                            });
                        }
                        $("#cart-count").empty().append(data.cart_count);
                    }
                });
            });


        });

        // quantity js
        $('body').on('click', '.cart-minus', function(e) {
            e.preventDefault();

            const medicine_id = $(this).data('medicine-id');

            var $input = $(this).parent().find("input");
            var count = parseInt($input.val()) - 1;

            if (count < 0 || count == 0) {
                $("#cart_incremente_decrement_" + medicine_id).hide();
                $("#add_to_cart_" + medicine_id).show();

            } else {
                $input.val(count);
                $input.change();
            }

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                'url': "{{ url('/addToCart') }}",
                'type': 'post',
                'dataType': 'json',
                data: {
                    medicine_id: medicine_id,
                    quantity: count,
                },
                success: function(data) {
                    if (count < 0 || count == 0) {
                        $input.val(1);
                    }
                    $("#cart-count").empty().append(data.cart_count);
                }
            });

        });

        $('body').on('click', '.cart-plus', function(e) {
            e.preventDefault();

            const medicine_id = $(this).data('medicine-id');

            var $input = $(this).parent().find("input");
            var quantity = parseInt($input.val()) + 1;
            $input.val(quantity);
            $input.change();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                'url': "{{ url('/addToCart') }}",
                'type': 'post',
                'dataType': 'json',
                data: {
                    medicine_id: medicine_id,
                    quantity: quantity,
                },
                success: function(data) {
                    if (data.status == 'unavailable_stock') {
                        if (quantity == 0 || quantity < 0) {
                            $("#cart_incremente_decrement_" + medicine_id).hide();
                            $("#add_to_cart_" + medicine_id).show();
                        } else {
                            $input.val(quantity - 1);
                            $input.change();
                        }
                        Swal.fire({
                            title: "Sorry!",
                            text: 'Out of Stock.',
                            type: "warning"
                        });
                    }
                    $("#cart-count").empty().append(data.cart_count);
                }
            });

        });

        let selectedRating = 0;

        // Handle star selection
        $('.star_rating span').on('click', function() {
            // Remove 'selected' class from all stars
            $('.star_rating span').removeClass('selected');

            // Add 'selected' class to clicked star and all previous stars
            $(this).addClass('selected');
            $(this).prevAll().addClass('selected');

            // Save the selected star rating value
            selectedRating = $(this).data('value');
        });

        $('body').on('submit', '#submit-review', function(e) {
            e.preventDefault();

            // Collect form data
            let formData = {
                medicine_id: {{ $data->id }},
                rating: selectedRating || 0,
                review: $('textarea[name="message"]').val(),
                name: $('input[name="name"]').val(),
                user_id: $('input[type="user_id"]').val(),
                status: 0,
            };


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                'url': "{{ url('/submitreview') }}",
                'type': 'post',
                'dataType': 'json',
                data: formData,
                success: function(data) {
                    if (data.status == 'success') {
                        alert('Review submitted successfully');
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                        return false;
                    } else {
                        alert('Failed to submit review');

                        return false;
                    }
                }
            });

        });
    </script>
@endsection