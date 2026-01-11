<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Purchase Return Product Report From <?php echo e($main_date_range); ?>

                </h5>
            </div>
            <div class="col-md-2">
                <?php echo Form::open([
                    'url' => 'printpurchasereturnproductreport',
                    'method' => 'get',
                    'role' => 'form',
                    'class' => 'form-horizontal',
                    'target' => '_blank',
                ]); ?>

                <input type="hidden" name="from_date" value="<?php echo $from_date; ?>">
                <input type="hidden" name="to_date" value="<?php echo $to_date; ?>">
                <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                <input type="hidden" name="company_id" value="<?php echo $company_id; ?>">
                <input type="hidden" name="category_id" value="<?php echo $category_id; ?>">
                <input type="hidden" name="supplier_id" value="<?php echo $supplier_id; ?>">
                <button type="submit" style="float:right;" class="btn btn-success">Print</button>
                <?php echo Form::close(); ?>

            </div>
        </div>
        <?php
        function insert_line_breaks($text, $word_limit = 5)
        {
            $words = explode(' ', $text);
            $newContent = '';
            for ($i = 0; $i < count($words); $i++) {
                $newContent .= $words[$i] . ' ';
                // Check if current word count is a multiple of the word limit
                if (($i + 1) % $word_limit == 0) {
                    $newContent .= '<br>';
                }
            }
            return trim($newContent);
        }
        ?>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="thead-light">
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
                <tfoot>
                    <tr>
                        <td colspan="4"><strong>Total:</strong></td>
                        <td><strong><?php echo e(number_format($totalDiscount, 2)); ?></strong></td>
                        <td><strong><?php echo e($totalQuantity); ?></strong></td>
                        <td><strong><?php echo e(number_format($totalAmount, 2)); ?></strong></td>

                    </tr>
                </tfoot>
            </table>


        </div>
    </div>
</div>
<?php /**PATH E:\laragon\www\msparents\resources\views/report_view/getpurchasereturnproductreport.blade.php ENDPATH**/ ?>