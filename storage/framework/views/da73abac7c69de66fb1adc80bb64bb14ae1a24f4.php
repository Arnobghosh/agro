
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Edit Product</h5>
                        <a href="<?php echo e(route('product.index')); ?>" class="btn btn-primary btn-sm mb-10">Back</a>
                    </div>
                    <div class="card-body">
                        <?php echo $__env->make('components/alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                        <?php echo Form::open(['route' => ['product.update', $info->id], 'method' => 'put', 'files' => true]); ?>

                        <div class="row">

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Select Company<span style="color: red;">*</span></label>
                                    <select class="form-control select2_demo" id="company_id" name="company_id" required>
                                        <option value="">Select an option</option>
                                        <?php foreach ($all_brand as $key => $brand): ?>
                                        <option value="<?php echo e($brand->id); ?>"
                                            <?php echo e($brand->id == $info->company_id ? 'selected' : ''); ?>>
                                            <?php echo e($brand->company_name); ?>

                                        </option>
                                        <?php endforeach ?>
                                    </select>
                                </div>
                            </div>


                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Select Category <span style="color: red;">*</span></label>
                                    <select class="form-control select2_demo" id="category_id" name="category_id" required>
                                        <option value="">Select an option</option>
                                        <?php foreach ($all_category as $key => $category): ?>
                                        <option value="<?php echo e($category->id); ?>"
                                            <?php echo e($category->id == $info->category_id ? 'selected' : ''); ?>>
                                            <?php echo e($category->category_name); ?></option>
                                        <?php endforeach ?>
                                    </select>
                                </div>
                            </div>


                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Select Unit <span style="color: red;">*</span></label>
                                    <select class="form-control select2_demo" id="unit_id" name="unit_id" required>
                                        <option value="">Select an option</option>
                                        <?php foreach ($all_unit as $key => $unit): ?>
                                        <option value="<?php echo e($unit->id); ?>"
                                            <?php echo e($unit->id == $info->unit_id ? 'selected' : ''); ?>><?php echo e($unit->unit_name); ?>

                                        </option>
                                        <?php endforeach ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Product Name <span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="product_name"
                                        value="<?php echo e($info->product_name); ?>" required>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Box Size <span style="color: red;">*</span></label>
                                    <input class="form-control" type="number" name="box_size"
                                        value="<?php echo e($info->box_size); ?>" required step="any">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 d-none">
                                <div class="form-group mb-4">
                                    <label>Weight</label>
                                    <input class="form-control" type="text" name="weight" value="<?php echo e($info->weight); ?>">
                                </div>
                            </div>


                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Purchase Price <span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="purchase_price"
                                        value="<?php echo e(old('purchase_price', $info->purchase_price)); ?>" required>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Sale Price <span style="color: red;">*</span></label>
                                    <input class="form-control" type="text" name="sale_price"
                                        value="<?php echo e(old('sale_price', $info->sale_price)); ?>" required>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Retail Price <span style="color: red;">*</span></label>
                                    <input class="form-control" type="number" name="retail_price"
                                        value="<?php echo e($info->retail_price); ?>" required step="any">
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Referral Amount <span style="color: red;">*</span></label>
                                    <input class="form-control" type="number" name="referral_amount"
                                        value="<?php echo e($info->referral_amount); ?>" required step="any">
                                </div>
                            </div>


                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label class="active">Product Image <span class="text-danger">*</span></label>
                                    <br>
                                    <img src="<?php echo e(URL::to('public/images/product/' . $info->image)); ?>"
                                        alt="<?php echo e($info->product_name); ?>" width="200" height="200">
                                    <input class="form-control" type="file" name="image">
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
<?php $__env->startSection('script'); ?>
    <script>
        $(document).ready(function() {
            $('.js-example-basic-multiple').select2();

            $('#multiselect_1').multiSelect();
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#color_id').on('change', function() {
                var selectedOptions = $(this).find('option:selected');
                var $colorTableBody = $('#color-table-body');

                // Iterate through selected options and add them to the table if not already added
                selectedOptions.each(function() {
                    var colorId = $(this).val();
                    var colorName = $(this).text();


                    $('#color_id option[value="' + colorId + '"]').prop('selected', false);
                    var aleady_select = $colorTableBody.find(`tr[data-color-id="${colorId}"]`)
                        .length;
                    if (aleady_select != 0) {
                        $('#color_id option[value="' + colorId + '"]').prop('selected', true);
                        console.log("Hello World!");
                    }

                    // Check if the color is already in the table
                    if (aleady_select == 0) {
                        $('#color_id option[value="' + colorId + '"]').prop('selected', true);
                        // Create a new row
                        var newRow = `
                        <tr data-color-id="${colorId}">
                            <td>${colorName}</td>
                            <td class="d-flex">
                                <input type="hidden" name="main_size_id[]" value="${colorId}">
                                <input type="text" name="main_color_code[]" class="form-control">
                                <button type="button" class="generate-code-btn"><i class="fa fa-refresh text-success" aria-hidden="true"></i></button>
                            </td>
                            <td name="color_purchase"><input type="text" name="main_color_purchase[]" class="form-control main_color_purchase"></td>
                            <td><input type="text" name="main_color_sale[]" class="form-control main_color_sale"></td>
                            <td> <input type="text" name="main_color_discount[]" class="form-control main_color_discount"></td>
                            <td>
                                <select name="discount_type[]" class="form-control">
                                    <option value="1">Flat</option>
                                    <option value="0">Percentage</option>
                                </select>
                            </td>
                            <td>
                                <select name="main_status[]" class="form-control">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger remove-row-btn">Remove</button>
                            </td>
                        </tr>
                    `;

                        // Append the new row to the table body
                        $colorTableBody.append(newRow);
                    }
                });
            });

            // Event listener for the remove button
            $(document).on('click', '.remove-row-btn', function() {
                var $row = $(this).closest('tr');
                var colorId = $row.data('color-id');

                // Remove the row from the table
                $row.remove();

                // Deselect the corresponding option in the dropdown
                $('#color_id option[value="' + colorId + '"]').prop('selected', false);
            });

            // Handle button click to generate a random 6-digit number
            $('#color-table-body').on('click', '.generate-code-btn', function() {
                var randomCode = Math.floor(10000000 + Math.random() *
                    90000000); // Generate an 8-digit random number
                $(this).siblings('input[name="main_color_code[]"]').val(
                    randomCode); // Set the random number in the input field
            });


        });

        function removeOnThis(e) {
            e.preventDefault();
            $(e.target).closest('tr').remove();
        }


        $(document).ready(function() {

            $("#wholesale_price_checked").change(function(e) {
                e.preventDefault();

                // Toggle the checked state
                if ($(this).is(":checked")) {
                    $(this).removeAttr("checked");
                } else {
                    $(this).attr("checked", "checked");
                }
            });

            $("#sale_price_checked").change(function(e) {
                e.preventDefault();

                // Toggle the checked state
                if ($(this).is(":checked")) {
                    $(this).removeAttr("checked");
                } else {
                    $(this).attr("checked", "checked");
                }
            });

            $("#discount_checked").change(function(e) {
                e.preventDefault();

                // Toggle the checked state
                if ($(this).is(":checked")) {
                    $(this).removeAttr("checked");
                } else {
                    $(this).attr("checked", "checked");
                }
            });


            $('body').on('keyup', '.main_wholesale_price', function(e) {
                e.preventDefault();

                var main_color_purchase = $(this).val();
                var checked = $("#wholesale_price_checked").is(":checked");


                if (checked == 1) {
                    // Set the value of all inputs with the same name
                    $("[name='main_wholesale_price[]']").each(function() {
                        $(this).val(main_color_purchase);
                    });
                }
            });


            $('body').on('keyup', '.main_color_sale', function(e) {
                e.preventDefault();

                var main_color_purchase = $(this).val();
                var checked = $("#sale_price_checked").is(":checked");


                if (checked == 1) {
                    // Set the value of all inputs with the same name
                    $("[name='main_color_sale[]']").each(function() {
                        $(this).val(main_color_purchase);
                    });
                }
            });


            $('body').on('keyup', '.main_color_discount', function(e) {
                e.preventDefault();

                var main_color_purchase = $(this).val();
                var checked = $("#discount_checked").is(":checked");


                if (checked == 1) {
                    // Set the value of all inputs with the same name
                    $("[name='main_color_discount[]']").each(function() {
                        $(this).val(main_color_purchase);
                    });
                }
            });


        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/msparents/resources/views/product/edit.blade.php ENDPATH**/ ?>