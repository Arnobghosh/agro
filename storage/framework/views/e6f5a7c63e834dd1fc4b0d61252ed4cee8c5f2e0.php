<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Daily Sale Product Report From <?php echo e($main_date_range); ?>

                </h5>
            </div>
            <div class="col-md-2">
                <?php echo Form::open(['url' => 'printDailySaleProductReport','method' => 'get','role' => 'form','class'=>'form-horizontal', 'target' => '_blank']); ?>

                    <input type="hidden" name="main_date_range" value="<?php echo e($main_date_range); ?>">
                    <input type="hidden" name="product_id" value="<?php echo e($product_id); ?>">
                    <input type="hidden" name="staff_id" value="<?php echo e($staff_id); ?>">
                    <input type="hidden" name="category_id" value="<?php echo e($category_id); ?>">
                    <input type="hidden" name="brand_id" value="<?php echo e($brand_id); ?>">
                    <button type="submit" style="float:right;" class="btn btn-success btn-sm">
                        <i class="fa fa-print"></i> Print
                    </button>
                <?php echo Form::close(); ?>

            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover" >
                <thead class="thead-light">
                    <tr>
                        <th>SL</th>
                        <th>Date</th>
                        <th>Invoice</th>
                        <th>Staff Name</th>
                        <th>Mobile</th>
                        <th>Product</th>
                        <th>Sale Price</th>
                        <th>Discount</th>
                        <th>Qty</th>
                        <th>Return Qty</th>
                        <th>Damage Qty</th>
                        <th>Total</th>
                        <th>Profit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $totalAmount = 0;
                    $totalDiscount = 0;
                    $total_damage_quantity = 0;
                    $totalPiece = 0;
                    $total_return_quantity = 0;
                    $totalProfit = 0;
                    ?>

                    <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <?php
                            $total_sale_amount_forsale  = $item->sale->total_amount + $item->sale->total_return_amount;

                            $discount_percetnage        = $item->sale->discount_percentage ?? 0;
                            $discount_per_unit          = ($discount_percetnage / 100) * $item->sale_price;
                            $after_discount_sale_price  = $item->sale_price - $discount_per_unit;

                            $productPrice       = round($after_discount_sale_price * ($item->total_quantity - $item->return_quantity));
                            $totalDiscountItem  = $discount_per_unit * ($item->total_quantity - $item->return_quantity) ;
                            $totalCost          = $item->purchase_price * (($item->total_quantity + $item->free_quantity) - ($item->return_quantity + $item->return_free_quantity));
                            $profit             = $productPrice - $totalCost;

                            $totalAmount            += $productPrice;
                            $totalDiscount          += $totalDiscountItem;
                            $totalPiece             += $item['total_quantity'];
                            $total_return_quantity  += $item['return_quantity'];
                            $total_damage_quantity  += $item['damage_quantity'];
                            $totalProfit            += $profit;
                        ?>

                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($item['on_sale_date'])->format('d-m-Y h:i A')); ?></td>
                            <td><?php echo e($item['sale']['invoice'] ?? "0"); ?></td>
                            <td><?php echo e($item['sale']['staff']['name'] ?? "0"); ?></td>
                            <td><?php echo e($item['sale']['staff']['number'] ?? "0"); ?></td>
                            <td><?php echo e($item['product']['product_name'] ?? "0---"); ?></td>
                            <td><?php echo e(number_format($item['sale_price'], 2)); ?></td>
                            <td><?php echo e(number_format($discount_per_unit, 2)); ?></td>
                            <td> <strong><?php echo e(floor($item['total_quantity'])); ?></strong> Piece</td>
                            <td> <strong><?php echo e(floor($item['return_quantity'])); ?></strong> Piece</td>
                            <td> <strong><?php echo e(floor($item['damage_quantity'])); ?></strong> Piece</td>
                            <td><?php echo e(number_format($productPrice, 2)); ?></td>
                            <td><?php echo e(number_format($profit, 2)); ?></td>
                        </tr>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="8"><strong>Total:</strong></td>
                        <td><strong><?php echo e($totalPiece); ?>  </strong> Piece</td>
                        <td><strong><?php echo e($total_return_quantity); ?>  </strong> Piece</td>
                        <td><strong><?php echo e($total_damage_quantity); ?>  </strong> Piece</td>
                        <td><strong><?php echo e(number_format($totalAmount, 2)); ?></strong></td>
                        <td><strong><?php echo e(number_format($totalProfit, 2)); ?></strong></td>
                    </tr>
                </tfoot>
            </table>


        </div>
    </div>
</div>
<?php /**PATH E:\laragon\www\msparents\resources\views/report_view/getdailysaleproductreport.blade.php ENDPATH**/ ?>