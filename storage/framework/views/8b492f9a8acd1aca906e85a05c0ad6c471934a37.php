
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Add Customer</h5>
                        <a href="<?php echo e(route('customer.index')); ?>" class="btn btn-primary btn-sm mb-10">Back</a>
                    </div>
                    <div class="card-body">
                        <?php echo $__env->make('components/alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                        <?php echo Form::open(['route' => 'customer.store', 'method' => 'post', 'files' => true]); ?>

                        <div class="row">


                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Customer Name <span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="full_name"
                                        value="<?php echo e(old('full_name')); ?>" required>
                                </div>
                            </div>

                            
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Shop Name </label>
                                    <input class="form-control" type="text" name="shop_name"
                                        value="<?php echo e(old('shop_name')); ?>">
                                </div>
                            </div>

                            
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Mobile Number <span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="mobile" value="<?php echo e(old('mobile')); ?>"
                                        required>
                                </div>
                            </div>

                            
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Area / Route <span style="color: red;">*</span></label>
                                    <select required
                                        class="form-control select2_demo <?php $__errorArgs = ['area_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        name="area_id">
                                        <option value="">Select an Area</option>
                                        <?php $__currentLoopData = $areas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $area): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($area->id); ?>"
                                                <?php echo e(old('area_id') == $area->id ? 'selected' : ''); ?>>
                                                <?php echo e($area->name); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>

                            
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Staff</label><span style="color: red;">*</span>
                                    <select required
                                        class="form-control select2_demo <?php $__errorArgs = ['staff_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        name="staff_id">
                                        <option value="">Select a staff</option>
                                        <?php $__currentLoopData = $staffs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($staff->id); ?>"
                                                <?php echo e(old('staff_id') == $staff->id ? 'selected' : ''); ?>>
                                                <?php echo e($staff->name); ?> <?php echo e($staff->number); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>

                            
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Address</label>
                                    <input class="form-control" type="text" name="address" value="<?php echo e(old('address')); ?>">
                                </div>
                            </div>

                            
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Previous Due <span style="color: red;">*</span></label>
                                    <input class="form-control" type="number" name="previous_due" step="any"
                                        value="<?php echo e(old('previous_due')); ?>" required>
                                </div>
                            </div>

                            
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Due Closing Date <span style="color: red;">*</span></label>
                                    <input class="form-control datetimepicker_5" type="text" name="closing_date"
                                        value="<?php echo e(old('closing_date', date('d-m-Y'))); ?>" required>
                                </div>
                            </div>

                            
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Remarks</label>
                                    <textarea name="note" class="form-control"><?php echo e(old('note')); ?></textarea>
                                </div>
                            </div>


                            <input type="hidden" name="status" value="active">

                        </div>

                        <div class="form-group"><button class="btn btn-primary mr-2" type="submit">Submit</button></div>
                        <?php echo Form::close(); ?>

                    </div>
                </div>
            </div>
        </div>
    </div><!-- END: Page content-->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/msparents/resources/views/customer/create.blade.php ENDPATH**/ ?>