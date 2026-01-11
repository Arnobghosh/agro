

<?php $__env->startSection('title', 'Payment Report'); ?>

<?php $__env->startSection('report_title', 'Payment Report'); ?>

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

    <?php if($supplier_id): ?>
        <div class="filter-item">
            <span class="filter-label">Supplier:</span>
            <span class="filter-value">
                <?php
                    $product = \App\Models\Supplier::find($supplier_id);
                    echo $product ? $product->supplier_name : 'Unknown Supplier';
                ?>
            </span>
        </div>
    <?php else: ?>
        <div class="filter-item">
            <span class="filter-label">Supplier:</span>
            <span class="filter-value">All Supplier</span>
        </div>
    <?php endif; ?>

    <?php if($user_id): ?>
        <div class="filter-item">
            <span class="filter-label">Staff:</span>
            <span class="filter-value">
                <?php
                    $staff = \App\Models\User::find($user_id);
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

    <?php if($bank_id): ?>
        <div class="filter-item">
            <span class="filter-label">Bank:</span>
            <span class="filter-value">
                <?php
                    $brand = \App\Models\Bank::find($bank_id);
                    echo $brand ? $brand->bank_name . ' ' . $brand->account_name : 'Unknown Bank';
                ?>
            </span>
        </div>
    <?php else: ?>
        <div class="filter-item">
            <span class="filter-label">Bank:</span>
            <span class="filter-value">All Bank</span>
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
                    <th>SL</th>
                    <th>Date</th>
                    <th>Added By</th>
                    <th>Payment No</th>
                    <th>M.Payment</th>
                    <th>Supplier</th>
                    <th>Contact</th>
                    <th>Payment Amount</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $totalPaymentAmount = 0;
                ?>
                <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($item['on_payment_date'])->format('d-m-Y h:i A')); ?></td>
                        <td><?php echo e($item['added_by']['name']); ?></td>
                        <td><?php echo e($item['payment_no']); ?></td>
                        <td><?php echo e($item['manual_number']); ?></td>
                        <td><?php echo e($item['supplier']['supplier_name']); ?></td>
                        <td><?php echo e($item['supplier']['contact_number']); ?></td>
                        <td><?php echo e(number_format($item['payment_amount'], 2)); ?></td>
                        <td><?php echo e($item['remarks']); ?></td>
                    </tr>
                    <?php
                        $totalPaymentAmount += $item['payment_amount'];
                    ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            <?php if(count($result) > 0): ?>
                <tfoot>
                    <tr>
                        <th colspan="7">Total</th>
                        <th><?php echo e(number_format($totalPaymentAmount, 2)); ?></th>
                        <th></th>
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

<?php echo $__env->make('layouts.print_layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/print/printpaymentreport.blade.php ENDPATH**/ ?>