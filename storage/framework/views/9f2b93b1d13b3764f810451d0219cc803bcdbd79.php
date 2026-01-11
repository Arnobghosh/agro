

<?php $__env->startSection('title', 'Staff Collection Report'); ?>

<?php $__env->startSection('report_title', 'Staff Collection Report'); ?>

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

    <?php if($staff_id): ?>
        <div class="filter-item">
            <span class="filter-label">Product:</span>
            <span class="filter-value">
                <?php
                    $product = \App\Models\User::find($staff_id);
                    echo $product ? $product->name : 'Unknown Staff';
                ?>
            </span>
        </div>
    <?php else: ?>
        <div class="filter-item">
            <span class="filter-label">Customer:</span>
            <span class="filter-value">All Customer</span>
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
                    <th>Memo No</th>
                    <th>M.Memo</th>
                    <th>Staff</th>
                    <th>Mobile</th>
                    <th>Collection Amount</th>
                    <th>Rebate Amount</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $totalCollectionAmount = 0;
                    $totalRebateAmount = 0;
                ?>

                <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                    // Calculate total collection amount
                    $totalCollectionAmount += $item['collection_amount'];
                    
                    // Calculate total rebate amount
                    $totalRebateAmount += $item['rebate_amount'];
                    ?>
                    <tr>
                        <td><?php echo e($item['id']); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($item['on_collection_date'])->format('d-m-Y h:i A')); ?></td>
                        <td><?php echo e($item['added_by']['name']); ?></td>
                        <td><?php echo e($item['memo_no'] ?? '--'); ?></td>
                        <td><?php echo e($item['manual_memo'] ?? '--'); ?></td>
                        <td><?php echo e($item['staff']['name']); ?></td>
                        <td><?php echo e($item['staff']['number'] ?? '--'); ?></td>
                        <td><?php echo e(number_format($item['collection_amount'], 4)); ?></td>
                        <td><?php echo e(number_format($item['rebate_amount'], 4)); ?></td>
                        <td><?php echo e($item['remarks'] ?? '--'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            <?php if(count($result) > 0): ?>
                <tfoot>
                    <tr>
                        <td colspan="7"><strong>Total:</strong></td>
                        <td><strong><?php echo e(number_format($totalCollectionAmount, 2)); ?></strong></td>
                        <td><strong><?php echo e(number_format($totalRebateAmount, 2)); ?></strong></td>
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

<?php echo $__env->make('layouts.print_layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/print/printstaffcollection.blade.php ENDPATH**/ ?>