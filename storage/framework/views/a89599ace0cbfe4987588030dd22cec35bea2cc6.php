<div class="table-responsive">
    <table class="table table-bordered table-hover w-100" id="dt-responsives">
        <thead class="thead-light">
            <tr>
                <th>SL</th>
                <th>Add By</th>
                <th>Date</th>
                <th>Invoice</th>
                <th>Memo Number</th>
                <th>Purpose</th>
                <th>Debit</th>
                <th>Credit</th>
                <th>Discount</th>
                <th>Balance</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $customer_ledger; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($value->id); ?></td>
                <td style="text-transform:capitalize;"><?php echo e($value->added_by ? $value->added_by->name : 'N/A'); ?></td>
                <td style="text-transform:capitalize;"><?php echo e(date("d-m-Y h:i A", strtotime($value->on_transaction_date))); ?></td>
                <td style="text-transform:capitalize;"><?php echo e($value->sale ? $value->sale->invoice : '--'); ?></td>
                <td style="text-transform:capitalize;"><?php echo e($value->collection ? $value->collection->memo_number : '--'); ?></td>
                <td style="text-transform:capitalize;"><?php echo e($value->purpose); ?></td>
                <td class="text-right" style="text-transform:capitalize;">
                    <?php echo e($value->debit ? number_format($value->debit, 2) : '--'); ?>

                </td>
                <td class="text-right" style="text-transform:capitalize;">
                    <?php echo e($value->credit ? number_format($value->credit, 2) : '--'); ?>

                </td>
                <td class="text-right" style="text-transform:capitalize;">
                    <?php echo e($value->discount ? number_format($value->discount, 2) : '--'); ?>

                </td>
                <td class="text-right font-weight-bold" style="text-transform:capitalize;">
                    <?php echo e(number_format($value->balance, 2)); ?>

                </td>
                <td style="text-transform:capitalize;"><?php echo e($value->remarks ?? '--'); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="11" class="text-center">No ledger records found</td>
            </tr>
            <?php endif; ?>
        </tbody>
        <?php if($customer_ledger->count() > 0): ?>
        <tfoot class="thead-light">
            <tr>
                <th colspan="6" class="text-right">Total:</th>
                <th class="text-right"><?php echo e(number_format($customer_ledger->sum('debit'), 2)); ?></th>
                <th class="text-right"><?php echo e(number_format($customer_ledger->sum('credit'), 2)); ?></th>
                <th class="text-right"><?php echo e(number_format($customer_ledger->sum('discount'), 2)); ?></th>
                <th class="text-right font-weight-bold"><?php echo e(number_format($customer_ledger->last()->balance ?? 0, 2)); ?></th>
                <th></th>
            </tr>
        </tfoot>
        <?php endif; ?>
    </table>
</div>
<?php /**PATH E:\laragon\www\msparents\resources\views/customer/ledger_table.blade.php ENDPATH**/ ?>