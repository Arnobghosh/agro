<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Purchase Return Report From <?php echo date('d-m-Y', strtotime($from_date)); ?> To
                    <?php echo date('d-m-Y', strtotime($to_date)); ?>
                </h5>
            </div>
            <div class="col-md-2">
                <?php echo Form::open([
                    'url' => 'printpurchasereturnreport',
                    'method' => 'get',
                    'role' => 'form',
                    'class' => 'form-horizontal',
                ]); ?>

                <input type="hidden" name="from_date" value="<?php echo $from_date; ?>">
                <input type="hidden" name="to_date" value="<?php echo $to_date; ?>">
                <input type="hidden" name="supplier_id" value="<?php echo $supplier_id; ?>">
                <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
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
                        <th>Added By</th>
                        <th>Invoice</th>
                        <th>Supplier</th>
                        <th>Total Return</th>
                        <th>Quantity</th>
                        <th>Adjust Type</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $totalPayable = 0;
                        $totalPayment = 0;
                        $totalQuantity = 0;
                        $totalDiscount = 0;
                    ?>
                    <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($item['on_purhcase_date'])->format('d-m-Y h:i A')); ?></td>
                            <td><?php echo e($item->added_by->name); ?></td>
                            <td><?php echo e($item['random_number']); ?></td>
                            <td><?php echo e($item['supplier']['supplier_name']); ?></td>
                            <td><?php echo e(number_format($item['payable_amount'], 2)); ?></td>
                            <td><?php echo e($item['total_quantity']); ?></td>
                            <td>
                                <?php if($item->type == 1): ?>
                                    Due Adjust
                                <?php else: ?>
                                    <?php $__currentLoopData = $item->transactionables; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php echo e($transaction->bank->bank_name); ?>

                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>

                            </td>

                        </tr>
                        <?php
                            $totalPayable += $item['payable_amount'];
                            $totalPayment += $item['payment_amount'];
                            $totalQuantity += $item['total_quantity'];
                            $totalDiscount += $item['discount_amount'];
                        ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5">Total</th>
                        <th><?php echo e(number_format($totalPayable, 2)); ?></th>
                        <th><?php echo e($totalQuantity); ?></th>
                        <th></th>
                    </tr>
                </tfoot>

            </table>


        </div>
    </div>
</div>
<?php /**PATH E:\laragon\www\msparents\resources\views/report_view/getpurhcasereturnreport.blade.php ENDPATH**/ ?>