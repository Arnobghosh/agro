

<?php $__env->startSection('title', 'Damage Report'); ?>

<?php $__env->startSection('report_title', 'Damage Report'); ?>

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
    <?php if($category_id): ?>
        <div class="filter-item">
            <span class="filter-label">Category:</span>
            <span class="filter-value">
                <?php
                    $product = \App\Models\Category::find($category_id);
                    echo $product ? $product->category_name : 'Unknown Category';
                ?>
            </span>
        </div>
    <?php else: ?>
        <div class="filter-item">
            <span class="filter-label">Category:</span>
            <span class="filter-value">All Category</span>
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
                    <th>Created By</th>
                    <th>Product</th>
                    <th>Company</th>
                    <th>Quantity</th>
                    <th>Pur Price</th>
                    <th>Sale Price</th>
                    <th>Type</th>
                    <th>Note</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $totalPrice = 0;
                    $totalQty = 0;
                    $totalSalePrice = 0;
                ?>

                <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $purPrice = $item->purchase_price;
                        $qty = $item->total_quantity;
                        $salePrice = $item->total_price;

                        // Accumulating totals
                        $totalPrice += $purPrice;
                        $totalQty += $qty;
                        $totalSalePrice += $salePrice;
                    ?>

                    <tr>
                        <td><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($item['damage_date'])->format('d-m-Y h:i A')); ?></td>
                        <td><?php echo e($item['user']['name'] ?? '0'); ?></td>
                        <td><?php echo e($item['product']['product_name'] ?? '0'); ?></td>
                        <td><?php echo e($item['product']['company']['company_name'] ?? '0'); ?></td>
                        <td><?php echo e(number_format($item['total_quantity'])); ?></td>
                        <td><?php echo e(number_format($item['purchase_price'], 2)); ?></td>
                        <td><?php echo e(number_format($item['total_price'], 2)); ?></td>
                        <td><?php echo e($item['type'] ?? '0'); ?></td>
                        <td><?php echo e($item['note'] ?? '0'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            <?php if(count($result) > 0): ?>
                <tfoot>
                    <tr>
                        <td colspan="5"><strong>Total:</strong></td>
                        <td><strong><?php echo e(number_format($totalQty)); ?></strong></td>
                        <td><strong><?php echo e(number_format($totalPrice, 2)); ?></strong></td>
                        <td><strong><?php echo e(number_format($totalSalePrice, 2)); ?></strong></td>
                        <td></td>
                        <td></td>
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

<?php echo $__env->make('layouts.print_layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/print/printdamagereport.blade.php ENDPATH**/ ?>