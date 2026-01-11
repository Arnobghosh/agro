

<?php $__env->startSection('title', 'Opening Stock Product Report'); ?>

<?php $__env->startSection('report_title', 'Opening Stock Product Report'); ?>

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

    <?php if($brand_id): ?>
        <div class="filter-item">
            <span class="filter-label">Brand:</span>
            <span class="filter-value">
                <?php
                    $brand = \App\Models\Company::find($brand_id);
                    echo $brand ? $brand->company_name : 'Unknown Brand';
                ?>
            </span>
        </div>
    <?php else: ?>
        <div class="filter-item">
            <span class="filter-label">Brand:</span>
            <span class="filter-value">All Brands</span>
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
                    <th style="width: 8%;">SL</th>
                    <th style="width: 12%;">Date</th>
                    <th style="width: 12%;">Invoice</th>
                    <th style="width: 12%;">M.Invoice</th>
                    <th style="width: 25%;">Product</th>
                    <th style="width: 12%; text-align: right;">Purchase Price</th>
                    <th style="width: 10%; text-align: right;">Qty</th>
                    <th style="width: 12%; text-align: right;">Total P.Price</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $totalAmount = 0;
                    $totalQuantity = 0;
                ?>

                <?php $__empty_1 = true; $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        // Calculating product price
                        $productPrice = $item->total_purhcase_price;
                        $total_qty = $item['product']['box_size'] * $item['quantity'] + $item['quantity'];
                        // Accumulating totals
                        $totalAmount += $productPrice;
                        $totalQuantity += $total_qty;
                    ?>

                    <tr>
                        <td class="text-center"><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($item['on_sale_date'])->format('d-m-Y h:i A')); ?></td>
                        <td><?php echo e($item['invoice'] ?? '0'); ?></td>
                        <td><?php echo e($item['manual_invoice'] ?? '0'); ?></td>
                        <td><?php echo e($item['product']['product_name'] ?? '0'); ?></td>
                        <td class="text-right"><?php echo e(number_format($item['purchase_price'], 2)); ?></td>
                        <td class="text-right"><?php echo e(number_format($total_qty)); ?></td>
                        <td class="text-right"><?php echo e(number_format($item['total_purhcase_price'], 2)); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted" style="padding: 40px;">
                            No opening stock records found for the selected period
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
            <?php if(count($result) > 0): ?>
                <tfoot>
                    <tr>
                        <td colspan="6" class="font-bold">Total:</td>
                        <td class="text-right font-bold"><?php echo e(number_format($totalQuantity)); ?></td>
                        <td class="text-right font-bold"><?php echo e(number_format($totalAmount, 2)); ?></td>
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

<?php echo $__env->make('layouts.print_layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/print/printOpeningStockProductReport.blade.php ENDPATH**/ ?>