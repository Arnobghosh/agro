
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title"> Damage Return List</h5>
                <a href="<?php echo e(route('damage-return.create')); ?>" class="btn btn-primary btn-sm mb-10"> Damage Return</a>
            </div>
            <div class="card-body">
                <?php echo $__env->make('components/alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="damage-return-table">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Date</th>
                                <th>Invoice</th>
                                <th>Company</th>
                                <th>Supplier</th>
                                <th>Total Quantity</th>
                                <th>Total Price</th>
                                <th>Note</th>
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
    <script type="text/javascript">
        $(document).ready(function() {
            // Initialize DataTable
            var table = $('#damage-return-table').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: {
                    url: "<?php echo e(route('damage-return.index')); ?>",
                    type: 'GET',
                    cache: false,
                },
                columns: [
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'date',
                        name: 'sale_date'
                    },
                    {
                        data: 'invoice',
                        name: 'invoice'
                    },
                    {
                        data: 'company_name',
                        name: 'company.company_name'
                    },
                    {
                        data: 'supplier_name',
                        name: 'supplier.supplier_name'
                    },
                    {
                        data: 'total_qty',
                        name: 'total_qty'
                    },
                    {
                        data: 'total_price',
                        name: 'total_price'
                    },
                    {
                        data: 'note',
                        name: 'note'
                    },
                    {
                        data: 'status',
                        name: 'return_status',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],
                lengthMenu: [
                    [25, 50, 100, 500, -1],
                    [25, 50, 100, 500, 'All']
                ],
                pageLength: 25,
                order: [[1, 'desc']]
            });

            // Handle delete button click with enhanced SweetAlert
            $('body').on('click', '.tableDelete', function(e) {
                e.preventDefault();

                const id = $(this).data('id');

                Swal.fire({
                    title: '<i class="fa fa-exclamation-triangle" style="color: #f39c12;"></i> Are you sure?',
                    html: 'Do you want to delete this <strong>damage return</strong>?<br><small>You won\'t be able to revert this action!</small>',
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
                            html: 'Please wait while we delete the damage return.<br><small>This may take a moment...</small>',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            showConfirmButton: false,
                            customClass: {
                                popup: 'animated fadeIn'
                            },
                            background: '#fff',
                            backdrop: 'rgba(0,0,0,0.4)'
                        });

                        // Submit delete request via AJAX
                        $.ajax({
                            url: "<?php echo e(route('damage-return.destroy', ':id')); ?>".replace(':id', id),
                            type: 'POST',
                            data: {
                                '_method': 'DELETE',
                                '_token': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if (response.status === 'success') {
                                    Swal.fire({
                                        title: '<i class="fa fa-check-circle" style="color: #28a745;"></i> Deleted!',
                                        html: `<strong>${response.message}</strong>`,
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
                                        table.ajax.reload(null, false);
                                    });
                                } else {
                                    Swal.fire({
                                        title: '<i class="fa fa-times-circle" style="color: #dc3545;"></i> Error!',
                                        html: `<strong>${response.message}</strong>`,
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
                            error: function(xhr) {
                                let errorMessage = 'Failed to delete damage return.';
                                
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    errorMessage = xhr.responseJSON.message;
                                } else if (xhr.status === 404) {
                                    errorMessage = 'Damage return not found.';
                                } else if (xhr.status === 403) {
                                    errorMessage = 'You don\'t have permission to delete this damage return.';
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
                            html: '<strong>Damage return deletion has been cancelled.</strong><br><small>Your data is safe!</small>',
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
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/damage-return/index.blade.php ENDPATH**/ ?>