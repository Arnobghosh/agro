

<?php $__env->startSection('title', 'Customer Ledger Report'); ?>

<?php $__env->startSection('report_title', 'Customer Ledger Report'); ?>

<?php $__env->startSection('filters'); ?>
    <div class="filter-item">
        <span class="filter-label">Date Range:</span>
        <span class="filter-value">
            <?php if($from_date && $to_date): ?>
                <?php echo e($from_date); ?> to <?php echo e($to_date); ?>

            <?php else: ?>
                All Dates
            <?php endif; ?>
        </span>
    </div>

    <?php if($customer_id): ?>
        <div class="filter-item">
            <span class="filter-label">Customer:</span>
            <span class="filter-value">
                <?php
                    $product = \App\Models\Customer::find($customer_id);
                    echo $product ? $product->full_name : 'Unknown Customer';
                ?>
            </span>
        </div>
    <?php else: ?>
        <div class="filter-item">
            <span class="filter-label">Customer:</span>
            <span class="filter-value">All Customer</span>
        </div>
    <?php endif; ?>

    <?php if($staff_id): ?>
        <div class="filter-item">
            <span class="filter-label">Staff:</span>
            <span class="filter-value">
                <?php
                    $staff = \App\Models\User::find($staff_id);
                    echo $staff ? $staff->name : 'Unknown Staff';
                ?>
            </span>
        </div>
    <?php else: ?>
        <div class="filter-item">
            <span class="filter-label">Staff:</span>
            <span class="filter-value">All Staff</span>
        </div>
    <?php endif; ?>

    <div class="filter-item">
        <span class="filter-label">Total Records:</span>
        <span class="filter-value"><?php echo e(count($result)); ?></span>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="table-container">
        <table class="print-table">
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
            <?php if(count($result) > 0): ?>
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
            <?php endif; ?>
        </table>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
    <script>
        // Auto print when page loads
        window.onload = function() {
            window.print();
        };

        // Handle print dialog close
        window.onafterprint = function() {
            window.close();
        };
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.print_layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/print/printcustomerlegderdata.blade.php ENDPATH**/ ?>