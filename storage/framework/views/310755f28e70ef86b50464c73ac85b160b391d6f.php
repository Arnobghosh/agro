
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Salary Increase/Decrease</h5>
                        <a href="<?php echo e(url('salary')); ?>" class="btn btn-primary btn-sm mb-10">Back</a>
                    </div>
                    <div class="card-body">
                        <?php echo $__env->make('components/alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                        <form action="<?php echo e(route('salary.adjustment.store')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="row">

                                
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Select Staff<span style="color: red;">*</span></label>
                                        <select required class="form-control select2_demo" id="staff_id" name="staff_id">
                                            <option value="">Select Staff</option>

                                            <?php $__currentLoopData = $staffs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($staff->id); ?>"
                                                    <?php echo e(old('staff_id') == $staff->id ? 'selected' : ''); ?>>
                                                    <?php echo e($staff->name); ?> <?php echo e($staff->number); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                        </select>
                                    </div>
                                </div>

                                <input type="hidden" name="user_id" value="<?php echo e(auth()->user()->id); ?>">

                                
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Select Month<span style="color: red;">*</span></label>
                                        <select required class="form-control select2_demo" id="month" name="month">
                                            <option value="">Select Month</option>

                                            <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($month->month_number); ?>"
                                                    <?php echo e(old('month') == $month->month_number ? 'selected' : ''); ?>>
                                                    <?php echo e($month->month_name); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                        </select>
                                    </div>
                                </div>

                                
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Select Year<span style="color: red;">*</span></label>
                                        <select required name="year" id="year" class="form-control select2_demo">
                                            <option value="">Select Year</option>
                                            <?php for($i = 2019; $i <= 2050; $i++): ?>
                                                <option value="<?php echo e($i); ?>" <?php echo e(old('year') == $i ? 'selected' : ''); ?>><?php echo e($i); ?></option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>
                                </div>

                                
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Salary Amount<span style="color: red;">*</span></label>
                                        <input step="any" required placeholder="Enter Salary Amount"
                                            class="form-control <?php $__errorArgs = ['salary_amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" type="number"
                                            name="salary_amount" value="<?php echo e(old('salary_amount')); ?>">
                                        <?php $__errorArgs = ['salary_amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="text-left">
                                        <button type="submit" class="btn btn-primary">Save Salary Adjustment</button>
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- END: Page content-->
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <script>
        $(document).ready(function() {
            $('.select2_demo').select2();
            $('.datetimepicker_5').datetimepicker({
                format: 'Y-m-d',
                timepicker: false,
            });
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/salary/adjustment.blade.php ENDPATH**/ ?>