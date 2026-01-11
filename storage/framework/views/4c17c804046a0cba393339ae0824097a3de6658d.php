
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Commission Collection</h5>
                        <a href="<?php echo e(route('commission.index')); ?>" class="btn btn-primary btn-sm mb-10">Back</a>
                    </div>
                    <div class="card-body">
                        <?php echo $__env->make('components/alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                        <?php echo Form::open(['id' => 'collection', 'method' => 'post', 'files' => true]); ?>

                        <div class="row">

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Select Supplier<span style="color: red;">*</span></label>
                                    <select class="form-control select2_demo" id="supplier_id" name="supplier_id" required>
                                        <option value="">Select an option</option>
                                        <?php $__currentLoopData = $all_supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($supplier->id); ?>" due_amount="<?php echo e($supplier->due_amount); ?>"
                                                <?php echo e(old('supplier_id') == $supplier->id ? 'selected' : ''); ?>>
                                                <?php echo e($supplier->supplier_name . ' ' . $supplier->mobile); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Due Amount<span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="due_amount" value="" readonly>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Select Type<span style="color: red;">*</span></label>
                                    <select class="form-control select2_demo" id="type" name="type" required>
                                        <option value="1">Due Adjust</option>
                                        <option value="2">Cash Receive</option>
                                    </select>
                                </div>
                            </div>


                            <div class="col-12 col-md-6 col-lg-6 main-type d-none">
                                <div class="form-group mb-4">
                                    <label>Select Collection Type<span style="color: red;">*</span></label>
                                    <select class="form-control" id="bank_id" name="bank_id">
                                        <option value="">Select an Option</option>
                                        <?php $__currentLoopData = $all_bank; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($bank->id); ?>" bank_balance="<?php echo e($bank->bank_balance); ?>"
                                                <?php echo e(old('bank_id') == $bank->id ? 'selected' : ''); ?>>
                                                <?php echo e($bank->bank_name . ' ' . $bank->account_number); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 main-type d-none">
                                <div class="form-group mb-4">
                                    <label>Bank Balance<span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="bank_balance" value="" readonly>
                                </div>
                            </div>


                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Commission Amount <span style="color: red;">*</span></label>
                                    <input class="form-control" type="number" step="any" name="commission_amount"
                                        required>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Commission Date <span style="color: red;">*</span></label>
                                    <input class="form-control datetimepicker_5" type="text" name="commission_date"
                                        value="<?php echo e(old('payment_date') ? old('payment_date') : date('d-m-Y')); ?>" required>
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
        $("#supplier_id").change(function(e) {
            e.preventDefault();

            var customer_due = $("#supplier_id :selected").attr('due_amount');

            if (customer_due) {
                $("[name=due_amount]").val(customer_due)
            } else {
                $("[name=due_amount]").val('')
            }
        })

        $('[name=type]').change(function(e) {
            e.preventDefault();

            var type = $(this).val();
            if (type == 1) {
                $(".main-type").addClass('d-none');
            } else {
                $(".main-type").removeClass('d-none');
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
                'url': "<?php echo e(route('commission.store')); ?>",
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
                            title: `Thanks! Commission Collection successfully completed`,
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
                },
                error: function(xhr) {
                    $("#collection_button").prop('disabled', false);

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        // You can replace alert with Swal or inline display
                        $.each(errors, function(key, value) {
                            Swal.fire({
                                icon: "error",
                                title: "Validation Error",
                                text: value[0],
                                timer: 2500
                            });
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error!",
                            text: "Something went wrong. Please try again."
                        });
                    }
                }
            })


        })
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/commission/create.blade.php ENDPATH**/ ?>