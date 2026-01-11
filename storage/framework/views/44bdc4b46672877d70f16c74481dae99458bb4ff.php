<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Collection Report From <?php echo date('d-m-Y', strtotime($from_date)); ?> To <?php echo date('d-m-Y', strtotime($to_date)); ?>
                </h5>
            </div>
            <div class="col-md-2">
                <?php echo Form::open([
                    'url' => 'printcollectionreport',
                    'method' => 'get',
                    'role' => 'form',
                    'class' => 'form-horizontal',
                    'target' => '_blank',
                ]); ?>

                <input type="hidden" name="from_date" value="<?php echo $from_date; ?>">
                <input type="hidden" name="to_date" value="<?php echo $to_date; ?>">
                <input type="hidden" name="customer_id" value="<?php echo $customer_id; ?>">
                <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                <input type="hidden" name="type" value="<?php echo $type; ?>">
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
                        <th>Memo No</th>
                        <th>M.Memo</th>
                        <th>Customer</th>
                        <th>Mobile</th>
                        <th>Collection Amount</th>
                        <th>Rebate Amount</th>
                        <th>Bank Name</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $totalCollectionAmount = 0;
                        $totalRebateAmount = 0;
                    ?>

                    <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                        
                        $totalCollectionAmount += $item['collection_amount'];
                        $totalRebateAmount += $item['rebate_amount'];
                        
                        ?>
                        <tr>
                            <td><?php echo e($item['id']); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($item['on_collection_date'])->format('d-m-Y h:i A')); ?></td>
                            <td><?php echo e($item['added_by']['name']); ?></td>
                            <td><?php echo e($item['memo_no']); ?></td>
                            <td><?php echo e($item['manual_memo']); ?></td>
                            <td><?php echo e($item['customer']['full_name']); ?></td>
                            <td><?php echo e($item['customer']['mobile']); ?></td>
                            <td><?php echo e(number_format($item['collection_amount'], 2)); ?></td>
                            <td><?php echo e(number_format($item['rebate_amount'], 2)); ?></td>
                            <td>
                                <?php $__currentLoopData = $item->transactionables; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php echo e($value->bank?->bank_name ?? ''); ?>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </td>
                            <td><?php echo e($item['remarks']); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="7"><strong>Total:</strong></td>
                        <td><strong><?php echo e(number_format($totalCollectionAmount, 2)); ?></strong></td>
                        <td><strong><?php echo e(number_format($totalRebateAmount, 2)); ?></strong></td>
                        <td></td> <!-- Remarks column -->
                        <td></td>
                    </tr>
                </tfoot>
            </table>


        </div>
    </div>
</div>
<?php /**PATH E:\laragon\www\msparents\resources\views/report_view/getcollectionreport.blade.php ENDPATH**/ ?>