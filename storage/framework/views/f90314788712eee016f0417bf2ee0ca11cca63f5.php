

<?php $__env->startSection('title', 'Damage Return Report'); ?>

<?php $__env->startSection('report_title', 'Damage Return Report'); ?>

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

    <?php if($product_id): ?>
        <div class="filter-item">
            <span class="filter-label">Product:</span>
            <span class="filter-value">
                <?php
                    $product = \App\Models\Product::find($product_id);
                    echo $product ? $product->product_name : 'Unknown Product';
                ?>
            </span>
        </div>
    <?php else: ?>
        <div class="filter-item">
            <span class="filter-label">Product:</span>
            <span class="filter-value">All Products</span>
        </div>
    <?php endif; ?>
    <?php if($brand_id): ?>
        <div class="filter-item">
            <span class="filter-label">Company:</span>
            <span class="filter-value">
                <?php
                    $product = \App\Models\Company::find($brand_id);
                    echo $product ? $product->company_name : 'Unknown Company';
                ?>
            </span>
        </div>
    <?php else: ?>
        <div class="filter-item">
            <span class="filter-label">Company:</span>
            <span class="filter-value">All Company</span>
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
                    <th>Supplir Name</th>
                    <th>Claim No</th>
                    <th>Details</th>
                    <th>Amount</th>
                    <th>Adjust Amount </th>
                    <th>Pending Amount </th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $totalPaymentAmount = 0;
                    $totalAdjustAmount = 0;
                ?>
                <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($item['adjusted_date'])->format('d-m-Y')); ?></td>
                        <td><?php echo e($item['supplier']['supplier_name']); ?></td>
                        <td><?php echo e($item['claim_number']); ?></td>
                        <td><?php echo e($item['claim_details']); ?></td>
                        <td><?php echo e($item['claim_amount']); ?></td>
                        <td><?php echo e($item['adjusted_amount']); ?></td>
                        <td><?php echo e($item['claim_amount'] - $item['adjusted_amount']); ?></td>
                        <td><?php echo e($item['remarks']); ?></td>
                    </tr>
                    <?php
                        $totalPaymentAmount += $item['claim_amount'];
                        $totalAdjustAmount += $item['adjusted_amount'];
                    ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            <?php if(count($result) > 0): ?>
                <tfoot>
                    <tr>
                        <th colspan="5" class="text-right">Total</th>
                        <th><?php echo e(number_format($totalPaymentAmount, 2)); ?></th>
                        <th><?php echo e(number_format($totalAdjustAmount, 2)); ?></th>
                        <th><?php echo e(number_format($totalPaymentAmount - $totalAdjustAmount, 2)); ?></th>
                        <th colspan="2"></th>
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

<?php echo $__env->make('layouts.print_layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/print/printdamagereturnreport.blade.php ENDPATH**/ ?>