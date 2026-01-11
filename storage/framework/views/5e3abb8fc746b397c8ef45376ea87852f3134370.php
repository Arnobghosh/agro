<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class=""> Damage Product Report
                </h5>
            </div>
            <div class="col-md-2">
                <?php echo Form::open([
                    'url' => 'printDamageStockReport',
                    'method' => 'get',
                    'role' => 'form',
                    'class' => 'form-horizontal',
                    'target' => '_blank',
                ]); ?>

                <input type="hidden" name="company_id" value="<?php echo e(request('company_id')); ?>">
                <input type="hidden" name="category_id" value="<?php echo e(request('category_id')); ?>">
                <button type="submit" style="float:right;" class="btn btn-success">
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
                        <th>Company</th>
                        <th>Product</th>
                        <th>Pur Price</th>
                        <th>Stock Qty</th>
                        <th class="text-right">Stock Value</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $totalPrice = 0;
                        $totalQty = 0;
                    ?>

                    <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $purPrice = $item->purchase_price;
                            $qty = $item->available_quantity;

                            // Accumulating totals
                            $totalPrice += $purPrice * $qty;
                            $totalQty += $qty;
                        ?>

                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            <td style="text-transform: capitalize;">
                                <?php echo e($item['company']['company_name'] ?? '--'); ?>

                            </td>
                            <td style="text-transform: capitalize;">
                                <?php echo e($item['product']['product_name'] ?? '--'); ?>

                            </td>
                            <td><?php echo e($item['purchase_price'] ?? '0'); ?></td>
                            <td><?php echo e($item['available_quantity'] ?? '--'); ?></td>
                            <td class="text-right"><?php echo e($item['available_quantity'] * $item['purchase_price'] ?? '0'); ?>

                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4"><strong>Total:</strong></td>
                        <td><strong><?php echo e($totalQty); ?></strong></td>
                        <td class="text-right"><strong><?php echo e($totalPrice); ?></strong></td>
                    </tr>
                </tfoot>
            </table>


        </div>
    </div>
</div>
<?php /**PATH E:\laragon\www\msparents\resources\views/report_view/damageStockReport.blade.php ENDPATH**/ ?>