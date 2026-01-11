
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Opening Stock List</h5>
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
                                <th>Invoice</th>
                                <th>M.Invoice</th>
                                <th>Product</th>
                                <th>Box Size</th>
                                <th>Purchase</th>
                                <th>Box Quantity</th>
                                <th>Single Quantity</th>
                                <th>Total Quantity</th>
                                <th>Sub Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($key + 1); ?></td>
                                    <td style="text-transform:capitalize;">
                                        <?php echo e(date('d-m-Y h:i A', strtotime($value->stock_date))); ?></td>
                                    <td style="text-transform:capitalize;"><?php echo e($value->invoice); ?></td>
                                    <td style="text-transform:capitalize;"><?php echo e($value->manual_invoice); ?></td>
                                    <td style="text-transform:capitalize;"><?php echo e($value->product->product_name); ?></td>
                                    <td style="text-transform:capitalize;"><?php echo e($value->product->box_size); ?></td>
                                    <td style="text-transform:capitalize;"><?php echo e($value->purchase_price); ?></td>
                                    <td style="text-transform:capitalize;">
                                        <?php echo e($value->box_quantity); ?></td>
                                    <td style="text-transform:capitalize;"><?php echo e($value->quantity); ?></td>
                                    <td style="text-transform:capitalize;">
                                        <?php echo e($value->box_quantity * $value->product->box_size + $value->quantity); ?></td>
                                    <td style="text-transform:capitalize;"><?php echo e($value->total_purhcase_price); ?></td>
                                    <td>
                                        <div style="display: flex;gap:10px">
                                            <form method="POST" action="<?php echo e(route('opstock.destroy', $value->id)); ?>">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure to delete this categroy')">Delete</button>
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

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/opening_stock/index.blade.php ENDPATH**/ ?>