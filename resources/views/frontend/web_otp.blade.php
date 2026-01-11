@extends('layouts.webauth')
@section('content')
  <!-- main area part start -->
  <main>
    <!-- registration area start -->
    <section class="otp_area">
      <div class="container">
        <div class="d-flex flex-column otp_wrap">
          <div class="top_info">
            <h1 class="title">Verify your phone number</h1>
            <p>An OTP is sent to <b>{{ Auth::user()->mobile }}</b>. Please enter the otp here.</p>

          </div>
          <form action="{{ route('webotpverify') }}" method="get">
            @csrf
            <div class="row gy-2">
              <div class="col-lg-12">
                <div class="input_groups">
                  <div class="otp_input_groups">
                    <div class="input_field">
                      <input type="number" name="otp_codes[]" maxlength="1" required>
                    </div>
                    <div class="input_field">
                      <input type="number" name="otp_codes[]" maxlength="1" required>
                    </div>
                    <div class="input_field">
                      <input type="number" name="otp_codes[]" maxlength="1" required>
                    </div>
                    <div class="input_field">
                      <input type="number" name="otp_codes[]" maxlength="1" required>
                    </div>
                    <div class="input_field">
                      <input type="number" name="otp_codes[]" maxlength="1" required>
                    </div>
                    <div class="input_field">
                      <input type="number" name="otp_codes[]" maxlength="1" required>
                    </div>
                  </div>
                </div>
                @if (Session::has('failed'))
                    <p class="text-danger mt-2">Invalid OTP code.</p>
                    {{ Session::put('failed', null) }}
                @endif

              </div>
              <div class="col-lg-12">
                <div class="button_groups">
                  <button type="submit">Verify</button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </section>
    <!-- registration area end -->
  </main>
  <!-- main area part end -->
@endsection
@section('js')

  <script>
        $('#loader').removeAttr( 'style' );
            $.ajaxSetup({
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            'url':"{{ url('/api/verify-otp') }}",
            'type':'get',
            'dataType':'json',
            data:{
                percentage:percentage,
            },
            success:function(data)
            {
                if(data =='f1'){
                    $('#loader').attr("style", "display: none;");
                }else{
                    $('#loader').attr("style", "display: none;");
                    $('#get_content').html(data);
                }
            }
        });
  </script>

@endsection
