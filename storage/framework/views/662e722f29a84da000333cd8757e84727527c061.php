
<?php $__env->startSection('content'); ?>
    <div class="page-content fade-in-up">
        <!-- BEGIN: Page heading-->
        <div class="page-heading">
            <div class="page-breadcrumb">
                <h1 class="page-title">Purchase Return Product Reports</h1>
            </div>
        </div>
        <!-- BEGIN: Page content-->
        <div>
            <div class="card">
                <div class="card-body">

                    <form class=" form-success mb-4" method="post">
                        <div class="row">

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="">Date Range <span class="material-icons"
                                            style="color: red;font-size: 10px;">star_rate</span></label>
                                    <div class="md-form m-0">
                                        <input class="form-control" id="daterange_5" type="text" name="date_range"
                                            placeholder="Select date" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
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
                                    <label class="">Select Suplier</label>
                                    <div class="md-form m-0">
                                        <select class="form-control select2_demo" name="supplier_id" id="supplier_id">
                                            <option value="">Select an option</option>
                                            <?php $__currentLoopData = $all_supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($supplier->id); ?>"><?php echo e($supplier->supplier_name); ?> ->
                                                    <?php echo e($supplier->contact_number); ?> -> <?php echo e($supplier->address ?? ''); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
            <center><img src="<?php echo e(URL::to('images/12.gif')); ?>" style="display: none;" id="loader" alt="">
            </center>
            <span id="get_content"></span>

        </div>
        <!-- END: Page content-->
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <script>
        $("#product_id").change(function(e) {
            e.preventDefault();

            var product_id = $("#product_id :selected").val();


            $.ajax({
                'url': "<?php echo e(url('/getproductwisecolor')); ?>",
                'type': 'get',
                'dataType': 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    product_id: product_id
                },
                success: function(data) {

                    if (data.status == 1) {

                        $("#color_id").empty();
                        var total_colors = data.all_colors.length;

                        if (total_colors == 1) {

                            data.all_colors.forEach(colors => {
                                const option = document.createElement('option');
                                option.value = colors.color_id;
                                option.textContent = colors.color.color_name;
                                document.getElementById('color_id').appendChild(option);
                            });


                        } else {

                            // Add "Select an option" prompt
                            const selectOption = document.createElement('option');
                            selectOption.value = "";
                            selectOption.textContent = "Select an option";
                            document.getElementById('color_id').appendChild(selectOption);

                            data.all_colors.forEach(colors => {
                                const option = document.createElement('option');
                                option.value = colors.color_id;
                                option.textContent = colors.color.color_name;
                                document.getElementById('color_id').appendChild(option);
                            });
                        }

                        $("#color_id").attr('required', true);
                    }
                }
            });
        })

        $('#report').click(function(e) {
            e.preventDefault();

            var date_range = $('#daterange_5').val();
            var product_id = $('#product_id').val();
            var color_id = $('#color_id').val();
            var brand_id = $('#brand_id').val();
            var category_id = $('#category_id').val();
            var supplier_id = $('#supplier_id').val();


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
                'url': "<?php echo e(url('/getpurchasereturnproductreport')); ?>",
                'type': 'post',
                'dataType': 'text',
                data: {
                    date_range: date_range,
                    product_id: product_id,
                    category_id: category_id,
                    supplier_id: supplier_id,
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

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/report/purchasereturnproductreport.blade.php ENDPATH**/ ?>