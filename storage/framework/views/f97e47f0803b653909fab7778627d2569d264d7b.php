
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Supplier List</h5>
                <a href="<?php echo e(route('supplier.create')); ?>" class="btn btn-primary btn-sm mb-10">Add Supplier</a>
            </div>
            <div class="card-body">
                <br>
                <?php echo $__env->make('components/alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="dt-responsive">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Add By</th>
                                <th>Name</th>
                                <th>Contact Number</th>
                                <th>Address</th>
                                <th>Logo</th>
                                <th>Due</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr> 
                                <td><?php echo e($value->id); ?></td>
                                <td style="text-transform:capitalize;"><?php echo e($value->added_by ? $value->added_by->name : ''); ?></td>
                                <td style="text-transform:capitalize;"><?php echo e($value->supplier_name); ?></td>
                                <td style="text-transform:capitalize;"><?php echo e($value->contact_number); ?></td>
                                <td style="text-transform:capitalize;"><?php echo e($value->address); ?></td>
                                <td style="text-transform:capitalize;">
                                    <?php if($value->logo): ?>
                                        <img src="<?php echo e(URL::to('public/images/supplier/'.$value->logo)); ?>" alt="" width="50" height="50">
                                    <?php endif; ?>
                                </td>
                                <td style="text-transform:capitalize;"><?php echo e(number_format($value->due_amount, 4)); ?></td>
                                <td>
                                    <div style="display: flex;gap:5px">
                                        <a href="<?php echo e(route('supplier.show', $value->id)); ?>" class="btn btn-success btn-sm">Ledger</a>
                                        <a href="<?php echo e(route('supplier.edit', $value->id)); ?>" class="btn btn-primary btn-sm">Edit</a>
                                        <form method="POST" action="<?php echo e(route('supplier.destroy', $value->id)); ?>">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete this')">Delete</button>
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
<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/supplier/index.blade.php ENDPATH**/ ?>