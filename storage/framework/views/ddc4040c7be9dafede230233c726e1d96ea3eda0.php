<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Claim Report From <?php echo date('d-m-Y', strtotime($from_date)); ?> To <?php echo date('d-m-Y', strtotime($to_date)); ?>
                </h5>
            </div>
            <div class="col-md-2">
                <?php echo Form::open([
                    'url' => 'printclaimreport',
                    'method' => 'get',
                    'role' => 'form',
                    'class' => 'form-horizontal',
                    'target' => '_blank',
                ]); ?>

                <input type="hidden" name="from_date" value="<?php echo $from_date; ?>">
                <input type="hidden" name="to_date" value="<?php echo $to_date; ?>">
                <input type="hidden" name="supplier_id" value="<?php echo $supplier_id; ?>">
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
                        <th>Supplir Name</th>
                        <th>Claim No</th>
                        <th>Details</th>
                        <th>Amount</th>
                        <th>Adjust Amount </th>
                        <th>Pending Amount </th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $totalPaymentAmount = 0;
                        $totalAdjustAmount = 0;
                    ?>
                    <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($item['adjusted_date'])->format('d-m-Y')); ?></td>
                            <td><?php echo e($item['supplier']['supplier_name']); ?></td>
                            <td><?php echo e($item['claim_number']); ?></td>
                            <td><?php echo e($item['claim_details']); ?></td>
                            <td><?php echo e($item['claim_amount']); ?></td>
                            <td><?php echo e($item['adjusted_amount']); ?></td>
                            <td><?php echo e($item['claim_amount'] - $item['adjusted_amount']); ?></td>
                            <td><?php echo e($item['remarks']); ?></td>
                        </tr>
                        <?php
                            $totalPaymentAmount += $item['claim_amount'];
                            $totalAdjustAmount += $item['adjusted_amount'];
                        ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5" class="text-right">Total</th>
                        <th><?php echo e(number_format($totalPaymentAmount, 2)); ?></th>
                        <th><?php echo e(number_format($totalAdjustAmount, 2)); ?></th>
                        <th><?php echo e(number_format($totalPaymentAmount - $totalAdjustAmount, 2)); ?></th>
                        <th colspan="2"></th>
                    </tr>
                </tfoot>


            </table>


        </div>
    </div>
</div>
<?php /**PATH E:\laragon\www\msparents\resources\views/report_view/getClaimReport.blade.php ENDPATH**/ ?>