<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Product Summery <?php echo date('d-m-Y', strtotime($from_date)); ?> To <?php echo date('d-m-Y', strtotime($to_date)); ?>
                </h5>
            </div>
            <div class="col-md-2">
                <?php echo Form::open([
                    'url' => 'printProductSummeryReport',
                    'method' => 'get',
                    'role' => 'form',
                    'class' => 'form-horizontal',
                    'target' => '_blank',
                ]); ?>

                <input type="hidden" name="product_id" value="<?php echo e($product_id); ?>">
                <input type="hidden" name="from_date" value="<?php echo e($from_date); ?>">
                <input type="hidden" name="to_date" value="<?php echo e($to_date); ?>">
                <button type="submit" style="float:right;" class="btn btn-success">
                    <i class="fa fa-print"></i> Print
                </button>
                <?php echo Form::close(); ?>

            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-hover">

                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Date</th>
                                <th>Details</th>
                                <th>In</th>
                                <th>Out</th>
                                <th style="text-transform:capitalize;text-align:right">Current Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $total_opening_quantity = $openingstock;
                            ?>

                            <?php if($total_opening_quantity > 0): ?>
                                <tr>
                                    <td colspan="5">Opening Stock</td>
                                    <td style="text-transform:capitalize;text-align:right">
                                        <?php echo e(number_format($total_opening_quantity)); ?></td>
                                </tr>
                            <?php endif; ?>

                            <?php
                                $total_purchase_quantity = $total_opening_quantity;
                                $current_stock = 0;
                            ?>
                            <?php $__currentLoopData = $product_ledger; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $pitem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($key + 1); ?></td>
                                    <td><?php echo e(\Carbon\Carbon::parse($pitem['on_transaction_date'])->format('d-m-Y h:i A')); ?>

                                    </td>
                                    <td><?php echo e($pitem->purpose); ?></td>
                                    <td><?php echo e($pitem->in > 0 ? number_format($pitem->in) : ''); ?></td>
                                    <td><?php echo e($pitem->out > 0 ? number_format($pitem->out) : ''); ?></td>
                                    <td style="text-transform:capitalize;text-align:right">
                                        <?php
                                            $current_stock = $total_purchase_quantity + $pitem->in - $pitem->out;
                                            $total_purchase_quantity = $current_stock;
                                        ?>
                                        <strong><?php echo e(number_format($current_stock)); ?></strong>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>

                </div>
            </div>

            <div class="col-12 col-md-12 col-lg-12">
                <h1 class="text-center">Current Stock = <b class="text-danger"><?php echo e(number_format($current_stock)); ?></b>
                </h1>
            </div>
        </div>

    </div>
</div>
<?php /**PATH E:\laragon\www\msparents\resources\views/report_view/getproductsummeryreport.blade.php ENDPATH**/ ?>