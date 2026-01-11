@extends('layouts.mainweb')
@section('title', 'Notifications')
@section('content')
  @php 
    $setting        = App\Models\Setting::first();
  @endphp
  <!-- main area part start -->
  <main>
    <!-- history area start -->
    <section class="notifications_area pb-2">
      <div class="container">
        <div class="top_title my-4">
          <h3 class="title">Notifications</h3>
          <button class="read_btn">Mark all as read</button>
        </div>
        <div class="notification_list">
            @if(count($data) > 0)
            <ul class="list-unstyled">
                @foreach ($data as $item)
                    <li>
                        <button class="info {{ $item->status == 0 ? 'unread' : '' }}" data-notice-id="{{ $item->id }}">
                            <div class="top_title">
                                <h3 class="title">{{ $item->notification->notice_title }}</h3>
                                <span class="time">{{ \Carbon\Carbon::parse($item->notification->created_at)->diffForHumans() }}</span>
                            </div>
                            <p><?php echo substr($item->notification->notice_details, 0, 130); ?></p>
                        </button>
                    </li>
                @endforeach

            </ul>
            @else
                <div class="row">
                    <div class="col-12 d-flex align-items-center justify-content-center" style="min-height: 50vh;">
                        <h6 class="text-center">No Data Found</h6>
                    </div>
                </div>
            @endif
        </div>
      </div>
    </section>
    <!-- history area end -->
  </main>
  <!-- main area part end -->
@endsection

@section('js')
<script>
    $(".info").click(function(e){
        e.preventDefault();
    
        var notification_id = $(this).data('notice-id');
        $(this).removeClass('unread');

        $.ajaxSetup({
              headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
          });
          $.ajax({
              'url':"{{ url('/changenotificationstatus') }}",
              'type':'get',
              'dataType':'json',
              data:{
                notification_id:notification_id,
              },
              success:function(data)
              {
                $(".notice-icon").empty().append(data);
              }
          });
    })
</script>
@endsection