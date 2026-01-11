

<?php $__env->startSection('title', 'Commission Report'); ?>

<?php $__env->startSection('report_title', 'Commission Report'); ?>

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
                    <th>Supplier</th>
                    <th>Mobile</th>
                    <th>Amount</th>
                    <th>Type</th>
                    <th>Bank</th>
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
                    $totalCollectionAmount += $item['commission_amount'];
                    
                    ?>
                    <tr>
                        <td><?php echo e($item['id']); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($item['transaction_date'])->format('d-m-Y h:i A')); ?></td>
                        <td><?php echo e($item['added_by']['name']); ?></td>
                        <td><?php echo e($item['supplier']['supplier_name']); ?></td>
                        <td><?php echo e($item['supplier']['contact_number']); ?></td>
                        <td><?php echo e(number_format($item['commission_amount'], 2)); ?></td>
                        <td><?php echo e($item['type'] == 1 ? 'Due Adjust' : 'Cash Adjust'); ?></td>
                        <td>
                            <?php if($item->transactionables): ?>
                                <?php $__currentLoopData = $item->transactionables; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php echo e($transaction->bank->bank_name); ?>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($item['remarks']); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            <?php if(count($result) > 0): ?>
                <tfoot>
                    <tr>
                        <td colspan="5"><strong>Total:</strong></td>
                        <td><strong><?php echo e(number_format($totalCollectionAmount, 2)); ?></strong></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <!-- Remarks column -->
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

<?php echo $__env->make('layouts.print_layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/print/printcommissionreport.blade.php ENDPATH**/ ?>