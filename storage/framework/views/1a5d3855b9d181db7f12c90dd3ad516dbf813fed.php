<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Income Statement Report From <?php echo date('d-m-Y', strtotime($from_date)); ?> To
                    <?php echo date('d-m-Y', strtotime($to_date)); ?>
                </h5>
            </div>
            <div class="col-md-2">
                <?php echo Form::open([
                    'url' => 'printprofitreport',
                    'method' => 'get',
                    'role' => 'form',
                    'class' => 'form-horizontal',
                    'target' => '_blank',
                ]); ?>

                <input type="hidden" name="from_date" value="<?php echo $from_date; ?>">
                <input type="hidden" name="to_date" value="<?php echo $to_date; ?>">
                <button type="submit" style="float:right;" class="btn btn-success">Print</button>
                <?php echo Form::close(); ?>

            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>Particulars </th>
                        <th style="text-align: right">Amount In Taka</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                        $net_sale_amount =
                            (optional($total_sale)->total_revenue ?? 0) +
                            (optional($local_sale_data)->total_revenue ?? 0) -
                            (optional($local_sale_data)->sum_total_discount ?? 0) -
                            (optional($local_sale_data)->total_campaign_amount ?? 0);

                        $sale_revenue =
                            optional($total_sale)->total_revenue +
                                optional($total_sale)->total_campaign_amount +
                                optional($total_sale)->sum_total_discount +
                                optional($total_sale)->total_sale_return_amount +
                                optional($total_sale)->total_sale_damage_amount ??
                            0;
                    ?>
                    <tr>
                        <td>Total Sales Revenue</td>
                        <td class="text-right"><?php echo e(number_format($sale_revenue, 2)); ?></td>
                    </tr>

                    <tr>
                        <td>Sale Campaign Discounts (-)</td>
                        <td class="text-right"><?php echo e(number_format(optional($total_sale)->total_campaign_amount ?? 0, 2)); ?>

                        </td>
                    </tr>

                    <tr>
                        <td>Sale Discounts (-)</td>
                        <td class="text-right"><?php echo e(number_format(optional($total_sale)->sum_total_discount ?? 0, 2)); ?>

                        </td>
                    </tr>

                    <tr>
                        <td>Sale Return</td>
                        <td class="text-right">
                            <?php echo e(number_format(optional($total_sale)->total_sale_return_amount ?? 0, 2)); ?></td>
                    </tr>

                    <tr>
                        <td>Sale Damage Return</td>
                        <td class="text-right">
                            <?php echo e(number_format(optional($total_sale)->total_sale_damage_amount ?? 0, 2)); ?></td>
                    </tr>

                    <tr>
                        <td>Local Sale Revenue</td>
                        <td class="text-right"><?php echo e(number_format(optional($local_sale_data)->total_revenue ?? 0, 2)); ?>

                        </td>
                    </tr>

                    <tr>
                        <td>Local Sale Discount</td>
                        <td class="text-right">
                            <?php echo e(number_format(optional($local_sale_data)->sum_total_discount ?? 0, 2)); ?></td>
                    </tr>

                    <tr>
                        <td>Local Sale Campaign Discount</td>
                        <td class="text-right">
                            <?php echo e(number_format(optional($local_sale_data)->total_campaign_amount ?? 0, 2)); ?></td>
                    </tr>

                    <tr>
                        <td>Net Sales</td>
                        <td class="text-right">
                            <?php echo e(number_format($net_sale_amount, 2)); ?>

                        </td>
                    </tr>

                    <tr>
                        <td>Cost of Sale (-)</td>
                        <td class="text-right"><?php echo e(number_format($cost_of_sale, 2)); ?></td>
                    </tr>
                    <tr>
                        <td>Gross Profit</td>
                        <td class="text-right">
                            <?php
                                $total_net_profit = $net_sale_amount - $cost_of_sale;
                            ?>

                            <?php echo e(number_format($total_net_profit, 2)); ?>

                        </td>
                    </tr>
                    <tr>
                        <td>Other's Income (Commission)</td>
                        <td class="text-right">
                            <?php echo e(number_format($total_commission, 2)); ?>

                        </td>
                    </tr>
                    <?php $__currentLoopData = $total_expense; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($expense->category->category_name ?? 'N/A'); ?></td>
                            <td class="text-right"><?php echo e(number_format($expense->total_expense_amount, 2)); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>Salary Payment (-)</td>
                        <td class="text-right">
                            <?php echo e(number_format($salary_amount, 2)); ?>

                        </td>
                    </tr>

                    <tr>
                        <td>Rebate (-)</td>
                        <td class="text-right">
                            <?php echo e(number_format($total_rebate, 2)); ?>

                        </td>
                    </tr>

                    <?php
                        $total_main_expense =
                            $total_expense->sum('total_expense_amount') + $salary_amount + $total_rebate;
                        $balance = $total_net_profit + $total_commission - $total_main_expense;
                    ?>

                </tbody>
                <tfoot>

                    <tr>
                        <td><strong> Net Profit / Loss</strong></td>
                        <td class="text-right"><strong><?php echo e(number_format($balance, 2)); ?></strong></td>
                    </tr>
                </tfoot>
            </table>


        </div>
    </div>
</div>
<?php /**PATH E:\laragon\www\msparents\resources\views/report_view/getprofitreport.blade.php ENDPATH**/ ?>