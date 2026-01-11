
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="box-title">Damage Short Product</h5>
                <a href="<?php echo e(route('damage-short-product.create')); ?>" class="btn btn-primary btn-sm mb-10">Add New</a>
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
                                <th>Box Qty</th>
                                <th>Single Qty</th>
                                <th>Total Qty</th>
                                <th>Total Price</th>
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
    <script>
       $(document).ready(function() {
            $('#purchase_table').DataTable({
                processing: true,
                responsive: true,
                serverSide: true,
                destroy: true,
                ajax: {
                    url: "<?php echo e(route('damage-short-product.index')); ?>",
                    type: 'GET',
                    cache: false,
                    data: function(d) {
                        // You can add any additional parameters here if needed
                    }
                },
                columns: [
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'date',
                        name: 'date',
                        render: function(data) {
                            var dateObject = new Date(data);
                            var formattedDate = $.datepicker.formatDate('dd-mm-yy', dateObject);
                            return `${formattedDate}`;
                        }
                    },
                    {
                        data: 'user.name',
                        name: 'user.name'
                    },
                    {
                        data: 'invoice',
                        name: 'invoice'
                    },
                    {
                        data: 'box_quantity',
                        name: 'box_quantity'
                    },
                    {
                        data: 'single_quantity',
                        name: 'single_quantity'
                    },
                    {
                        data: 'total_qty',
                        name: 'total_qty'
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

        });

        $('body').on('click', '.tableDelete', function() {

            var id = $(this).data('id');

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this damage short product!",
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
                        text: 'Please wait while we delete the damage short product',
                        icon: 'info',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    var url = "<?php echo e(route('damage-short-product.destroy', ['damage_short_product' => ':id'])); ?>".replace(':id', id);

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
                                    text: response.message || 'Damage short product has been deleted successfully.',
                                    icon: 'success',
                                    confirmButtonColor: '#3085d6',
                                }).then(() => {
                                    $('#purchase_table').DataTable().ajax.reload();
                                });
                            } else {
                                Swal.fire({
                                    title: 'Error!',
                                    text: response.message || 'Failed to delete damage short product.',
                                    icon: 'error',
                                    confirmButtonColor: '#3085d6',
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            let errorMessage = 'Failed to delete damage short product.';

                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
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
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/damage_short/index.blade.php ENDPATH**/ ?>