<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Daily Sale Report From <?php echo date('d-m-Y', strtotime($from_date)); ?> To <?php echo date('d-m-Y', strtotime($to_date)); ?>
                </h5>
            </div>
            <div class="col-md-2">
                <?php echo Form::open([
                    'url' => 'printDailySaleReport',
                    'method' => 'get',
                    'role' => 'form',
                    'class' => 'form-horizontal',
                    'target' => '_blank',
                ]); ?>

                <input type="hidden" name="from_date" value="<?php echo e($from_date); ?>">
                <input type="hidden" name="to_date" value="<?php echo e($to_date); ?>">
                <input type="hidden" name="company_id" value="<?php echo e($company_id); ?>">
                <input type="hidden" name="staff_id" value="<?php echo e($staff_id); ?>">
                <input type="hidden" name="user_id" value="<?php echo e($user_id); ?>">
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
                        <th>Staff</th>
                        <th>Mobile</th>
                        <th>Total Amount</th>
                        <th>Return Amount</th>
                        <th>Damage Amount</th>
                        <th>Discount</th>
                        <th>Campaign D</th>
                        <th>Quantity</th>
                        <th>Collection</th>
                        <th>Expense</th>
                        <th>Profit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $grandtotalAmount = 0;
                        $totalAmount = 0;
                        $totalDiscount = 0;
                        $totalQuantity = 0;
                        $totalCollection = 0;
                        $total_return_amount = 0;
                        $total_damage_return_amount = 0;
                        $totalCampaign = 0;
                        $total_profit = 0;
                    ?>

                    <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $totalAmount =
                                $item['total_amount'] + $item['total_return_amount'] + $item['campaign_discount'];
                            $grandtotalAmount += $totalAmount;
                            $total_return_amount += $item['total_return_amount'];
                            $totalDiscount += $item['total_discount'];
                            $totalQuantity += $item['total_sale_quantity'];
                            $totalCollection += $item['collection_amount'];
                            $totalCampaign += $item['campaign_discount'];
                            $total_damage_return_amount += $item['total_damage_amount'];
                            $total_profit +=
                                $item['total_amount'] + $item['campaign_discount'] - $item['total_sale_cost'];
                            $main_profit_amount =
                                $item['total_amount'] + $item['campaign_discount'] - $item['total_sale_cost'];
                        ?>
                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($item['on_sale_date'])->format('d-m-Y h:i A')); ?></td>
                            <td><?php echo e($item['invoice']); ?></td>
                            <td><?php echo e($item['staff']['name'] ?? ''); ?></td>
                            <td><?php echo e($item['staff']['number']); ?></td>
                            <td><?php echo e(number_format($totalAmount, 2) ?? '--'); ?></td>
                            <td><?php echo e(number_format($item['total_return_amount'], 2)); ?></td>
                            <td><?php echo e(number_format($item['total_damage_amount'], 2)); ?></td>
                            <td><?php echo e(number_format($item['total_discount'], 2) ?? '--'); ?></td>
                            <td><?php echo e(number_format($item['campaign_discount'], 2) ?? '--'); ?></td>
                            <td><?php echo e(number_format($item['total_sale_quantity'], 0)); ?></td>
                            <td><?php echo e(number_format($item['collection_amount'], 2) ?? '--'); ?></td>
                            <td><?php echo e(number_format($item['total_expense'], 2) ?? '--'); ?></td>
                            <td><?php echo e(number_format($main_profit_amount, 2)); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5"><strong>Total:</strong></td>
                        <td><strong><?php echo e(number_format($grandtotalAmount, 2)); ?></strong></td>
                        <td><strong><?php echo e(number_format($total_return_amount, 2)); ?></strong></td>
                        <td><strong><?php echo e(number_format($total_damage_return_amount, 2)); ?></strong></td>
                        <td><strong><?php echo e(number_format($totalDiscount, 2)); ?></strong></td>
                        <td><strong><?php echo e(number_format($totalCampaign, 2)); ?></strong></td>
                        <td><strong><?php echo e(number_format($totalQuantity, 0)); ?></strong></td>
                        <td><strong><?php echo e(number_format($totalCollection, 2)); ?></strong></td>
                        <td><strong><?php echo e(number_format($result->sum('total_expense'), 2)); ?></strong></td>
                        <td><strong><?php echo e(number_format($total_profit, 2)); ?></strong></td>
                    </tr>
                </tfoot>
            </table>


        </div>
    </div>
</div>
<?php /**PATH E:\laragon\www\msparents\resources\views/report_view/getdailysalereport.blade.php ENDPATH**/ ?>