<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Payment Report From <?php echo date('d-m-Y', strtotime($from_date)); ?> To <?php echo date('d-m-Y', strtotime($to_date)); ?>
                </h5>
            </div>
            <div class="col-md-2">
                <?php echo Form::open([
                    'url' => 'printpaymentreport',
                    'method' => 'get',
                    'role' => 'form',
                    'class' => 'form-horizontal',
                ]); ?>

                <input type="hidden" name="from_date" value="<?php echo $from_date; ?>">
                <input type="hidden" name="to_date" value="<?php echo $to_date; ?>">
                <input type="hidden" name="supplier_id" value="<?php echo $supplier_id; ?>">
                <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                <input type="hidden" name="bank_id" value="<?php echo $bank_id; ?>">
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
                        <th>Payment No</th>
                        <th>M.Payment</th>
                        <th>Supplier</th>
                        <th>Contact</th>
                        <th>Payment Amount</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $totalPaymentAmount = 0;
                    ?>
                    <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($item['on_payment_date'])->format('d-m-Y h:i A')); ?></td>
                            <td><?php echo e($item['added_by']['name']); ?></td>
                            <td><?php echo e($item['payment_no']); ?></td>
                            <td><?php echo e($item['manual_number']); ?></td>
                            <td><?php echo e($item['supplier']['supplier_name']); ?></td>
                            <td><?php echo e($item['supplier']['contact_number']); ?></td>
                            <td><?php echo e(number_format($item['payment_amount'], 2)); ?></td>
                            <td><?php echo e($item['remarks']); ?></td>
                        </tr>
                        <?php
                            $totalPaymentAmount += $item['payment_amount'];
                        ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="7">Total</th>
                        <th><?php echo e(number_format($totalPaymentAmount, 2)); ?></th>
                        <th></th>
                    </tr>
                </tfoot>

            </table>


        </div>
    </div>
</div>
<?php /**PATH E:\laragon\www\msparents\resources\views/report_view/getpaymentreport.blade.php ENDPATH**/ ?>