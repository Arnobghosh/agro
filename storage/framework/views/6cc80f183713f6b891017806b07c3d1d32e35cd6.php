<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class=""> Damage Product Report From <?php echo e($main_date_range); ?>

                </h5>
            </div>
            <div class="col-md-2">
                <?php echo Form::open([
                    'url' => 'printdamagereport',
                    'method' => 'get',
                    'role' => 'form',
                    'class' => 'form-horizontal',
                    'target' => '_blank',
                ]); ?>

                <input type="hidden" name="date_range" value="<?php echo $main_date_range; ?>">
                <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                <input type="hidden" name="category_id" value="<?php echo $category_id; ?>">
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
            </table>


        </div>
    </div>
</div>
<?php /**PATH E:\laragon\www\msparents\resources\views/report_view/damageReport.blade.php ENDPATH**/ ?>