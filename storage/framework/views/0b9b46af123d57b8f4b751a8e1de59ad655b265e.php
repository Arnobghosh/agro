
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Daily Sale List</h5>
                <a href="<?php echo e(route('sale.create')); ?>" class="btn btn-primary btn-sm mb-10">Create Sale</a>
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
                                <th>Area</th>
                                <th>Staff</th>
                                <th>Invoice</th>
                                <th>Total Qty</th>
                                <th>Total Amount</th>
                                <th>Return Value</th>
                                <th>Total Damage</th>
                                <th>Damage Value</th>
                                <th>Collection</th>
                                <th>Status</th>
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
                url: "<?php echo e(route('sale.data')); ?>",
                type: 'GET',
                cache: false,
                data: function(d) {

                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    searchable: false,
                    orderable: false,
                },
                {
                    data: 'on_sale_date',
                    name: 'on_sale_date',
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
                    data: 'area.name',
                    name: 'area.name'
                },
                {
                    data: 'staff.name',
                    name: 'staff.name'
                },
                {
                    data: 'invoice',
                    name: 'invoice'
                },
                // {
                //     data: 'manual_invoice',
                //     name: 'manual_invoice'
                // },
                {
                    data: 'total_sale_quantity',
                    name: 'total_sale_quantity',
                    render: function(data, type, row) {
                        return (row.total_sale_quantity || 0);
                    }
                },
                // {
                //     data: 'total_free_quantity',
                //     name: 'total_free_quantity',
                //     render: function(data, type, row) {
                //         return (row.total_free_quantity || 0) - (row.total_return_free_quantity || 0);
                //     }
                // },
                {
                    data: 'total_amount',
                    name: 'total_amount',
                    render: function(data, type, row) {
                        let value = (row.total_amount || 0) - (row.discount_amount || 0);
                        return value.toFixed(2);
                    }
                },
                // {
                //     data: 'total_discount',
                //     name: 'total_discount'
                // },
                {
                    data: 'total_return_amount',
                    name: 'total_return_amount',
                    render: function(data) {
                        return (parseFloat(data) || 0).toFixed(2);
                    }
                },
                {
                    data: 'total_damage_quantity',
                    name: 'total_damage_quantity'
                },
                {
                    data: 'total_damage_amount',
                    name: 'total_damage_amount',
                    render: function(data) {
                        return (parseFloat(data) || 0).toFixed(2);
                    }
                },
                {
                    data: 'collection_amount',
                    name: 'collection_amount',
                    render: function(data) {
                        return (parseFloat(data) || 0).toFixed(2);
                    }
                },
                {
                    data: 'main_status',
                    name: 'main_status'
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
                title: "Do you want to delete this invoice?",
                text: "This action cannot be undone.",
                icon: "warning",               // <-- added warning icon
                showCancelButton: true,        // show cancel instead of deny
                confirmButtonText: "Yes, delete",
                cancelButtonText: "Cancel",
                confirmButtonColor: "#d33",
                reverseButtons: true
            }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {

                    // Assuming 'id' is properly defined before this code block
                    var url = "<?php echo e(route('sale.destroy', ['sale' => ':id'])); ?>".replace(':id', id);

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
                            Swal.fire("Failed to delete sale record", "", "error");
                        }
                    });

                } else if (result.isDenied) {
                    Swal.fire("Delete Cancel Successfully", "", "info");
                }
            });

        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/sale/index.blade.php ENDPATH**/ ?>