
<?php $__env->startSection('content'); ?>
    <div class="page-content fade-in-up">
        <!-- BEGIN: Page heading-->
        <div class="page-heading">
            <div class="page-breadcrumb">
                <h1 class="page-title">Damage Product Reports</h1>
            </div>
        </div>
        <!-- BEGIN: Page content-->
        <div>
            <div class="card">
                <div class="card-body">

                    <form class=" form-success mb-4" method="post">
                        <div class="row">

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="">Select Company</label>
                                    <div class="md-form m-0">
                                        <select class="form-control select2_demo" name="brand_id" id="brand_id">
                                            <option value="">Select an option</option>
                                            <?php $__currentLoopData = $all_company; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($brand->id); ?>"><?php echo e($brand->company_name); ?> </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="">Select Category</label>
                                    <div class="md-form m-0">
                                        <select class="form-control select2_demo" name="category_id" id="category_id">
                                            <option value="">Select an option</option>
                                            <?php $__currentLoopData = $all_category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($category->id); ?>"><?php echo e($category->category_name); ?> </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <button class="btn btn-primary btn-block" id="report" type="submit"
                                        style="margin-top:28px">REPORTS</button>
                                </div>
                            </div>

                        </div>
                        <?php echo Form::close(); ?>

                </div>
            </div>
            <center><img src="<?php echo e(URL::to('images/12.gif')); ?>" style="display: none;" id="loader" alt=""></center>
            <span id="get_content"></span>

        </div>
        <!-- END: Page content-->
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <script>
        $('#report').click(function(e) {
            e.preventDefault();

            var company_id = $('#brand_id').val();
            var category_id = $('#category_id').val();

            $('#loader').removeAttr('style');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                'url': "<?php echo e(url('/getdamagestockreport')); ?>",
                'type': 'get',
                'dataType': 'text',
                data: {
                    company_id: company_id,
                    category_id: category_id,
                },
                success: function(data) {
                    console.log(data);

                    if (data == 'f1') {
                        $('#loader').attr("style", "display: none;");
                    } else {
                        $('#loader').attr("style", "display: none;");
                        $('#get_content').html(data);
                    }
                }
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/report/damageStock.blade.php ENDPATH**/ ?>