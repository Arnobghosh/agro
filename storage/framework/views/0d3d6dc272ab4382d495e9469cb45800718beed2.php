

<?php $__env->startSection('title', 'Expense Report'); ?>

<?php $__env->startSection('report_title', 'Expense Report'); ?>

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

    <?php if($category_id): ?>
        <div class="filter-item">
            <span class="filter-label">Category:</span>
            <span class="filter-value">
                <?php
                    $product = \App\Models\ExpenseCategory::find($category_id);
                    echo $product ? $product->category_name : 'Unknown Supplier';
                ?>
            </span>
        </div>
    <?php else: ?>
        <div class="filter-item">
            <span class="filter-label">Category:</span>
            <span class="filter-value">All Category</span>
        </div>
    <?php endif; ?>

    <?php if($user_id): ?>
        <div class="filter-item">
            <span class="filter-label">User:</span>
            <span class="filter-value">
                <?php
                    $staff = \App\Models\User::find($user_id);
                    echo $staff ? $staff->name : 'Unknown Staff';
                ?>
            </span>
        </div>
    <?php else: ?>
        <div class="filter-item">
            <span class="filter-label">User:</span>
            <span class="filter-value">All User</span>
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
                    <th>Category</th>
                    <th>Expense Amount</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $totalExpenseAmount = 0;
                ?>
                <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($item['on_expense_date'])->format('d-m-Y h:i A')); ?></td>
                        <td><?php echo e($item['added_by']['name']); ?></td>
                        <td><?php echo e($item['category']['category_name']); ?></td>
                        <td><?php echo e(number_format($item['expense_amount'], 2)); ?></td>
                        <td><?php echo e($item['remarks']); ?></td>
                    </tr>
                    <?php
                        $totalExpenseAmount += $item['expense_amount'];
                    ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            <?php if(count($result) > 0): ?>
                <tfoot>
                    <tr>
                        <th colspan="4">Total</th>
                        <th><?php echo e(number_format($totalExpenseAmount, 2)); ?></th>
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

<?php echo $__env->make('layouts.print_layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/print/printexpensereport.blade.php ENDPATH**/ ?>