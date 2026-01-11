
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Expense</h5>
                        <a href="<?php echo e(url('expense')); ?>" class="btn btn-primary btn-sm mb-10">Back</a>
                    </div>
                    <div class="card-body">
                        <?php echo $__env->make('components/alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                        <?php echo Form::open(['id' => 'collection', 'method' => 'post', 'files' => true]); ?>

                        <div class="row">

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Select Expense Category<span style="color: red;">*</span></label>
                                    <select class="form-control select2_demo" id="category_id" name="category_id" required>
                                        <option value="">Select an option</option>
                                        <?php $__currentLoopData = $all_category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($category->id); ?>"
                                                <?php echo e(old('category_id') == $category->id ? 'selected' : ''); ?>>
                                                <?php echo e($category->category_name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Select Expense Type<span style="color: red;">*</span></label>
                                    <select class="form-control select2_demo" id="bank_id" name="bank_id" required>
                                        <option value="">Select an Option</option>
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


                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Expense Amount <span style="color: red;">*</span></label>
                                    <input class="form-control" type="number" step="any" name="expense_amount"
                                        value="<?php echo e(old('expense_amout')); ?>" required>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Expense Date <span style="color: red;">*</span></label>
                                    <input class="form-control datetimepicker_5" type="text" name="expense_date"
                                        value="<?php echo e(old('expense_date') ? old('expense_date') : date('d-m-Y')); ?>" required>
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

        $("#collection").submit(function(e) {
            e.preventDefault();

            let myForm = document.getElementById('collection');
            let formData = new FormData(myForm);

            let amount = parseFloat($("[name=expense_amount]").val());
            let bank_balance = parseFloat($("[name=bank_balance]").val());

            if (amount == 0 || amount == '') {
                Swal.fire({
                    title: "Sorry !",
                    text: `Please Input Expense amount.`,
                    icon: "error"
                });
                return false
            }
            if (amount > bank_balance) {
                Swal.fire({
                    title: "Sorry !",
                    text: `Expense amount cannot be greater than bank balance.`,
                    icon: "error"
                });
                return false
            }

            $("#collection_button").prop('disabled', true);

            $.ajax({
                'url': "<?php echo e(route('expense.store')); ?>",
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
                            title: `Thanks! Expense successfully completed`,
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

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/expense/create.blade.php ENDPATH**/ ?>