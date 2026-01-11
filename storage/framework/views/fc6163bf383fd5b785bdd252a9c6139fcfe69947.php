
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Borrow Money Receive List</h5>
                <a href="<?php echo e(route('borrow.receive')); ?>" class="btn btn-primary btn-sm mb-10">Add New</a>
            </div>
            <div class="card-body">
                <br>
                <?php echo $__env->make('components/alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="dt-responsive">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Date</th>
                                <th>Name</th>
                                <th>Mobile</th>
                                <th>Money</th>
                                <th>Remarks</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($value->id); ?></td>
                                    <td style="text-transform:capitalize;">
                                        <?php echo e(date('d-m-Y h:i A', strtotime($value->transaction_date))); ?></td>
                                    <td style="text-transform:capitalize;"><?php echo e($value->borrow->name); ?></td>
                                    <td style="text-transform:capitalize;"><?php echo e($value->borrow->contact_number); ?></td>
                                    <td style="text-transform:capitalize;"><?php echo e(number_format($value->back_amount, 2)); ?></td>
                                    <td style="text-transform: capitalize"><?php echo e($value->remarks); ?></td>
                                    <td>
                                        <div style="display: flex; gap: 5px;">
                                            <form method="POST" action="<?php echo e(route('borrowhistory.destroy', $value->id)); ?>"
                                                class="delete-form">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="button"
                                                    class="btn btn-danger btn-sm delete-borrow">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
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
            // Delete borrow history with SweetAlert2
            $('.delete-borrow').on('click', function(e) {
                e.preventDefault();

                const form = $(this).closest('.delete-form');
                // const borrowerName = form.data('name');
                // const amount = form.data('amount');

                Swal.fire({
                    title: 'Are you sure?',
                    html: `Do you want to delete this borrow transaction?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show loading
                        Swal.fire({
                            title: 'Deleting...',
                            text: 'Please wait',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        // Submit the form
                        form.submit();
                    }
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/borrow_history/borrowreceivehistory.blade.php ENDPATH**/ ?>