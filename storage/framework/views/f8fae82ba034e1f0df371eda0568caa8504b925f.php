
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Daily Sale List</h5>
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
                                <th>Customer</th>
                                <th>Invoice</th>
                                <th>Sale Type</th>
                                <th>Total Sale Amount</th>
                                <th>Sale Qty</th>
                                <th>Discount</th>
                                <th>Collection</th>
                                <th>Free Qty</th>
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
                url: "<?php echo e(route('local_sale.data')); ?>",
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
                    data: 'sale_date',
                    name: 'sale_date',
                    render: function(data) {
                        // Convert the date string to a JavaScript Date object
                        var dateObject = new Date(data);
                        // Format the date using desired format
                        var formattedDate = $.datepicker.formatDate('dd-mm-yy', dateObject);
                        var formattedDateTime = formattedDate;
                        return formattedDateTime;
                    }
                },
                {
                    data: 'added_by.name',
                    name: 'added_by.name'
                },
                {
                    data: 'customer.full_name',
                    name: 'customer.full_name',
                    render: function(data, type, row) {
                        return data ? data + " " + (row.customer.mobile || '') : 'Walk-in Customer';
                    }
                },
                {
                    data: 'invoice',
                    name: 'invoice'
                },
                {
                    data: 'sales_type',
                    name: 'sales_type',
                    render: function(data) {
                        return data == 1 ? "Whole Sale " : "Retail Sale";
                    }
                },
                {
                    data: 'total_amount',
                    name: 'total_amount'
                },
                {
                    data: 'total_quantity',
                    name: 'total_quantity'
                },
                {
                    data: 'total_discount',
                    name: 'total_discount'
                },
                {
                    data: 'collection_amount',
                    name: 'collection_amount'
                },
                {
                    data: 'total_free_quantity',
                    name: 'total_free_quantity'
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
                title: '<i class="fa fa-exclamation-triangle" style="color: #f39c12;"></i> Are you sure?',
                html: 'Do you want to delete this <strong>invoice</strong>?<br><small>You won\'t be able to revert this action!</small>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: '<i class="fa fa-trash"></i> Yes, delete it!',
                cancelButtonText: '<i class="fa fa-times"></i> Cancel',
                buttonsStyling: true,
                customClass: {
                    popup: 'animated bounceIn',
                    confirmButton: 'btn btn-danger',
                    cancelButton: 'btn btn-secondary'
                },
                background: '#fff',
                backdrop: 'rgba(0,0,0,0.4)'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading state with Font Awesome spinner
                    Swal.fire({
                        title: '<i class="fa fa-spinner fa-spin" style="color: #3085d6;"></i> Deleting...',
                        html: 'Please wait while we delete the invoice.<br><small>This may take a moment...</small>',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        customClass: {
                            popup: 'animated fadeIn'
                        },
                        background: '#fff',
                        backdrop: 'rgba(0,0,0,0.4)'
                    });

                    var url = "<?php echo e(route('local-sale.destroy', ['local_sale' => ':id'])); ?>".replace(':id', id);

                    $.ajax({
                        url: url,
                        type: 'DELETE',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.status == "success") {
                                Swal.fire({
                                    title: '<i class="fa fa-check-circle" style="color: #28a745;"></i> Deleted!',
                                    html: `<strong>${response.message || 'Invoice has been deleted successfully.'}</strong>`,
                                    icon: 'success',
                                    confirmButtonColor: '#28a745',
                                    confirmButtonText: '<i class="fa fa-check"></i> OK',
                                    timer: 3000,
                                    timerProgressBar: true,
                                    customClass: {
                                        popup: 'animated bounceIn',
                                        confirmButton: 'btn btn-success'
                                    },
                                    background: '#fff',
                                    backdrop: 'rgba(0,0,0,0.4)'
                                }).then(() => {
                                    // Reload DataTable for better UX
                                    $('#purchase_table').DataTable().ajax.reload(null, false);
                                });
                            } else {
                                Swal.fire({
                                    title: '<i class="fa fa-times-circle" style="color: #dc3545;"></i> Error!',
                                    html: `<strong>${response.message || 'Failed to delete invoice.'}</strong>`,
                                    icon: 'error',
                                    confirmButtonColor: '#dc3545',
                                    confirmButtonText: '<i class="fa fa-times"></i> Close',
                                    customClass: {
                                        popup: 'animated shake',
                                        confirmButton: 'btn btn-danger'
                                    },
                                    background: '#fff',
                                    backdrop: 'rgba(0,0,0,0.4)'
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);

                            let errorMessage = 'Failed to delete invoice.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            } else if (xhr.status === 404) {
                                errorMessage = 'Invoice not found.';
                            } else if (xhr.status === 403) {
                                errorMessage = 'You don\'t have permission to delete this invoice.';
                            } else if (xhr.status === 500) {
                                errorMessage = 'Server error occurred. Please try again.';
                            }

                            Swal.fire({
                                title: '<i class="fa fa-exclamation-circle" style="color: #dc3545;"></i> Error!',
                                html: `<strong>${errorMessage}</strong><br><small>Please try again or contact support.</small>`,
                                icon: 'error',
                                confirmButtonColor: '#dc3545',
                                confirmButtonText: '<i class="fa fa-times"></i> Close',
                                customClass: {
                                    popup: 'animated shake',
                                    confirmButton: 'btn btn-danger'
                                },
                                background: '#fff',
                                backdrop: 'rgba(0,0,0,0.4)'
                            });
                        }
                    });

                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    Swal.fire({
                        title: '<i class="fa fa-info-circle" style="color: #17a2b8;"></i> Cancelled',
                        html: '<strong>Invoice deletion has been cancelled.</strong><br><small>Your data is safe!</small>',
                        icon: 'info',
                        confirmButtonColor: '#17a2b8',
                        confirmButtonText: '<i class="fa fa-check"></i> OK',
                        timer: 2000,
                        timerProgressBar: true,
                        customClass: {
                            popup: 'animated fadeIn',
                            confirmButton: 'btn btn-info'
                        },
                        background: '#fff',
                        backdrop: 'rgba(0,0,0,0.4)'
                    });
                }
            });

        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/local_sale/index.blade.php ENDPATH**/ ?>