<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <table style="width: 300px">
                    <tr>
                        <td><strong>Date Rang</strong></td>
                        <td>:</td>
                        <td><?php echo date('d-m-Y', strtotime($from_date)); ?> - <?php echo date('d-m-Y', strtotime($to_date)); ?></td>
                    </tr>

                </table>
            </div>
            <div class="col-md-2">
                <?php echo Form::open([
                    'url' => 'printcustomerlegderdata',
                    'method' => 'post',
                    'role' => 'form',
                    'class' => 'form-horizontal',
                    'target' => '_blank',
                ]); ?>

                <input type="hidden" name="from_date" value="<?php echo $from_date; ?>">
                <input type="hidden" name="to_date" value="<?php echo $to_date; ?>">
                <input type="hidden" name="customer_id" value="<?php echo $customer_id; ?>">
                <input type="hidden" name="staff_id" value="<?php echo $staff_id; ?>">
                <button type="submit" style="float:right;" class="btn btn-success">Print</button>
                <?php echo Form::close(); ?>

            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>Sl</th>
                        <th>Date</th>
                        <th>Staff</th>
                        <th>Customer</th>
                        <th>Remarks</th>
                        <th>Debit</th>
                        <th>Credit</th>
                        <th>Discount Amount</th>
                        <th>Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $balance = 0; ?>
                    <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $debit = $value->debit ?? 0;
                            $credit = $value->credit ?? 0;
                            $discount = $value->discount ?? 0;

                            // Balance calculation
                            $balance += $debit - ($credit + $discount);
                        ?>
                        <tr>
                            <td><?php echo e($key + 1); ?></td>
                            <td><?php echo e(date('d-m-Y', strtotime($value->transaction_date))); ?></td>
                            <td><?php echo e($value->customer->staff?->name ?? ''); ?></td>
                            <td><?php echo e($value->customer?->full_name ?? ''); ?></td>
                            <td><?php echo e($value->purpose ?? '--'); ?></td>
                            <td><?php echo e(number_format($debit, 2)); ?></td>
                            <td><?php echo e(number_format($credit, 2)); ?></td>
                            <td><?php echo e(number_format($discount, 2)); ?></td>
                            <td><?php echo e(number_format($balance, 2)); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5" style="text-align:right;">Total:</th>
                        <th><?php echo e(number_format($result->sum('debit'), 2)); ?></th>
                        <th><?php echo e(number_format($result->sum('credit'), 2)); ?></th>
                        <th><?php echo e(number_format($result->sum('discount'), 2)); ?></th>
                        <th><?php echo e(number_format($result->sum('debit') - ($result->sum('credit') + $result->sum('discount')), 2)); ?>

                        </th>
                    </tr>
                </tfoot>


            </table>

        </div>
    </div>
</div>
<?php /**PATH E:\laragon\www\msparents\resources\views/report_view/getcustomerlegderdata.blade.php ENDPATH**/ ?>