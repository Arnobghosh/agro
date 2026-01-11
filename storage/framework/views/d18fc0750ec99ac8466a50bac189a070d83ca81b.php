<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Opening Stock Report From <?php echo e($main_date_range); ?>

                </h5>
            </div>
            <div class="col-md-2">
                <?php echo Form::open([
                    'url' => 'printOpeningStockProductReport',
                    'method' => 'get',
                    'role' => 'form',
                    'class' => 'form-horizontal',
                    'target' => '_blank',
                ]); ?>

                <input type="hidden" name="main_date_range" value="<?php echo e($main_date_range); ?>">
                <input type="hidden" name="product_id" value="<?php echo e($product_id); ?>">
                <input type="hidden" name="staff_id" value="<?php echo e($staff_id); ?>">
                <input type="hidden" name="brand_id" value="<?php echo e($brand_id); ?>">
                <button type="submit" style="float:right;" class="btn btn-success btn-sm">
                    <i class="fa fa-print"></i> Print
                </button>
                <?php echo Form::close(); ?>

            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>SL</th>
                        <th>Date</th>
                        <th>Invoice</th>
                        <th>M.Invoice</th>
                        <th>Product</th>
                        <th>Purchase Price</th>
                        <th>Qty</th>
                        <th class="text-right">Total P.Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $totalAmount = 0;
                        $totalQuantity = 0;
                    ?>

                    <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            // Calculating product price
                            $productPrice = $item->total_purhcase_price;
                            $total_qty = $item['product']['box_size'] * $item['quantity'] + $item['quantity'];
                            // Accumulating totals
                            $totalAmount += $productPrice;
                            $totalQuantity += $total_qty;
                        ?>

                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($item['on_sale_date'])->format('d-m-Y h:i A')); ?></td>
                            <td><?php echo e($item['invoice'] ?? '0'); ?></td>
                            <td><?php echo e($item['manual_invoice'] ?? '0'); ?></td>
                            <td><?php echo e($item['product']['product_name'] ?? '0'); ?></td>
                            <td><?php echo e(number_format($item['purchase_price'], 2) ?? '0'); ?></td>
                            <td><?php echo e($total_qty ?? '0'); ?></td>
                            <td class="text-right"><?php echo e(number_format($item['total_purhcase_price'], 2) ?? '0'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6"><strong>Total:</strong></td>
                        <td><strong><?php echo e($totalQuantity); ?></strong></td>
                        <td class="text-right"><strong><?php echo e(number_format($totalAmount, 2)); ?></strong></td>
                    </tr>
                </tfoot>
            </table>


        </div>
    </div>
</div>
<?php /**PATH E:\laragon\www\msparents\resources\views/report_view/getOpeningStockProduct.blade.php ENDPATH**/ ?>