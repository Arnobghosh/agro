<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class=""> Daily Sale Return Report From <?php echo e($main_date_range); ?>

                </h5>
            </div>
            <div class="col-md-2">
                <?php echo Form::open([
                    'url' => 'printproductsalereturnreport',
                    'method' => 'get',
                    'role' => 'form',
                    'class' => 'form-horizontal',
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
                        <th>Invoice</th>
                        <th>Staff Name</th>
                        <th>Mobile</th>
                        <th>Product</th>
                        <th>Return Qty</th>
                        <th>Return Rate</th>
                        <th class="text-right">Return Amount</th>
                        <th class="text-right">Return Free Qty</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $returnAmount = 0;
                        $returnQty = 0;
                        $returnFreeQty = 0;
                    ?>

                    <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $productPrice = $item->return_amount;
                            $returnQtys = $item->return_quantity;
                            $returnFreeQtys = $item->return_free_quantity;

                            // Accumulating totals
                            $returnAmount += $productPrice;
                            $returnQty += $returnQtys;
                            $returnFreeQty += $returnFreeQtys;
                        ?>

                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($item['on_sale_date'])->format('d-m-Y h:i A')); ?></td>
                            <td><?php echo e($item['sale']['invoice'] ?? '0'); ?></td>
                            <td><?php echo e($item['sale']['staff']['name'] ?? '0'); ?></td>
                            <td><?php echo e($item['sale']['staff']['number'] ?? '0'); ?></td>
                            <td><?php echo e($item['product']['product_name'] ?? '0---'); ?></td>
                            <td><?php echo e(number_format($item['return_quantity'], 2)); ?></td>
                            <td><?php echo e(number_format($item['sale_price'], 2)); ?></td>
                            <td class="text-right"><?php echo e(number_format($item['return_amount'], 2)); ?></td>
                            <td class="text-right"><?php echo e(number_format($item['return_free_quantity'])); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6"><strong>Total:</strong></td>
                        <td><strong><?php echo e(number_format($returnQty, 2)); ?></strong></td>
                        <td></td>
                        <td class="text-right"><strong><?php echo e(number_format($returnAmount, 2)); ?></strong></td>
                        <td class="text-right"><strong><?php echo e($returnFreeQty); ?></strong></td>
                    </tr>
                </tfoot>
            </table>


        </div>
    </div>
</div>
<?php /**PATH E:\laragon\www\msparents\resources\views/report_view/getsproductalereturnreport.blade.php ENDPATH**/ ?>