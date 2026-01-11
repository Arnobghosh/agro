
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Company List</h5>
                <a href="<?php echo e(route('company.create')); ?>" class="btn btn-primary btn-sm mb-10">Add Company</a>
            </div>
            <div class="card-body">
                <br>
                <?php echo $__env->make('components/alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="dt-responsive">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Company Name</th>
                                <th>Contact Number</th>
                                <th>Address</th>
                                <th>Logo</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($value->id); ?></td>
                                    <td style="text-transform:capitalize;"><?php echo e($value->company_name); ?></td>
                                    <td style="text-transform:capitalize;"><?php echo e($value->contact_number); ?></td>
                                    <td style="text-transform:capitalize;"><?php echo e($value->address); ?></td>
                                    <td>
                                        <img src="<?php echo e(URL::to('public/images/company/' . $value->logo)); ?>" alt=""
                                            width="70" height="50">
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
                                        <a href="<?php echo e(route('company.edit', $value->id)); ?>"
                                            class="btn btn-primary btn-sm">Edit</a>
                                        <form method="POST" action="<?php echo e(route('company.destroy', $value->id)); ?>">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure to delete this company')">Delete</button>
                                        </form>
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
    <script type="text/javascript">
        function changestatus(event, id) {
            event.preventDefault();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                'url': "<?php echo e(url('/changecompanystatus')); ?>",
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
                    // setTimeout(() => {
                    //     location.reload();
                    // }, 3000);
                    return false;
                }
            });
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/product/company/index.blade.php ENDPATH**/ ?>