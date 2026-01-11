
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Create Category</h5>
                    </div>
                    <div class="card-body">
                        <?php echo $__env->make('components/alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                        <?php echo Form::open(['route' => 'category.store','method' => 'post','files' => true]); ?>


                            <div class="form-group mb-4">
                                <label>Category Name<span style="color: red;">*</span></label>
                                <input class="form-control" type="text" name="category_name" value="<?php echo e(old('category_name')); ?>" required="">
                            </div>

                            <div class="form-group"><button class="btn btn-primary mr-2" type="submit">Submit</button></div>
                        <?php echo Form::close(); ?>

                    </div>
                </div>
            </div>
        </div>
    </div><!-- END: Page content-->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/product/category/create.blade.php ENDPATH**/ ?>