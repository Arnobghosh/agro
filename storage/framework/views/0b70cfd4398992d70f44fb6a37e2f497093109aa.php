
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Borrow Send</h5>
                        <a href="<?php echo e(route('borrowhistory.index')); ?>" class="btn btn-primary btn-sm mb-10">Back</a>
                    </div>
                    <div class="card-body">
                        <?php echo $__env->make('components/alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                        <?php echo Form::open(['route' => 'borrowhistory.store', 'method' => 'post', 'files' => true]); ?>

                        <div class="row">
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Select Borrow Person<span style="color: red;">*</span></label>
                                    <select class="form-control select2_demo" id="borrow_id" name="borrow_id" required>
                                        <option value="">Select an option</option>
                                        <?php $__currentLoopData = $borrow; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $person): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($person->id); ?>"
                                                <?php echo e(old('borrow_id') == $person->id ? 'selected' : ''); ?>

                                                data-borrow-balance="<?php echo e($person->balance); ?>"><?php echo e($person->name); ?>

                                                <?php echo e($person->mobile); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>


                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Borrow Balance<span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="borrow_balance" value=""
                                        readonly>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Select Borrow Type<span style="color: red;">*</span></label>
                                    <select class="form-control select2_demo" id="bank_id" name="bank_id" required>
                                        <option value="">Select an Option</option>
                                        <?php $__currentLoopData = $all_bank; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($bank->id); ?>" bank_balance="<?php echo e($bank->bank_balance); ?>">
                                                <?php echo e($bank->bank_name . ' ' . $bank->account_number); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Bank Balance<span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="bank_balance" value="" readonly>
                                </div>
                            </div>


                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Borrow Send Amount <span style="color: red;">*</span></label>
                                    <input class="form-control" type="number" step="any" name="to_lend"
                                        value="<?php echo e(old('to_lend')); ?>" required>
                                </div>
                            </div>


                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Confirm Amount <span style="color: red;">*</span></label>
                                    <input class="form-control" type="number" step="any" name="confirm_amount"
                                        value="<?php echo e(old('confirm_amount')); ?>" required>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Transaction Date <span style="color: red;">*</span></label>
                                    <input class="form-control datetimepicker_5" type="text" name="transaction_date"
                                        value="<?php echo e(old('transaction_date') ? old('transaction_date') : date('d-m-Y')); ?>"
                                        required>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Remarks </label>
                                    <textarea name="remarks" class="form-control"><?php echo e(old('remarks')); ?></textarea>
                                </div>
                            </div>

                        </div>


                        <div class="form-group"><button class="btn btn-primary mr-2" type="submit"
                                id="collection_button">Submit</button></div>
                        <?php echo Form::close(); ?>

                    </div>
                </div>
            </div>
        </div>
    </div><!-- END: Page content-->
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
    <script>
        $("#bank_id").change(function(e) {
            e.preventDefault();

            var bank_balance = $("#bank_id :selected").attr('bank_balance');

            if (bank_balance) {
                $("[name=bank_balance]").val(bank_balance);
            } else {
                $("[name=bank_balance]").val('');
            }

        })

        $("#borrow_id").change(function(e) {
            e.preventDefault();

            var borrow_balance = $("#borrow_id :selected").attr('data-borrow-balance');
            $("[name=borrow_balance]").val(borrow_balance);
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/borrow_history/create.blade.php ENDPATH**/ ?>