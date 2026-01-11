
@php 
    $cart = session()->get('cart', []);
@endphp

@foreach ($result as $items)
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
                <div class="cart_incremente_decrement" id="cart_incremente_decrement_{{ $items->id }}" style="display: block">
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