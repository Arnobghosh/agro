

<?php $__env->startSection('title', 'Purchase Return Product Report'); ?>

<?php $__env->startSection('report_title', 'Purchase Return Product Report'); ?>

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
            <span class="filter-value">All Product</span>
        </div>
    <?php endif; ?>

    <?php if($company_id): ?>
        <div class="filter-item">
            <span class="filter-label">Company:</span>
            <span class="filter-value">
                <?php
                    $staff = \App\Models\Company::find($company_id);
                    echo $staff ? $staff->company_name : 'Unknown Company';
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
                    $brand = \App\Models\Bank::find($category_id);
                    echo $brand ? $brand->category_name : 'Unknown Category';
                ?>
            </span>
        </div>
    <?php else: ?>
        <div class="filter-item">
            <span class="filter-label">Category:</span>
            <span class="filter-value">All Category</span>
        </div>
    <?php endif; ?>
    <?php if($supplier_id): ?>
        <div class="filter-item">
            <span class="filter-label">Supplier:</span>
            <span class="filter-value">
                <?php
                    $brand = \App\Models\Supplier::find($supplier_id);
                    echo $brand ? $brand->supplier_name : 'Unknown Supplier';
                ?>
            </span>
        </div>
    <?php else: ?>
        <div class="filter-item">
            <span class="filter-label">Supplier:</span>
            <span class="filter-value">All Supplier</span>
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
                    <th>Product</th>
                    
                    <th>Price</th>
                    <th>Discount</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    
                </tr>
            </thead>
            <tbody>
                <?php
                    $totalAmount = 0;
                    $totalDiscount = 0;
                    $totalQuantity = 0;
                ?>

                <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $total_amount = ($item->purchase_price - $item->unit_discount) * $item->quantity;
                        $totalAmount += $total_amount;
                        $totalDiscount += $item->unit_discount * $item->quantity;
                        $totalQuantity += $item->quantity;
                    ?>


                    <tr>
                        <td><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($item->purchase_return->on_purhcase_date)->format('d-m-Y h:i A')); ?>

                        </td>
                        <td><?php echo e($item['product']['product_name']); ?></td>
                        
                        <td><?php echo e(number_format($item['purchase_price'], 2)); ?></td>
                        <td><?php echo e(number_format($item['unit_discount'], 2)); ?></td>
                        <td><?php echo e(number_format($item['quantity'])); ?></td>
                        <td><?php echo e(number_format($total_amount, 2)); ?></td>

                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            <?php if(count($result) > 0): ?>
                <tfoot>
                    <tr>
                        <td colspan="4"><strong>Total:</strong></td>
                        <td><strong><?php echo e(number_format($totalDiscount, 2)); ?></strong></td>
                        <td><strong><?php echo e($totalQuantity); ?></strong></td>
                        <td><strong><?php echo e(number_format($totalAmount, 2)); ?></strong></td>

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

<?php echo $__env->make('layouts.print_layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/print/printpurchasereturnproductreport.blade.php ENDPATH**/ ?>