
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Return Bill Adjustment</h5>
                    </div>
                    <div class="card-body">
                        <?php echo $__env->make('components/alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                        <?php echo Form::open(['id' => 'collection', 'method' => 'post', 'files' => true]); ?>

                        <div class="row">

                            <input type="hidden" name="damage_return_id" value="<?php echo e($damage_return->id ?? ''); ?>">

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Supplier<span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="supplier" value="<?php echo e($damage_return->supplier->supplier_name ?? ''); ?>" readonly>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Mobile<span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="mobile" value="<?php echo e($damage_return->supplier->mobile ?? ''); ?>" readonly>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Invoice<span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="invoice" value="<?php echo e($damage_return->invoice ?? ''); ?>" readonly>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Total Amount<span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="total_price" value="<?php echo e($damage_return->total_price ?? ''); ?>" readonly>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Adjustment Amount<span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="adjustment_amount" value="<?php echo e($damage_return->adjustment_amount ?? ''); ?>" readonly>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Due Amount<span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="due_amount" value="<?php echo e($damage_return->due_amount ?? ''); ?>" readonly>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Select Adjustment Type<span style="color: red;">*</span></label>
                                    <select name="return_type" class="form-control select2_demo" id="return_type" required>
                                        <option value="">Select Return Type</option>
                                        <option value="cash">Cash Return</option>
                                        <option value="due">Due Adjust</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Adjustment Date <span style="color: red;">*</span></label>
                                    <input class="form-control datetimepicker_5" type="text" name="adjustment_date"
                                        value="<?php echo e(old('adjustment_date') ? old('adjustment_date') : date('d-m-Y')); ?>"
                                        required>
                                </div>
                            </div>


                            <div class="col-12">
                                <div class="row no_need_due_adjust d-none">
                                    <div class="col-12 col-md-6 col-lg-6">
                                        <div class="form-group mb-4">
                                            <label>Select Adjustment Method<span style="color: red;">*</span></label>
                                            <select class="form-control select2_demo" id="bank_id" name="bank_id">
                                                <option value="">Select an option</option>
                                                <?php $__currentLoopData = $all_bank; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($bank->id); ?>" bank_balance="<?php echo e($bank->bank_balance); ?>"
                                                        <?php echo e(old('bank_id') == $bank->id ? 'selected' : ''); ?>>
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
                                </div>

                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Adjustment Amount <span style="color: red;">*</span></label>
                                    <input class="form-control" type="number" step="any" name="adjustment_amount"
                                        value="<?php echo e(old('adjustment_amount')); ?>" required>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Rebate Amount <span style="color: red;">*</span></label>
                                    <input class="form-control" type="number" step="any" name="rebate_amount"
                                        value="<?php echo e(old('rebate_amount')); ?>">
                                </div>
                            </div>

                            <div class="col-12">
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

        $("#return_type").change(function(e) {
            e.preventDefault();

            var return_type = $(this).val();

            if (return_type == 'cash') {
                $(".no_need_due_adjust").removeClass('d-none');
            } else {
                $(".no_need_due_adjust").addClass('d-none');
            }
        });

        $("#customer_id").change(function(e) {
            e.preventDefault();

            var customer_due = $("#customer_id :selected").attr('due_amount');

            if (customer_due) {
                $("[name=due_amount]").val(customer_due)
            } else {
                $("[name=due_amount]").val('')
            }

        })

        $("#bank_id").change(function(e) {
            e.preventDefault();

            var bank_balance = $("#bank_id :selected").attr('bank_balance');

            if (bank_balance) {
                $("[name=bank_balance]").val(bank_balance);
            } else {
                $("[name=bank_balance]").val('');
            }

        })

        $("#collection").submit(function(e) {
            e.preventDefault();

            let myForm = document.getElementById('collection');
            let formData = new FormData(myForm);

            $("#collection_button").prop('disabled', true);

            $.ajax({
                'url': "<?php echo e(route('damage-return.adjustment.store')); ?>",
                'data': formData,
                'processData': false, // prevent jQuery from automatically transforming the data into a query string.
                'contentType': false,
                'type': 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {

                    $("#collection_button").prop('disabled', false);
                    if (data.status == "success") {

                        $('#collection')[0].reset(); // Resetting the form

                        Swal.fire({
                            position: "top-end",
                            icon: "success",
                            title: `${data.message}`,
                            showConfirmButton: false,
                            timer: 2999
                        });

                        setTimeout(() => {
                            location.reload();
                        }, 3000);


                    } else {
                        Swal.fire({
                            title: "Sorry !",
                            text: `${data.message}`,
                            type: "error"
                        });
                        return false
                    }
                }
            })


        })
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/damage-return/adjustment.blade.php ENDPATH**/ ?>