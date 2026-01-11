<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class=""> Damage Return Report From <?php echo e($main_date_range); ?>

                </h5>
            </div>
            <div class="col-md-2">
                <?php echo Form::open([
                    'url' => 'printdamagereturnreport',
                    'method' => 'get',
                    'role' => 'form',
                    'class' => 'form-horizontal',
                    'target' => '_blank',
                ]); ?>

                <input type="hidden" name="date_range" value="<?php echo $main_date_range; ?>">
                <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                
                <input type="hidden" name="brand_id" value="<?php echo $brand_id; ?>">
                <button type="submit" style="float:right;" class="btn btn-success">Print</button>
                <?php echo Form::close(); ?>

            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>SL</th>
                        <th>Invoice</th>
                        <th>Company</th>
                        <th>Supplier</th>
                        <th>Total Quantity</th>
                        <th>Total Price</th>
                        <th>Note</th>
                        <th>Date</th>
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
                            <td><?php echo e($item['damageReturn']['invoice'] ?? '0'); ?></td>
                            <td style="text-transform: capitalize;">
                                <?php echo e($item['product']['company']['company_name'] ?? '--'); ?>

                            </td>
                            <td style="text-transform: capitalize;">
                                <?php echo e($item['damageReturn']['supplier']['supplier_name'] ?? '--'); ?>

                            </td>
                            <td><?php echo e($item['qty'] ?? '0'); ?></td>
                            <td><?php echo e($item['qty'] * $item['price'] ?? '0'); ?></td>
                            <td><?php echo e($item['damageReturn']['note'] ?? '--'); ?></td>
                            <td><?php echo e($item['damageReturn']['sale_date'] ?? '--'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5"><strong>Total:</strong></td>
                        <td><strong><?php echo e($totalQty); ?></strong></td>
                        <td><strong><?php echo e($totalPrice); ?></strong></td>
                        <td><strong><?php echo e($totalSalePrice); ?></strong></td>
                    </tr>
                </tfoot>
            </table>


        </div>
    </div>
</div>
<?php /**PATH E:\laragon\www\msparents\resources\views/report_view/damageReturnReport.blade.php ENDPATH**/ ?>