
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title"> Damage Product List</h5>
                <a href="<?php echo e(route('damage.create')); ?>" class="btn btn-primary btn-sm mb-10">Add Damage</a>
            </div>
            <div class="card-body">
                <?php echo $__env->make('components/alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="damage-table">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Add By</th>
                                <th>Date</th>
                                <th>Invoice</th>
                                <th>Product</th>
                                <th>Company</th>
                                <th>Purchase Price</th>
                                <th>Box Size</th>
                                <th>S.Quantity</th>
                                <th>B.Quantity</th>
                                <th>T.Quantity</th>
                                <th>T.Price</th>
                                <th>Note</th>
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
            $('#damage-table').DataTable({
                processing: true,
                responsive: true,
                serverSide: true,
                destroy: true,
                ajax: {
                    url: "<?php echo e(route('damage.index')); ?>",
                    type: 'GET',
                    cache: false
                },
                columns: [
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'user.name',
                        name: 'user.name',
                        render: function(data) {
                            return data ? data : '--';
                        }
                    },
                    {
                        data: 'damage_date',
                        name: 'damage_date',
                        render: function(data) {
                            if (data) {
                                var dateObject = new Date(data);
                                return $.datepicker.formatDate('dd-mm-yy', dateObject);
                            }
                            return '--';
                        }
                    },
                    {
                        data: 'invoice',
                        name: 'invoice',
                        render: function(data) {
                            return data ? data : '--';
                        }
                    },
                    {
                        data: 'product.product_name',
                        name: 'product.product_name',
                        render: function(data) {
                            return data ? data : '--';
                        }
                    },
                    {
                        data: 'company.company_name',
                        name: 'company.company_name',
                        render: function(data) {
                            return data ? data : '--';
                        }
                    },
                    {
                        data: 'purchase_price',
                        name: 'purchase_price',
                        render: function(data) {
                            return parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        data: 'box_size',
                        name: 'box_size'
                    },
                    {
                        data: 'single_quantity',
                        name: 'single_quantity'
                    },
                    {
                        data: 'box_quantity',
                        name: 'box_quantity'
                    },
                    {
                        data: 'total_quantity',
                        name: 'total_quantity'
                    },
                    {
                        data: 'total_price',
                        name: 'total_price',
                        render: function(data) {
                            return parseFloat(data).toFixed(2);
                        }
                    },
                    {
                        data: 'note',
                        name: 'note',
                        render: function(data) {
                            return data ? data : '--';
                        }
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            // Delete confirmation with SweetAlert2
            $('body').on('click', '.tableDelete', function() {
                var id = $(this).data('id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this damage record!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show loading state
                        Swal.fire({
                            title: 'Deleting...',
                            text: 'Please wait while we delete the damage record',
                            icon: 'info',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            showConfirmButton: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        var url = "<?php echo e(route('damage.destroy', ['damage' => ':id'])); ?>".replace(':id', id);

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
                                        title: 'Deleted!',
                                        text: response.message || 'Damage record has been deleted successfully.',
                                        icon: 'success',
                                        confirmButtonColor: '#3085d6',
                                    }).then(() => {
                                        $('#damage-table').DataTable().ajax.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        title: 'Error!',
                                        text: response.message || 'Failed to delete damage record.',
                                        icon: 'error',
                                        confirmButtonColor: '#3085d6',
                                    });
                                }
                            },
                            error: function(xhr, status, error) {
                                let errorMessage = 'Failed to delete damage record.';
                                
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    errorMessage = xhr.responseJSON.message;
                                    if (xhr.responseJSON.error) {
                                        errorMessage += '\n' + xhr.responseJSON.error;
                                    }
                                } else if (xhr.responseText) {
                                    try {
                                        const response = JSON.parse(xhr.responseText);
                                        errorMessage = response.message || errorMessage;
                                    } catch (e) {
                                        // Keep default error message
                                    }
                                }
                                
                                Swal.fire({
                                    title: 'Error!',
                                    text: errorMessage,
                                    icon: 'error',
                                    confirmButtonColor: '#3085d6',
                                });
                            }
                        });
                    }
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/damage/index.blade.php ENDPATH**/ ?>