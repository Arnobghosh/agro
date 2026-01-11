<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h2>Customer Due List</h2>
            </div>
            <div class="col-md-2">
                <?php echo Form::open([
                    'url' => 'printCustomerdueSummery',
                    'method' => 'post',
                    'role' => 'form',
                    'class' => 'form-horizontal',
                ]); ?>


                <input type="hidden" name="staff_id" value="<?php echo $staff_id; ?>">
                <input type="hidden" name="area_id" value="<?php echo $area_id; ?>">
                <button type="submit" style="float:right;" class="btn btn-success">Print</button>
                <?php echo Form::close(); ?>

            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>Sl</th>
                        <th>Area</th>
                        <th>Staff</th>
                        <th>Customer</th>
                        <th class="text-right">Balance</th>
                    </tr>
                </thead>
                <tbody>

                    <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($key + 1); ?></td>
                            <td><?php echo e($value->area?->name ?? '--'); ?></td>
                            <td><?php echo e($value->staff?->name ?? ''); ?></td>
                            <td><?php echo e($value->full_name ?? ''); ?></td>
                            <td class="text-right"><?php echo e(number_format($value->due_amount, 2)); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" style="text-align:right;">Total:</th>
                        <th class="text-right"><?php echo e(number_format($result->sum('due_amount'), 2)); ?>

                        </th>
                    </tr>
                </tfoot>


            </table>

        </div>
    </div>
</div>
<?php /**PATH E:\laragon\www\msparents\resources\views/report_view/getcustomerduedata.blade.php ENDPATH**/ ?>