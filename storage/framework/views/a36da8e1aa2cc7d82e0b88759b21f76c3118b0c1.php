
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

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="">Date Range <span class="material-icons"
                                            style="color: red;font-size: 10px;">star_rate</span></label>
                                    <div class="md-form m-0">
                                        <input class="form-control" id="daterange_5" type="text" name="date_range"
                                            placeholder="Select date" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="">Select Product</label>
                                    <div class="md-form m-0">
                                        <select class="form-control select2_demo" name="product_id" id="product_id">
                                            <option value="">Select an option</option>
                                            <?php foreach ($all_product as $key => $product): ?>
                                            <option value="<?php echo e($product->id); ?>"><?php echo e($product->product_name); ?> -
                                                <?php echo e($product->product_code); ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="">Company</label>
                                    <div class="md-form m-0">
                                        <select class="form-control select2_demo" name="brand_id" id="brand_id">
                                            <option value="">Select an option</option>
                                            <?php $__currentLoopData = $all_brand; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($brand->id); ?>"><?php echo e($brand->company_name); ?> </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-2">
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

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="">Damage Type</label>
                                    <div class="md-form m-0">
                                        <select class="form-control select2_demo" name="type" id="type">
                                            <option value="">All</option>
                                            <option value="Sale">Sale</option>
                                            <option value="Manual">Manual</option>

                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-1">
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

            var date_range = $('#daterange_5').val();
            var product_id = $('#product_id').val();
            var brand_id = $('#brand_id').val();
            var category_id = $('#category_id').val();
            var type = $('#type').val();


            if (date_range == '') {
                alert('Select From Date');
                return false;
            }


            $('#loader').removeAttr('style');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                'url': "<?php echo e(url('/getDamageReport')); ?>",
                'type': 'get',
                'dataType': 'text',
                data: {
                    date_range: date_range,
                    product_id: product_id,
                    brand_id: brand_id,
                    category_id: category_id,
                    type: type,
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

    <script>
        $(function() {
            // Predefined Date Ranges example
            var start = moment().subtract(29, 'days');
            var end = moment();
            $('#daterange_5').daterangepicker({
                startDate: start,
                endDate: end,
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1,
                        'month').endOf('month')]
                },
                buttonClasses: "btn",
                applyClass: "btn-primary",
                cancelClass: "btn-light",
                locale: {
                    format: 'DD-MM-YYYY' // Specify the date format here
                }
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/report/damageReport.blade.php ENDPATH**/ ?>