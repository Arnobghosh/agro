
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Create Company</h5>
                        <a href="<?php echo e(url('company')); ?>" class="btn btn-primary btn-sm mb-10">Back</a>
                    </div>
                    <div class="card-body">
                        <?php echo $__env->make('components/alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                        <?php echo Form::open(['route' => 'company.store', 'method' => 'post', 'files' => true]); ?>

                        <div class="row">
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Company Name<span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="company_name"
                                        value="<?php echo e(old('company_name')); ?>" required="">
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Conact Number</label>
                                    <input class="form-control" type="text" name="contact_number"
                                        value="<?php echo e(old('contact_number')); ?>">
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
                                    <label>Logo </label>
                                    <input class="form-control" type="file" name="logo">
                                </div>
                            </div>
                        </div>


                        <div class="form-group"><button class="btn btn-primary mr-2" type="submit">Submit</button></div>
                        <?php echo Form::close(); ?>

                    </div>
                </div>
            </div>
        </div>
    </div><!-- END: Page content-->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/product/company/create.blade.php ENDPATH**/ ?>