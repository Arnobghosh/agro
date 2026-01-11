@extends('layouts.mainweb')
@section('title', 'Profile')
@section('content')
  <!-- main area part start -->
  <main>
    <!-- history area start -->
    <section class="profile_area profile_view_area">
        <div class="container">
            <div class="section_title text-center mt-4">
                <h3 class="title">Profile</h3>
            </div>
            <div class="profile_view_area_main">
            <div class="image">
                <img src="{{ $user->profile_link }}" alt="{{ $user->full_name }}">
            </div>
            <div class="row g-3">
                <div class="col-lg-12">

                    @if(Session::has('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Success</strong> {{ Session::get('success') }}
                            <?php Session::put('success', null) ?>
                        </div>
                    @endif

                    <div class="profile_view_info">
                        <h3 class="title">Profile Details</h3>
                        <table class="table table-borderless">
                        <tbody>
                            <tr>
                            <td>Name</td>
                            <th>{{ $user->full_name }}</th>
                            </tr>
                            <tr>
                            <td>Mobile</td>
                            <th>{{ $user->mobile }}</th>
                            </tr>
                        </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="profile_view_info">
                        <h3 class="title">Shop Details</h3>
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                <td>Shop Name</td>
                                <th>{{ $user->shop_name }}</th>
                                </tr>
                                <tr>
                                <td>Shop Code</td>
                                <th>{{ $user->shop_code }}</th>
                                </tr>
                                <tr>
                                <td>Zone</td>
                                <th>{{ $user->zone->zone_name }}</th>
                                </tr>
                                <tr>
                                <td>Area</td>
                                <th>{{ $user->area->area_name }}</th>
                                </tr>
                                <tr>
                                <td>Address</td>
                                <th>{{ $user->address }}</th>
                                </tr>
                                <tr>
                                <td>License</td>
                                <th>{{ $user->license_no }}</th>
                                </tr>
                                <tr>
                                <td>NID</td>
                                <th>{{ $user->nid_no }}</th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            </div>

            <div class="profile_area_main mt-3">
                <div class="row g-2">
                <div class="col-6">
                    <div class="profile_info_item text-center pending">
                    <h4 class="title">Total Pending</h4>
                    <h4 class="value">ট {{ number_format($total_pending, 2) }}</h4>
                    </div>
                </div>
                <div class="col-6">
                    <div class="profile_info_item text-center confirm">
                    <h4 class="title">Total Confirm</h4>
                    <h4 class="value">ট {{ number_format($total_confirm, 2) }}</h4>
                    </div>
                </div>
                <div class="col-6">
                    <div class="profile_info_item text-center delivery">
                    <h4 class="title">Total Delivery</h4>
                    <h4 class="value">ট {{ number_format($total_delivery, 2) }}</h4>
                    </div>
                </div>
                <div class="col-6">
                    <div class="profile_info_item text-center cancel">
                    <h4 class="title">Total Cancel</h4>
                    <h4 class="value">ট {{ number_format($total_cancel, 2) }}</h4>
                    </div>
                </div>
                <div class="col-6">
                    <div class="profile_info_item text-center cancel">
                    <h4 class="title">Total Return</h4>
                    <h4 class="value">ট {{ number_format($total_order_return, 2) }}</h4>
                    </div>
                </div>
                <div class="col-12">
                    <div class="profile_info_item help">
                    <h5 class="help_title">Help</h5>
                    <h6 class="d-flex gap-2 justify-content-between align-items-center">
                        <span>Hotline</span>
                        <small>{{ $user->zone->hotline_number }}</small>
                    </h6>
                    </div>
                </div>
                <div class="action_button_groups">
                    <a href="{{ URL::to('edit-profile') }}" class="action_btn"><i class="fas fa-pen-alt"></i> Edit Profile</a>
                    <a href="{{ URL::to('change-password') }}" class="action_btn"><i class="fas fa-unlock"></i> Change Password</a>
                    <a href="{{ URL::to('customer-logout') }}" class="action_btn logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
                </div>
            </div>
        </div>

      
    </section>
    <!-- history area end -->
  </main>

  <!-- main area part end -->
@endsection
