<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Local Sale Report From <?php echo date('d-m-Y', strtotime($from_date)); ?> To <?php echo date('d-m-Y', strtotime($to_date)); ?>
                </h5>
            </div>
            <div class="col-md-2">
                <?php echo Form::open(['url' => 'printSaleReport','method' => 'get','role' => 'form','class'=>'form-horizontal', 'target' => '_blank']); ?>

                    <input type="hidden" name="from_date" value="<?php echo e($from_date); ?>">
                    <input type="hidden" name="to_date" value="<?php echo e($to_date); ?>">
                    <input type="hidden" name="customer_id" value="<?php echo e($customer_id); ?>">
                    <input type="hidden" name="user_id" value="<?php echo e($user_id); ?>">
                    <button type="submit" style="float:right;" class="btn btn-success btn-sm">
                        <i class="fa fa-print"></i> Print
                    </button>
                <?php echo Form::close(); ?>

            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover" id="dt-responsive">
                <thead class="thead-light">
                    <tr>
                        <th>SL</th>
                        <th>Date</th>
                        <th>Invoice</th>
                        <th>Customer</th>
                        <th>Mobile</th>
                        <th>Address</th>
                        <th>Total Amount</th>
                        <th>Discount</th>
                        <th>Campaign D</th>
                        <th>Quantity</th>
                        <th>Collection</th>
                        <th>Profit</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                        $totalAmount = 0;
                        $totalDiscount = 0;
                        $totalQuantity = 0;
                        $totalCollection = 0;
                        $totalCampaign = 0;
                        $total_profit = 0;
                    ?>

                    <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($item['on_sale_date'])->format('d-m-Y h:i A')); ?></td>
                            <td><?php echo e($item['invoice']); ?></td>
                            <td><?php echo e($item['customer']['full_name'] ?? ''); ?></td>
                            <td><?php echo e($item['customer']['mobile']); ?></td>
                            <td><?php echo e($item['customer']['address'] ?? ''); ?></td>
                            <td><?php echo e(number_format($item['total_amount'], 2)); ?></td>
                            <td><?php echo e(number_format($item['total_discount'], 2)); ?></td>
                            <td><?php echo e(number_format($item['campaign_dis'], 2)); ?></td>
                            <td><?php echo e(number_format($item['total_quantity'])); ?></td>
                            <td><?php echo e(number_format($item['collection_amount'], 2)); ?></td>
                            <td><?php echo e(number_format(($item['total_amount'] - $item['total_discount']) - $item['total_purchase_price'], 2)); ?></td>
                        </tr>

                        <?php
                            $totalAmount        += $item['total_amount'];
                            $totalDiscount      += $item['total_discount'];
                            $totalCampaign      += $item['campaign_dis'];
                            $totalQuantity      += $item['total_quantity'];
                            $totalCollection    += $item['collection_amount'];
                            $total_profit       += ($item['total_amount'] - $item['total_discount']) - $item['total_purchase_price'];
                        ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6"><strong>Total:</strong></td>
                        <td><strong><?php echo e(number_format($totalAmount, 2)); ?></strong></td>
                        <td><strong><?php echo e(number_format($totalDiscount, 2)); ?></strong></td>
                        <td><strong><?php echo e(number_format($totalCampaign, 2)); ?></strong></td>
                        <td><strong><?php echo e(number_format($totalQuantity, 0)); ?></strong></td>
                        <td><strong><?php echo e(number_format($totalCollection, 2)); ?></strong></td>
                        <td><strong><?php echo e(number_format($total_profit, 2)); ?></strong></td>
                    </tr>
                </tfoot>
            </table>


        </div>
    </div>
</div>

<?php /**PATH E:\laragon\www\msparents\resources\views/report_view/getsalereport.blade.php ENDPATH**/ ?>