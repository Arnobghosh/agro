<div class="card">
    <div class="card-body">

        
        <div class="row mb-4">
            <div class="col-md-10 text-center">
                <h4 class="mb-0">Daily Summary Report</h4>
                <small>
                    <strong>Period:</strong> <?php echo e(date('d-m-Y', strtotime($from_date))); ?> to
                    <?php echo e(date('d-m-Y', strtotime($to_date))); ?>

                </small>
            </div>
            <div class="col-md-2">
                <?php echo Form::open(['url' => 'printDailySummaryReport','method' => 'get','role' => 'form','class'=>'form-horizontal', 'target' => '_blank']); ?>

                    <input type="hidden" name="from_date" value="<?php echo e($from_date); ?>">
                    <input type="hidden" name="to_date" value="<?php echo e($to_date); ?>">
                    <input type="hidden" name="bank_id" value="<?php echo e(request('bank_id')); ?>">
                    <button type="submit" style="float:right;" class="btn btn-success">
                        <i class="fa fa-print"></i> Print
                    </button>
                <?php echo Form::close(); ?>

            </div>
        </div>

        
        <div class="row mb-3">
            <div class="col-md-12">
                <h5><strong>Opening Balance:</strong> <?php echo e(number_format($opening, 2)); ?></h5>
            </div>
        </div>

        <div class="row">
            
            <div class="col-md-6">
                <h5>Debit Transactions</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Date</th>
                                <th>Bank</th>
                                <th>Purpose</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $debit_datas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($loop->iteration); ?></td>
                                    <td><?php echo e(\Carbon\Carbon::parse($item->on_transaction_date)->format('d-m-Y h:i A')); ?>

                                    </td>
                                    <td><?php echo e($item->bank->bank_name); ?></td>
                                    <td style="text-transform:capitalize;">
                                        <?php echo e($item->purpose); ?>

                                        <?php if($item->remarks): ?>
                                            <br><small><i><?php echo e($item->remarks); ?></i></small>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end"><?php echo e(number_format($item->debit, 2)); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">Total</th>
                                <th class="text-end"><?php echo e(number_format($debit_datas->sum('debit'), 2)); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            
            <div class="col-md-6">
                <h5>Credit Transactions</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Date</th>
                                <th>Bank</th>
                                <th>Purpose</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $credit_datas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($loop->iteration); ?></td>
                                    <td><?php echo e(\Carbon\Carbon::parse($item->on_transaction_date)->format('d-m-Y h:i A')); ?>

                                    </td>
                                    <td><?php echo e($item->bank->bank_name); ?></td>
                                    <td style="text-transform:capitalize;">
                                        <?php echo e($item->purpose); ?>

                                        <?php if($item->remarks): ?>
                                            <br><small><i><?php echo e($item->remarks); ?></i></small>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end"><?php echo e(number_format($item->credit, 2)); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">Total</th>
                                <th class="text-end"><?php echo e(number_format($credit_datas->sum('credit'), 2)); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        
        <div class="row mt-4">
            <div class="col-md-12">
                <h5>
                    <strong>Closing Balance:</strong>
                    <?php echo e(number_format($opening + $debit_datas->sum('debit') - $credit_datas->sum('credit'), 2)); ?>

                </h5>
            </div>
        </div>
    </div>
</div>
<?php /**PATH E:\laragon\www\msparents\resources\views/report_view/getdailysummeryreport.blade.php ENDPATH**/ ?>