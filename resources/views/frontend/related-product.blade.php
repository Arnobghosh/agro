@extends('layouts.mainweb')
@section('title', 'Home')
@section('content')
  @php 
      $all_category   = App\Models\Category::where('status', 1)->orderBy('category_name', 'asc')->get();
      $all_company    = App\Models\Company::where('status', 1)->orderBy('company_name', 'asc')->get();
      $all_generic    = App\Models\Generic::where('status', 1)->orderBy('generic_name', 'asc')->get();
      $setting        = App\Models\Setting::first();
      $sliders        = App\Models\Slider::where('status', 1)->get();
  @endphp
  <!-- main area part start -->

    <!-- Header area start -->
  <header class="header_area">
    <div class="container">
      <div class="logo d-flex justify-content-center w-100">
        <a href="{{ route('medicine') }}" style="display: flex;align-items:center;gap:10px">
          <img src="{{ asset('public/images/'.$setting->logo) }}" alt="{{ $setting->company_name }}" width="40" height="40">
          <h4 class="text-black website-title">{{ $setting->company_name }}</h4>
        </a>
      </div>
      <div class="control_bar">
        <div class="filer_options_overlay"></div>
        <div class="filer_options_">
          <div class="filter_middle">
              <div class="top_title d-flex align-items-center gap-4 justify-content-between">
                <h3 class="title">Filter By</h3>
                <button class="close_filter"><i class="fas fa-times"></i></button>
              </div>
              <div class="top_search_">
                <div class="search_main">
                  <form action="#">
                    <div class="input_groups position-relative">
                      <div class="icon">
                        <button><i class="fas fa-search"></i></button>
                      </div>
                      <input type="text" name="filter_key" class="filter_key" placeholder="Search" >
                    </div>
                  </form>
                </div>
                <ul class="nav nav-pills mt-3 mb-3" id="pills-tab" role="tablist">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home"
                      type="button" role="tab" aria-controls="pills-home" aria-selected="true">
                      <h3 class="title">Company</h3>
                    </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile"
                      type="button" role="tab" aria-controls="pills-profile" aria-selected="false">
                      <h3 class="title">Generic Name</h3>
                    </button>
                  </li>
                </ul>
              </div>
              <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab"
                  tabindex="0">
                  <div class="search_list_">
                    <ul class="list-unstyled">

                      @foreach ($all_company as $company)
                        <li class="form-check">
                          <input class="form-check-input company_id" name="company_id[]" type="checkbox" value="{{ $company->id }}" id="productCheckbox{{ $company->id }}">
                          <label class="form-check-label" for="productCheckbox{{ $company->id }}">
                            {{ $company->company_name }}
                          </label>
                        </li>
                      @endforeach
                    </ul>
                  </div>
                </div>
                <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab"
                  tabindex="0">
                  <div class="search_list_">
                    <ul class="list-unstyled">
                      @foreach ($all_generic as $generic)
                        <li class="form-check">
                          <input class="form-check-input generic_id" name="generic_id[]" type="checkbox" value="{{ $generic->id }}" id="productCheckbox{{ $generic->id }}">
                          <label class="form-check-label" for="productCheckbox{{ $generic->id }}">
                            {{ $generic->generic_name }}
                          </label>
                        </li>
                      @endforeach
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            <div class="button_groups">
              <button type="button" class="cmn_btn btn_apply" style="background: darkblue;color:white" id="filterapply">Apply</button>
              <button type="reset" class="cmn_btn btn_reset" id="resetfilter">Reset</button>
            </div>
        </div>
      </div>
    </div>
  </header>
  <!-- Header area end -->


  <main>


    <!-- product category area start -->
    <section class="product_category_area mt-4 search_off">
      <div class="container">
        <ul class="list-unstyled" id="category-list">
            @foreach ($all_category as $key => $category)
                <li><a href="#" class="category-link" data-category-id="{{ $category->id }}">{{ $category->category_name }}</a></li>
            @endforeach
        </ul>
      </div>
    </section>
    <!-- product category area end -->

    <!-- products area start -->
    <section class="products_area my-4">
      <div class="container">
        <h4 class="mb-3">All Related Products Products</h4>
        <div class="row g-3 ecommerce-products">
          @if ($relatedProducts->count())
                @foreach ($relatedProducts as $items)
            <div class="col-xl-2 col-md-4 col-lg-3 col-6">
                <div class="d-block w-100">
                  <div class="products_items position-relative">
                      
                      @php 
                        $distance_two_value = ($items->mrp_price - $items->offer_price);
                        $calculation        = ($distance_two_value / $items->mrp_price) * 100;
                      @endphp
                      @if($calculation > 0)
                        <span class="tags">
                          {{ number_format($calculation, 2) }} % Off
                        </span>
                      @endif
                      <div class="image">
                          <img src="{{ asset('public/images/medicine/'.$items->image) }}" alt="{{ $items->medicine_name }}" class="img-fluid w-100" style="width:201px;height:134px">
                      </div>
                      <div class="text">
                          <div class="info">
                            <a href="{{ route('SingleProduct',$items->id) }}"> <h3 class="title" style="height: 50px">{{ $items->medicine_name }}</h3></a>
                              <span class="category">{{ $items->company->company_name }}</span>
                              <h4 class="price">ট {{ $items->offer_price }} 
                                @if($calculation > 0)
                                  <small class="text-decoration-line-through">ট {{ $items->mrp_price }}</small>
                                @endif
                              </h4>
                          </div>
                          @if(!isset($cart[$items->id]))
                            <button type="button" class="add_to_cart" id="add_to_cart_{{ $items->id }}" data-medicine-id="{{ $items->id }}"><i class="fas fa-cart-plus"></i> Add to Cart</button>
                            <div class="cart_incremente_decrement" id="cart_incremente_decrement_{{ $items->id }}">
                              <div class="cart_control">
                                <button class="number cart-minus" data-medicine-id="{{ $items->id }}">-</button>
                                  <input type="text" class="number_count" id="number_count_{{ $items->id }}" value="1" readonly>
                                <button class="number cart-plus" data-medicine-id="{{ $items->id }}">+</button>
                              </div>
                            </div>
                          @else
                            <button type="button" class="add_to_cart" id="add_to_cart_{{ $items->id }}" style="display: none" data-medicine-id="{{ $items->id }}"><i class="fas fa-cart-plus"></i> Add to Cart</button>
                    mb-32     <div class="cart_incremente_decrement" id="cart_incremente_decrement_{{ $items->id }}" style="display: block">
                              <div class="cart_control">
                                <button class="number cart-minus" data-medicine-id="{{ $items->id }}">-</button>
                                  <input type="text" class="number_count" id="number_count_{{ $items->id }}" value="{{ $cart[$items->id]['quantity'] }}" readonly>
                                <button class="number cart-plus" data-medicine-id="{{ $items->id }}">+</button>
                              </div>
                            </div>
                          @endif
                      </div>
                  </div>
                </div>
            </div>
          @endforeach
           @else
    <center><h4>No Products found</h4></center>
          @endif
        
      </div>
      </div>
    </section>
    <!-- products area end -->
  </main>
  <!-- main area part end -->
  @endsection
  @section('js')
  <script>

    $(document).ready(function () {

      $('body').on('click', '.add_to_cart', function(e) {
          e.preventDefault();

          $(this).hide(); // Hide the "Add to Cart" button
          $(this).siblings(".cart_incremente_decrement").show(); // Show the corresponding increment/decrement controls

          const medicine_id = $(this).data('medicine-id');
          $.ajaxSetup({
              headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
          });
          $.ajax({
              'url':"{{ url('/addToCart') }}",
              'type':'post',
              'dataType':'json',
              data:{
                medicine_id:medicine_id,
                quantity:1,
              },
              success:function(data)
              {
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

      if(count < 0 || count == 0){
        $("#cart_incremente_decrement_"+medicine_id).hide();
        $("#add_to_cart_"+medicine_id).show();

      }else{
        $input.val(count);
        $input.change();
      }

      $.ajaxSetup({
          headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
      });
      $.ajax({
          'url':"{{ url('/addToCart') }}",
          'type':'post',
          'dataType':'json',
          data:{
            medicine_id:medicine_id,
            quantity:count,
          },
          success:function(data)
          {
            if(count < 0 || count == 0){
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
            'url':"{{ url('/addToCart') }}",
            'type':'post',
            'dataType':'json',
            data:{
              medicine_id:medicine_id,
              quantity:quantity,
            },
            success:function(data)
            {
              $("#cart-count").empty().append(data.cart_count);
            }
        });

    });

  $(document).ready(function() {

    var main_category_id = '';
    var ENDPOINT = "{{ route('medicine') }}";
    // var page = 2; // Initial page number
    var isLoading = false;

    function loadMorePosts(page) {
      var medicine_name = $('.search_keywords').val();

      var company_ids = []; 
      $('.company_id:checked').each(function() {
        company_ids.push($(this).val()); 
      });

      var generic_ids = []; 
      $('.generic_id:checked').each(function() {
        generic_ids.push($(this).val()); 
      });

      var companyIdsString = company_ids.length > 0 ? company_ids.join(',') : '';
      var genericIdsString = generic_ids.length > 0 ? generic_ids.join(',') : '';

        if (!isLoading && $(window).scrollTop() + $(window).height() >= $(document).height() - 100) {
            isLoading = true;

            $.ajax({
                url: ENDPOINT + "?page=" + page,
                datatype: "text", // Assuming your response is in JSON format
                type: "get",
                data:{
                  category_id:main_category_id,
                  medicine_name:medicine_name,
                  company_id:companyIdsString,
                  generic_id:genericIdsString,
                },
                beforeSend: function () {
                    $('.auto-load').show();
                }
            })
            .done(function (response) {
                $("#pagination").html(response.pagination);
                if (response.html == '') {
                    $('.auto-load').html("We don't have more data to display :(");
                    $(window).off('scroll');
                    $('.auto-load').hide();
                    return;
                }
                $('.auto-load').hide();
                $(".ecommerce-products").append(response.html);

                isLoading = false;
            })
            .fail(function (jqXHR, ajaxOptions, thrownError) {
                console.log('Server error occurred');
            });
        }
    }

    // Initial load
    loadMorePosts();


    // Function to check if user has scrolled to the bottom of the page
    function checkScroll() {

        // If the user has scrolled to the bottom, load more data
        if (!isLoading && $(window).scrollTop() + $(window).height() >= $(document).height() - 100) {

          // Find the next page link using the 'rel="next"' attribute
          let nextPageLink = $("#pagination a[rel='next']");
          // Extract the page number from the link's 'href' attribute
          let nextPage = nextPageLink.length ? parseInt(nextPageLink.attr('href').split('page=')[1]) : null;

          console.log(nextPage);


          if (nextPage !== null) {
            loadMorePosts(nextPage);
          }

        }
    }

    // Check for scroll event
    $(window).scroll(function() {
        // Check scroll position every 250 milliseconds to avoid excessive AJAX calls
        clearTimeout($.data(this, 'scrollTimer'));
        $.data(this, 'scrollTimer', setTimeout(checkScroll, 250));
    });

    // // Scroll event handler
    // $(window).scroll(function() {
    //     checkScroll();
    // });

    // Click event handler for category links
    $('.category-link').on('click', function(event) {
        event.preventDefault();

        // Remove active class from all list items
        // $('#category-list li').removeClass('active');

        $('#category-list li').not($(this).parent()).removeClass('active');

        // Add active class to the parent <li> element
        if ($(this).parent().hasClass('active')) {
            $(this).parent().removeClass('active');
        } else {
            $(this).parent().addClass('active');
        }

        const category_id = $(this).data('category-id');
        main_category_id = '';
        main_category_id = category_id;


        // Trigger AJAX call to reload data with reset filters
        loadFilteredData();
    });

  $(".search_keywords").keyup(function(e){
      e.preventDefault();
      
        var search_keywords = $(this).val();
        if(search_keywords != ""){
            $(".search_off").addClass('d-none');
        }else{
            $(".search_off").removeClass('d-none');
        }

        // Trigger AJAX call to reload data with reset filters
        loadFilteredData();
    })

    $("#filterapply").click(function(e){
      e.preventDefault();

      $('.filer_options_overlay').removeClass('visible');
      $('.filer_options_').removeClass('visible');

      // Trigger AJAX call to reload data with reset filters
      loadFilteredData();
    })

    $("#resetfilter").click(function(e){
      e.preventDefault();

        $(".company_id").prop("checked", false);
        $(".generic_id").prop("checked", false);

        $('.filer_options_overlay').removeClass('visible');
        $('.filer_options_').removeClass('visible');

        // Trigger AJAX call to reload data with reset filters
        loadFilteredData();
    })

    function loadFilteredData() {
      var medicine_name = $('.search_keywords').val();
      var company_ids = $('.company_id:checked').map(function() {
          return $(this).val();
      }).get();
      var generic_ids = $('.generic_id:checked').map(function() {
          return $(this).val();
      }).get();

      var companyIdsString = company_ids.length > 0 ? company_ids.join(',') : '';
      var genericIdsString = generic_ids.length > 0 ? generic_ids.join(',') : '';

      $.ajax({
          url: ENDPOINT,
          datatype: "text",
          data: {
              category_id: main_category_id,
              medicine_name: medicine_name,
              company_id: companyIdsString,
              generic_id: genericIdsString,
          },
          type: "get",
          beforeSend: function () {
              $('.auto-load').show();
          }
      })
      .done(function (response) {

          $(".ecommerce-products").empty();
          $("#pagination").html(response.pagination);
          if (response.html == '') {
              $('.auto-load').html("We don't have more data to display :(");
              $('.auto-load').hide();
              return;
          }
          $('.auto-load').hide();
          $(".ecommerce-products").empty().append(response.html);
      })
      .fail(function (jqXHR, ajaxOptions, thrownError) {
          console.log('Server error occurred');
      });
  }

  loadFilteredData();
});
</script>

<script>
  $(document).ready(function(){
    // Function to filter items based on search input within the active tab
    function filterItems(searchTerm) {
        // Convert the search term to lowercase for case-insensitive search
        searchTerm = searchTerm.toLowerCase();

        // Get the ID of the currently active tab pane
        var activeTabPaneId = $('.tab-pane.active').attr('id');

        // Loop through each list item within the active tab pane
        $('#' + activeTabPaneId + ' .search_list_ li').each(function() {
            var text = $(this).text().toLowerCase(); // Get the text content of the list item

            // Check if the search term is found in the list item text
            if (text.indexOf(searchTerm) === -1) {
                $(this).hide(); // Hide the list item if search term is not found
            } else {
                $(this).show(); // Show the list item if search term is found
            }
        });
    }

    // Listen for keyup event on the search input
    $('.filter_key').keyup(function() {
        var searchTerm = $(this).val(); // Get the value of the search input
        filterItems(searchTerm); // Call the filterItems function with the search term
    });
  });

</script>
@endsection