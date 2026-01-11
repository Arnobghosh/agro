
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Purchase List</h5>
            </div>
            <div class="card-body">
                <br>
                <?php echo $__env->make('components/alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="purchase_table">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Date</th>
                                <th>Added By</th>
                                <th>Invoice</th>
                                <th>Supplier</th>
                                <th>Total Payable</th>
                                <th>Total Payment</th>
                                <th>Discount</th>
                                <th>Total Quantity</th>
                                <th>Remarks</th>
                                <th>Action</th>
                            </tr>
                        </thead>


                    </table>
                </div>
            </div>
        </div>


    </div>
    <!-- END: Page content-->
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
    <script>
        $('#purchase_table').DataTable({
            processing: true,
            responsive: true,
            serverSide: true,
            destroy: true,
            ajax: {
                url: "<?php echo e(route('purchase.data')); ?>",
                type: 'GET',
                cache: false,
                data: function(d) {


                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'on_purhcase_date',
                    name: 'on_purhcase_date',
                    render: function(data) {
                        // Convert the date string to a JavaScript Date object
                        var dateObject = new Date(data);
                        // Format the date using desired format
                        var formattedDate = $.datepicker.formatDate('dd-mm-yy', dateObject);
                        // Get hours and minutes
                        var hours = dateObject.getHours();
                        var minutes = ('0' + dateObject.getMinutes()).slice(-2);
                        // Set AM or PM
                        var ampm = hours >= 12 ? 'PM' : 'AM';
                        // Convert hours from 24-hour to 12-hour format
                        hours = hours % 12;
                        hours = hours ? hours : 12; // Handle midnight (0 hours)
                        // Combine date, time, and AM/PM
                        var formattedDateTime = formattedDate + ' ' + hours + ':' + minutes + ' ' +
                            ampm; // Example: 20-03-2024 03:30 PM
                        return formattedDateTime;
                    }
                },
                {
                    data: 'added_by.name',
                    name: 'added_by.name'
                },
                {
                    data: 'invoice',
                    name: 'invoice'
                },
                {
                    data: 'supplier.supplier_name',
                    name: 'supplier.supplier_name'
                },
                {
                    data: 'payable_amount',
                    name: 'payable_amount'
                },
                {
                    data: 'payment_amount',
                    name: 'payment_amount'
                },
                {
                    data: 'discount_amount',
                    name: 'discount_amount'
                },
                {
                    data: 'total_purchase_quantity',
                    name: 'total_purchase_quantity',
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'remarks',
                    name: 'remarks',
                },
                {
                    data: 'action',
                    name: 'action'
                }
            ]
        });

        $('body').on('click', '.tableDelete', function() {

            var id = $(this).data('id');

            Swal.fire({
                title: "Do you want to delete this invoice ?",
                showDenyButton: true,
                confirmButtonText: "Save",
                denyButtonText: `Cancel`
            }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {

                    // Assuming 'id' is properly defined before this code block
                    var url = "<?php echo e(route('purchase.destroy', ['purchase' => ':id'])); ?>".replace(':id', id);

                    $.ajax({
                        url: url,
                        type: 'DELETE', // Correct the method type to 'DELETE'
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {

                            if (response.status == "success") {
                                // Handle success response here, if needed
                                Swal.fire(`${response.message}`, "", "success");
                                setTimeout(() => {
                                    location.reload();
                                }, 3000);
                            } else {
                                Swal.fire(`${response.message}`, "", "error");
                            }

                        },
                        error: function(xhr, status, error) {
                            // Handle errors or failures in the AJAX request
                            console.error(xhr.responseText);
                            Swal.fire("Failed to delete purchase record", "", "error");
                        }
                    });

                } else if (result.isDenied) {
                    Swal.fire("Delete Cancel Successfully", "", "info");
                }
            });
        });
        $('body').on('click', '.tableRestore', function() {

            var id = $(this).data('id');

            Swal.fire({
                title: "Do you want to restore this invoice ?",
                showDenyButton: true,
                confirmButtonText: "Save",
                denyButtonText: `Cancel`
            }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {

                    // Assuming 'id' is properly defined before this code block
                    var url = "<?php echo e(route('purchase.restore', ':id')); ?>".replace(':id', id);

                    $.ajax({
                        url: url,
                        type: 'get', // Correct the method type to 'DELETE'
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {

                            if (response.status == "success") {
                                // Handle success response here, if needed
                                Swal.fire(`${response.message}`, "", "success");
                                setTimeout(() => {
                                    location.reload();
                                }, 3000);
                            } else {
                                Swal.fire(`${response.message}`, "", "error");
                            }

                        },
                        error: function(xhr, status, error) {
                            // Handle errors or failures in the AJAX request
                            console.error(xhr.responseText);
                            Swal.fire("Failed to delete purchase record", "", "error");
                        }
                    });

                } else if (result.isDenied) {
                    Swal.fire("Restore Cancel Successfully", "", "info");
                }
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/purchase/index.blade.php ENDPATH**/ ?>