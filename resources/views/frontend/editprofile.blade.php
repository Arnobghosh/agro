@extends('layouts.mainweb')
@section('title', 'Edit Profile')
@section('content')
<!-- main area part start -->
  <main>
    <!-- registration area start -->
    <section class="registration registration_layout">
      <div class="container">
        <div class="top_info">
          <h1 class="title">Edit Profile</h1>
        </div>
        <form action="{{ route('webcustomerupdate') }}" method="post" enctype="multipart/form-data">
            @csrf
          <div class="row gy-2 gx-2">
            <div class="col-lg-12">
              <div class="input_fields">
                <div class="input_groups">
                  <input type="text" name="full_name" value="{{ $user->full_name }}" required>
                </div>
                @if ($errors->has('full_name'))
                    <small class="text-danger ps-3">{{ $errors->first('full_name') }}</small> 
                @endif
                
              </div>
            </div>
            <div class="col-lg-12">
              <div class="input_fields">

                <div class="input_groups">
                  <input type="number" name="mobile" value="{{ $user->mobile }}" required>
                </div>
                @if ($errors->has('mobile'))
                    <small class="text-danger ps-3">{{ $errors->first('mobile') }}</small> 
                @endif
              </div>
            </div>
            <div class="col-lg-12">
              <div class="input_fields">
                <div class="input_groups">
                  <input type="text" placeholder="Shop Name *" name="shop_name" value="{{ $user->shop_name }}" required>
                </div>
                @if ($errors->has('shop_name'))
                    <small class="text-danger ps-3">Shop name is required</small> 
                @endif
              </div>
            </div>
            <div class="col-lg-12">
              <div class="input_fields">
                <div class="input_groups">
                  <input type="text" placeholder="Address *" name="address" value="{{ $user->address }}" required>
                </div>
                @if ($errors->has('shop_name'))
                    <small class="text-danger ps-3">Address is required</small> 
                @endif
              </div>
            </div>
            <div class="col-6">
              <div class="input_fields">
                <div class="input_groups">
                  <input type="text" placeholder="License" name="license_no" value="{{ $user->license_no }}">
                </div>
              </div>
            </div>
            <div class="col-6">
              <div class="input_fields">
                <div class="input_groups">
                  <input type="text" placeholder="NID" name="nid_no" value="{{ $user->nid_no }}">
                </div>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="input_groups">
                <label for="profile">Select an image</label>
                <input type="file" class="d-none" id="profile" name="image">
                @if ($errors->has('image'))
                    <small class="text-danger ps-3">{{ $errors->first('image') }}</small> 
                @endif
              </div>
            </div>
            <div class="col-lg-12">
              <div class="button_groups submit_btn">
                <button>Update</button>
              </div>
            </div>
          </div>
        </form>
      </div>
    </section>
    <!-- registration area end -->
  </main>
  <!-- main area part end -->
@endsection