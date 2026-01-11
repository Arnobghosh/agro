@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Product List</h5>
                <div>
                    <a href="{{ route('product.create') }}" class="btn btn-primary btn-sm mb-10">Add Product</a>
                    <a href="{{ route('product.import') }}" class="btn btn-info btn-sm mb-10">Import Product</a>
                    <a href="{{ route('product.export') }}" class="btn btn-danger btn-sm mb-10">Export Product</a>
                </div>
            </div>
            <div class="card-body">
                <br>
                @include('components/alert')
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="dt-responsive">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Add By</th>
                                <th>Company</th>
                                <th>Category</th>
                                <th>Name</th>
                                <th>Code</th>
                                <th>Unit</th>
                                <th>Purchase</th>
                                <th>Sale</th>
                                <th>Retail</th>
                                <th>Referral</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $value)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ $value->added_by ? $value->added_by->name : '' }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ $value->company ? $value->company->company_name : '' }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ $value->category ? $value->category->category_name : '' }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->product_name }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->product_code }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->unit ? $value->unit->unit_name : '' }}
                                    </td>
                                    <td style="text-transform:capitalize;">{{ number_format($value->purchase_price, 2) }}
                                    </td>
                                    <td style="text-transform:capitalize;">{{ number_format($value->sale_price, 2) }}
                                    </td>
                                    <td style="text-transform:capitalize;">
                                        {{ number_format($value->retail_price, 2) }}
                                    </td>
                                    <td style="text-transform:capitalize;">
                                        {{ number_format($value->referral_amount, 2) }}
                                    </td>
                                    
                                    <td>
                                        <label class="ui-switch switch-solid switch-success"><input type="checkbox"
                                                onchange="changestatus(event, <?php echo $value->id; ?>)"
                                                <?php if ($value->status == 1) {
                                                    echo 'checked';
                                                } else {
                                                    echo '';
                                                } ?>><span></span></label>
                                    </td>

                                    <td>
                                        <div style="display: flex;gap:5px">
                                            @if ($value->product_colors)
                                                <a href="{{ route('product.colors', $value->id) }}"
                                                    class="btn btn-success btn-sm">Colors</a>
                                            @endif

                                            <a href="{{ route('product.edit', $value->id) }}"
                                                class="btn btn-primary btn-sm">Edit</a>
                                            <form method="POST" action="{{ route('product.destroy', $value->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure to delete this')">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


    </div>
    <!-- END: Page content-->
@endsection
@section('script')
    <script type="text/javascript">
        function changestatus(event, id) {
            event.preventDefault();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                'url': "{{ url('/changeproductstatus') }}",
                'type': 'post',
                'dataType': 'text',
                data: {
                    id: id
                },
                success: function(data) {
                    Swal.fire({
                        title: "Thanks!",
                        text: 'Status Change Successfully.',
                        icon: "success"
                    });
                    return false;
                }
            });
        }
    </script>
@endsection
