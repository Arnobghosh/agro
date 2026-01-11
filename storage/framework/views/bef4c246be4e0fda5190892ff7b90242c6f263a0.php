

<?php $__env->startSection('title', 'Borrow Report'); ?>

<?php $__env->startSection('report_title', 'Borrow Report'); ?>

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

    <?php if($borrow_id): ?>
        <div class="filter-item">
            <span class="filter-label">Borrow Person:</span>
            <span class="filter-value">
                <?php
                    $product = \App\Models\Borrow::find($borrow_id);
                    echo $product ? $product->name : 'Unknown Borrow Person';
                ?>
            </span>
        </div>
    <?php else: ?>
        <div class="filter-item">
            <span class="filter-label">Borrow Person:</span>
            <span class="filter-value">All Borrow Person</span>
        </div>
    <?php endif; ?>



    <?php if($bank_id): ?>
        <div class="filter-item">
            <span class="filter-label">Bank:</span>
            <span class="filter-value">
                <?php
                    $brand = \App\Models\Bank::find($bank_id);
                    echo $brand ? $brand->bank_name . ' ' . $brand->account_name : 'Unknown Brand';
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
                    <th>Name</th>
                    <th>Mobile</th>
                    <th>Type</th>
                    <th>Send Money</th>
                    <th>Receive Money</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($key + 1); ?></td>
                        <td style="text-transform:capitalize;">
                            <?php echo e(date('d-m-Y h:i A', strtotime($value->transaction_date))); ?></td>
                        <td style="text-transform:capitalize;"><?php echo e($value->borrow->name); ?></td>
                        <td style="text-transform:capitalize;"><?php echo e($value->borrow->contact_number); ?></td>
                        <td style="text-transform:capitalize;">
                            <?php echo e($value->bank_id == 0 ? 'Cash' : $value->bank->account_name); ?></td>
                        <td style="text-transform:capitalize;"><?php echo e(number_format($value->to_lend, 2)); ?></td>
                        <td style="text-transform:capitalize;"><?php echo e(number_format($value->back_amount, 2)); ?></td>
                        <td style="text-transform: capitalize"><?php echo e($value->remarks); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            <?php if(count($result) > 0): ?>
                <tfoot>
                    <tr>
                        <td colspan="5"><strong>Total:</strong></td>
                        <td><strong><?php echo e(number_format($result->sum('to_lend'), 2)); ?></strong></td>
                        <td><strong><?php echo e(number_format($result->sum('back_amount'), 2)); ?></strong></td>
                        <td></td> <!-- Remarks column -->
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

<?php echo $__env->make('layouts.print_layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/print/printborrowreportview.blade.php ENDPATH**/ ?>