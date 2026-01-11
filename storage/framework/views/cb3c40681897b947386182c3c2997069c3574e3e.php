
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-12 col-lg-12 mt-4 mt-lg-0">
                <div class="card">
                    <div class="card-header">
                        <h5 class="box-title">Create Local Sale</h5>
                    </div>
                    <div class="card-body">


                        <form id="form-submit" style="margin-top: -20px;">

                            <div class="col-12 bg-green text-white">
                                <h4>Supplier Details</h4>
                            </div>

                            <div class="row border-bottom pb-4">

                                <div class="col-12 col-md-2 col-lg-2">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="showroom">Invoice No <span style="color: red;">*</span></label>
                                        </div>
                                        <input type="text" class="form-control" name="invoice"
                                            value="LOCALSALE-<?php echo e(time()); ?>" />
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="sale_date">Sale Date<span style="color: red;">*</span></label>
                                        </div>
                                        <input type="text" class="form-control datetimepicker_5" id="sale_date"
                                            name="sale_date" value="<?php echo e(date('d-m-Y')); ?>" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2">
                                    <div class="form-group mb-4">
                                        <label>Type <span style="color: red;">*</span></label>
                                        <select class="form-control select2_demo" id="type" name="type" required>
                                            <option value="1">Whole Sale</option>
                                            <option value="2">Retail Sale</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-5 col-lg-5">
                                    <div class="form-group mb-4">
                                        <label>Select Customer <span style="color: red;">*</span></label>
                                        <select class="form-control select2_demo" id="customer_id" name="customer_id"
                                            required>
                                            <option value="">Select an option</option>
                                            <?php foreach ($customers as $key => $customer): ?>
                                            <option value="<?php echo e($customer->id); ?>">
                                                <?php echo e($customer->full_name); ?> - <?php echo e($customer->mobile); ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-1 col-lg-1">
                                    <div class="form-group mb-4">
                                        <button class="btn btn-success btn-sm" style="margin-top: 2.3rem!important" type="button" data-toggle="modal" data-target="#exampleModalCenter">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </form>

                        <div class="row">
                            <div class="col-12 col-md-5 col-lg-5 mt-3">
                                <div class="form-group mb-4">
                                    <label>Select Company</label>
                                    <select class="form-control select2_demo" id="company_id" name="company_id" required>
                                        <option value="">Select an option</option>
                                        <?php foreach ($all_company as $key => $company): ?>
                                        <option value="<?php echo e($company->id); ?>"
                                            <?php echo e($company->id == old('company_id') ? 'selected' : ''); ?>>
                                            <?php echo e($company->company_name); ?>

                                        </option>
                                        <?php endforeach ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-1 col-lg-1 mt-5">
                                <button class="form-control btn btn-success" id="searchbutton"><i class="fa fa-search"></i>
                                    &nbsp; Get All</button>
                                <img src="<?php echo e(URL::to('images/6.gif')); ?>" alt="" style="display: none;"
                                    id="loading">
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 mt-3">
                                <div class="form-group mb-4">
                                    <label>Select Product</label>
                                    <select class="form-control select2_demo" id="product_id" name="product_id" required>
                                        <option value="">Select Company First</option>

                                    </select>
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="pur_item_table">

                                        <thead>
                                            <tr class="bg-primary text-white">
                                                <th>Name</th>
                                                <th class="d-none">Code</th>
                                                <th class="d-none">Unit</th>
                                                <th class="d-none">Box Size</th>
                                                <th style="text-align: right">Net Unit Price</th>
                                                <th style="text-align: right">Box Qty</th>
                                                <th style="text-align: right">Single Qty</th>
                                                <th style="text-align: right;">Free Qty</th>
                                                <th style="text-align: right;display:none">Tax</th>
                                                <th style="text-align: right">Subtotal</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                        <tfoot>
                                            <tr class="bg-primary text-white">
                                                <th>Total</th>
                                                <td class="d-none"></td>
                                                <td class="d-none"></td>
                                                <td class="d-none"></td>
                                                <th></th>
                                                <th class="text-right" id="total_box_quantity">0</th>
                                                <th class="text-right" id="total_quantity">0</th>
                                                <th class="text-right" id="total_free">0.00
                                                </th>
                                                <th class="text-right d-none" style="display:none" id="total_tax">0.00</th>
                                                <th class="text-right" id="total_amount">0.00</th>
                                                <th>&times;</th>
                                            </tr>
                                        </tfoot>

                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">


                            <div class="col-12 col-md-4 col-lg-4">
                                <div class="form-group mb-4">
                                    <div class="w-100 d-flex justify-content-between pr-2">
                                        <label for="order_discount"> Sale Discount</label>
                                    </div>
                                    <input type="text" class="form-control discount" id="order_discount"
                                        name="order_discount" />
                                </div>
                            </div>
                            <div class="col-12 col-md-4 col-lg-4">
                                <div class="form-group mb-4">
                                    <div class="w-100 d-flex justify-content-between pr-2">
                                        <label for="order_discount">Campaign Discount</label>
                                    </div>
                                    <input type="text" class="form-control discount" id="campaign_discount"
                                        name="campaign_discount" />
                                </div>
                            </div>

                            <div class="col-12 col-md-4 col-lg-4">
                                <div class="form-group mb-4">
                                    <div class="w-100 d-flex justify-content-between pr-2">
                                        <label for="remarks"> Note</label>
                                    </div>
                                    <input type="text" class="form-control discount" id="remarks" name="remarks" />
                                </div>
                            </div>

                            <div class="col-12" id="field_container">
                                <div class="d-flex flex-column flex-md-row align-items-md-center" style=" gap: 12px;">
                                    <div class="d-flex align-items-md-center flex-column flex-md-row bank-data-info"
                                        style="flex-grow: 1; gap: 12px;">
                                        <div class="form-group mb-md-4 w-100">
                                            <label style="text-wrap: nowrap;">Payment Method</label>
                                            <select class="form-control bank_type" id="bank_type" name="bank_type"
                                                required>
                                                <option value="">Select an option</option>
                                                <option value="Cash">Cash</option>
                                                <option value="Bank">Bank</option>
                                                <option value="Mobile Bank">Mobile Bank</option>
                                                <option value="Others">Others</option>
                                            </select>
                                        </div>
                                        <div class="form-group referance_no d-none mb-md-4 w-100">
                                            <label>Account</label>
                                            <select class="form-control select2_demo bank_id" id="bank_id"
                                                name="bank_id" required>
                                                <option value="">Select an option</option>

                                            </select>
                                        </div>
                                        <div class="form-group referance_no d-none mb-md-4 w-100">
                                            <label>Reference No</label>
                                            <input class="form-control main_referance_no" type="text"
                                                name="referance_no">
                                        </div>
                                        <div class="form-group mb-md-4 w-100">
                                            <label>Amount</label>
                                            <input class="form-control collection_amount" type="number" step="any"
                                                name="collection_amount[]" required>
                                        </div>
                                    </div>
                                    <button class="btn btn-danger mt-1 remove" onclick="removeField(this)">
                                        <i class="ft-trash"></i>
                                    </button>
                                    <button class="btn btn-success mt-1" onclick="addField()">
                                        <i class="ft-plus"></i>
                                    </button>
                                </div>
                            </div>


                            <div class="col-12">
                                

                                <table class="table table-bordered">
                                    <thead class="bg-primary text-white">
                                        <tr>
                                            <th><strong>Items</strong><span class="float-right" id="item">0.00</span>
                                            </th>
                                            <th><strong>Total</strong><span class="float-right"
                                                    id="total_sub_amount">0.00</span>
                                            </th>
                                            <th><strong>Order Discount</strong><span class="float-right"
                                                    id="order_total_discount">0.00</span>
                                            </th>
                                            
                                            <th><strong>Grand Total</strong><span class="float-right"
                                                    id="grand_total">0.00</span>
                                            </th>
                                        </tr>
                                    </thead>
                                </table>

                                <div class="row payment_section">
                                    <div class="col-12 col-md-4 col-lg-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label for="net_total">Net Total</label>
                                            <input type="text" class="form-control" name="net_total" id="net_total"
                                                value="0.00" readonly="">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4 col-lg-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label for="paid_amount">Paid Amount</label>
                                            <input type="text" class="form-control" name="paid_amount"
                                                id="paid_amount" value="0.00" readonly>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4 col-lg-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label for="due_amount">Due Amount</label>
                                            <input type="text" class="form-control" name="due_amount" id="due_amount"
                                                value="0.00" readonly="">
                                        </div>
                                    </div>
                                </div>


                                <div class="d-flex justify-content-center g-2">
                                    <button class="btn btn-danger btn-sm" onclick="locationreload(event)"><i
                                            class="fa fa-refresh" aria-hidden="true"></i> Reset</button>
                                    <button class="btn btn-success btn-sm bill_create"><i class="fa fa-floppy-o"
                                            aria-hidden="true"></i> Save</button>
                                </div>

                            </div>

                        </div>



                    </div>
                </div>
            </div>
        </div>
    </div><!-- END: Page content-->

    <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">Add Customer</h5><button class="close" type="button" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                </div>

                <?php echo Form::open(['id' => 'addCustomer','method' => 'post','files' => true]); ?>

                <div class="modal-body">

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
                                <label>Address</label>
                                <input class="form-control" type="text" name="address" value="<?php echo e(old('address')); ?>">
                            </div>
                        </div>

                        
                        <div class="col-12">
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

                        
                        <div class="col-12">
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


                        <input type="hidden" name="status" value="active">

                    </div>


                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" type="button" data-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="submit" id="customer_submit">Save</button>
                </div>
                <?php echo Form::close(); ?>


            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <script>
        $(function() {

            function mulitcartupdate(datas) {
                var type = $("[name=type] :selected").val();
                datas.forEach(function(data) {
                    var product_id = data.id;
                    var product_name = data.product_name;
                    var product_code = data.product_code;
                    var unit_name = data.unit.unit_name;
                    var sale_price = type == 1 ? data.sale_price : data.retail_price || 0;
                    var available_qty = data.stock ? parseFloat(data.stock.available_stock) : 0;


                    var isAlreadyInCart = false;
                    $('#pur_item_table tbody tr').each(function() {
                        var tbl_product_id = $(this).find('.product_id').eq(0).val();


                        if (tbl_product_id == product_id) {
                            if (!isAlreadyInCart) {
                                isAlreadyInCart = true;
                                const rowData = getRowData(this);
                                let totalQuantity = rowData.quantity + 1 || 0;
                                let totalBoxQuantity = rowData.box_quantity;
                                let box_size = rowData.box_size;

                                let totalDiscount = 0;
                                let totalAmount = sale_price * ((totalBoxQuantity * box_size) +
                                    totalQuantity);

                                $(this).find('.quantity').val(totalQuantity);
                                $(this).find('td').eq(5).val(totalBoxQuantity.toFixed(4));
                                $(this).find('td').eq(9).text(totalAmount.toFixed(4));
                            }
                        }
                    });

                    if (!isAlreadyInCart) {
                        var quantity = 0;
                        var boxquantity = 0;
                        var total_amount = quantity * sale_price;

                        var newRow = `
                        <tr class="total-row">
                            <td class="d-grid g-2 align-items-center">
                                <input type='hidden' class='product_id' value='${product_id}' />

                               <div>
                                    ${product_name}
                                    <br>
                                        Box Size : <strong>${data.box_size}</strong>
                                    <br>
                                        Available : <strong>${available_qty}</strong>${unit_name}
                                </div>
                            </td>
                            <td class="d-grid g-2 align-items-center d-none">${product_code}
                            </td>
                            <td class="d-none">${unit_name}</td>
                            <td class="box_size d-none">${data.box_size}</td>
                            <td><input class='form-control text-center sale_price' type="number" step="any" value='${sale_price}' name="sale_price" /></td>
                            <td><input class='form-control text-center box_quantity' type="number" step="any" value='${boxquantity}' name="box_quantity" /></td>
                            <td><input class='form-control text-center quantity' type="number" step="any" value='${quantity}' name="quantity" /></td>
                            <td><input class='form-control text-center free_qty' value='0' name="free_qty" type="number" step="any" /></td>
                            <td class="text-right d-none">0</td>
                            <td class="text-right">${total_amount.toFixed(4)}</td>
                            <td>
                                <a style="line-height:15px!important;background:#f00;"
                                onclick="pur_table_remove($(this).closest('tr').index());"
                                class="btn btn-danger btn-sm text-white">Remove</a>
                            </td>
                        </tr>`;
                        $('#pur_item_table tbody').append(newRow);
                    }

                    toastr.success('Success, Product Successfuully Added', {
                        "closeButton": false,
                        "debug": false,
                        "newestOnTop": false,
                        "progressBar": true,
                        "positionClass": "toast-top-right",
                        "preventDuplicates": false,
                        "onclick": null,
                        "showDuration": "300",
                        "hideDuration": "1000",
                        "timeOut": "5000",
                        "extendedTimeOut": "1000",
                        "showEasing": "swing",
                        "hideEasing": "linear",
                        "showMethod": "fadeIn",
                        "hideMethod": "fadeOut"
                    });

                    $(".barcode_searchs").val('');
                    calculateTotals();
                });
            }


            function getallProduct(e) {
                e.preventDefault(); // Prevent default form submission

                var company = $('#company_id').val();
                if (!company) {
                    alert('Please select a company!');
                    return; // If no company is selected, exit the function early
                }

                $("#loading").show(); // Show loading indicator

                // Setup CSRF token for AJAX requests
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                // AJAX Request
                $.ajax({
                    url: "<?php echo e(url('/getcompanywiseproduct')); ?>",
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        company_id: company
                    },
                    success: function(data) {
                        $('#pur_item_table tbody').empty();
                        if (data.color_stock_data) {
                            mulitcartupdate(data
                                .color_stock_data); // Make sure this function is defined
                        } else {
                            console.log('No color_stock_data found');
                        }
                    },
                    error: function(response) {
                        $(".text-danger").remove(); // Remove previous error messages

                        if (response.responseJSON && response.responseJSON.errors) {
                            // Display error messages if available
                            $.each(response.responseJSON.errors, function(field_name, error) {
                                $('[name=' + field_name + ']').after(
                                    '<span class="text-danger">' +
                                    error + '</span>');
                            });
                        } else {
                            // Handle other errors that may not contain validation errors
                            console.error('An unexpected error occurred:', response);
                        }
                    },
                    // Always hide the loading indicator, regardless of success or failure
                    complete: function() {
                        $("#loading").hide(); // Hide loading indicator
                    }
                });
            }
            $("#searchbutton").click(function(e) {
                getallProduct(e);
            });
            $(document).on('change', '#type', function(e) {
                getallProduct(e);
            })

            $("#company_id").change(function() {
                var company_id = $(this).val();
                $.ajax({
                    url: "<?php echo e(url('getproductcompanywise')); ?>",
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        company_id: company_id,
                    },
                    success: function(response) {
                        $('#product_id').empty();
                        $('#product_id').append('<option value="">Select an option</option>');
                        if (response.products && response.products.length > 0) {
                            response.products.forEach(function(product) {
                                $('#product_id').append(
                                    `<option value="${product.id}">${product.product_name}</option>`
                                );
                            });
                        } else {
                            $('#product_id').append(
                                '<option value="">No products found</option>');
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            title: "Sorry!",
                            text: 'An error occurred during the request.',
                            icon: "error"
                        });
                    }
                });
            });
            $("#product_id").change(function() {
                var product_id = $(this).val();
                $.ajax({
                    url: "<?php echo e(url('getpurchaseselectedproduct')); ?>",
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        product_id: product_id,
                    },
                    success: function(response) {

                        if (response.status == "success") {
                            mulitcartupdate(response.color_stock_data);
                        } else {
                            Swal.fire({
                                title: "Sorry!",
                                text: `${response.message}`,
                                icon: "error"
                            });
                        }


                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            title: "Sorry!",
                            text: 'An error occurred during the request.',
                            icon: "error"
                        });
                    }
                });
            });
        });
    </script>

    <script>
        function getRowData(row) {
            const $row = $(row);
            return {
                product_id: $row.find('.product_id').val(),
                color_id: $row.find('.color_id').val(),
                product_name: $row.find('div').eq(0).text(),
                colorCode: $row.find('div').eq(1).text(),
                box_size: $row.find('.box_size').text(),
                box_quantity: parseFloat($row.find('.box_quantity').val()) || 0,
                quantity: parseFloat($row.find('.quantity').val()) || 0,
                free_qty: parseFloat($row.find('.free_qty').val()) || 0,
                sale_price: parseFloat($row.find('input[name="sale_price"]').val()) || 0,
                discountAmount: parseFloat($row.find('td').eq(5).text()),
                total_amount: parseFloat($row.find('td').eq(9).text()) || 0
            };
        }


        function updateRow(row, updatedData) {
            const $row = $(row);


            var box_size = updatedData.box_size;
            var box_quantity = updatedData.box_quantity;
            var quantity = updatedData.quantity;
            var sale_price = parseFloat(updatedData.sale_price);
            var total_sale_price = ((box_size * box_quantity) + quantity) * sale_price;

            // $row.find('input[name="sale_price"]').val(sale_price);
            $row.find('td').eq(9).text(total_sale_price.toFixed(4));

        }

        function calculateTotals() {
            let totalQuantity = 0;
            let totalBoxQuantity = 0;
            let totalDiscount = 0;
            let totalAmount = 0;
            let total_item = 0;
            let totalFree = 0;
            $('tr.total-row').each(function() {
                total_item += 1;
                const rowData = getRowData(this);
                totalQuantity += rowData.quantity || 0;
                totalBoxQuantity += rowData.box_quantity || 0;
                totalDiscount += rowData.discountAmount || 0;
                totalAmount += rowData.total_amount || 0;
                totalFree += rowData.free_qty || 0;
            });

            // Parse and handle discount-related values
            let discount = parseFloat($("[name=order_discount]").val()) || 0;
            let campaign_discount = parseFloat($("[name=campaign_discount]").val()) || 0;
            let adjustmentAmount = parseFloat($("[name=adjustment_balance]").val()) || 0;
            let paidAmount = parseFloat($("[name=paid_amount]").val()) || 0;
            let order_tax = parseFloat($("[name=order_tax]").val()) || 0;
            let shipping_cost = parseFloat($("[name=shipping_cost]").val()) || 0;
            let payment_status = $("#payment_status :selected").val();



            var all_collection = document.querySelectorAll('.collection_amount');
            var total_collection_amount = 0;
            all_collection.forEach(element => {
                total_collection_amount += parseFloat(element.value) || 0;
            });


            if (payment_status == 'Due') {
                total_collection_amount = 0;
            }


            var tax_amount = 0;
            if (order_tax > 0) {
                var tax_amount = (totalAmount * order_tax) / 100
            }

            let grandTotalAmount = totalAmount;
            grandTotalAmount -= discount;
            grandTotalAmount -= campaign_discount;
            grandTotalAmount += tax_amount + shipping_cost;

            $('[name=grand_total]').val(grandTotalAmount.toFixed(4));


            var total_ceil_amount = Math.ceil(grandTotalAmount);

            // Calculate due amount
            let dueAmount = total_ceil_amount;
            if (total_collection_amount > 0) {
                if (dueAmount < total_collection_amount) {
                    total_collection_amount = 0;
                    $('.collection_amount').val('');
                    Swal.fire({
                        position: "top-end",
                        icon: "error",
                        title: `Sorry! Invalid Collection Amount`,
                        showConfirmButton: false,
                        timer: 2999
                    });
                } else {
                    dueAmount = total_ceil_amount - total_collection_amount;
                }
            }

            // Display totals or update them in the DOM
            $('#total_quantity').text(totalQuantity);
            $('#total_box_quantity').text(totalBoxQuantity);
            $('#total_free').text(totalFree);
            $('#total_discount').text(totalDiscount.toFixed(4));
            $('#total_amount').text(totalDiscount.toFixed(4));
            var items = `${total_item} ( ${totalQuantity} )`;
            var order_total_discount = discount;

            // Footer update
            $("#item").text(items);
            $('#total_amount').text(totalAmount.toFixed(4));
            $('#total_sub_amount').text(totalAmount.toFixed(4));
            $('#order_total_tax').text(tax_amount.toFixed(4));
            $('#order_total_discount').text(order_total_discount.toFixed(4));
            $('#shipping_total_cost').text(shipping_cost.toFixed(4));
            $('#grand_total').text(total_ceil_amount.toFixed(4));
            $('#net_total').val(total_ceil_amount.toFixed(4));
            $('#paid_amount').val(total_collection_amount.toFixed(4));
            $('#due_amount').val(dueAmount.toFixed(4));
        }

        // On row update
        // On row update
        $(document).on('keyup', '.quantity,.box_quantity,.free_qty, input[name="sale_price"]', function() {
            const row = $(this).closest('tr');
            const updatedData = getRowData(row);

            // Calculate the new total amount based on quantity, sale price, and discount
            updatedData.total_amount = ((updatedData.box_size * updatedData.box_quantity) + updatedData.quantity) *
                (updatedData.sale_price - updatedData
                    .discountAmount);
            // Update the row with the new data
            updateRow(row, updatedData);
            // Recalculate totals for all rows
            calculateTotals();
        });


        // On row remove
        function pur_table_remove(index) {
            $('tr.total-row').eq(index).remove();
            calculateTotals();
        }

        $("[name=order_tax]").change(function(e) {
            e.preventDefault();
            calculateTotals();
        })



        $('.discount, .shipping_cost').on('keyup', function(e) {
            e.preventDefault();

            calculateTotals();
        })


        function locationreload(event) {
            event.preventDefault();
            window.location.reload(true);
        }
    </script>

    <script>
        $(".bill_create").click(function(e) {
            e.preventDefault();

            var customer_id = $("[name=customer_id] :selected").val();
            var sales_type = $("[name=type] :selected").val();
            var sale_date = $("[name=sale_date]").val();
            var invoice = $("[name=invoice]").val();
            var discount_amount = parseFloat($("[name=order_discount]").val()) || 0;
            var campaign_discount = parseFloat($("[name=campaign_discount]").val()) || 0;
            var shipping_cost = parseFloat($("[name=shipping_cost]").val()) || 0;
            var grand_total = parseFloat($("#grand_total").text());
            var remarks = $("[name=remarks]").val();
            var fileInput = $('#invoice_document')[0];


            if (grand_total == undefined || grand_total == null || grand_total == NaN || grand_total == 0) {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Add Proudct In Cart First.',
                    icon: "error"
                });
                return false;
            }

            if (customer_id == "") {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Select Customer First.',
                    icon: "error"
                });
                return false;
            }

            var total_row = $('#pur_item_table tbody tr').length; // Update the selector to target tbody rows
            var arr = [];
            for (var i = 0; i < total_row; i++) {
                var row = $('#pur_item_table tbody tr:eq(' + i + ')'); // Select each row
                var productId = row.find('.product_id').eq(0).val();
                var productPrice = row.find('input[name="sale_price"]').val();
                var box_quantity = row.find('td:eq(5) .box_quantity').val().trim();
                var quantity = row.find('td:eq(6) .quantity').val().trim();
                var free_qty = row.find('td:eq(7) .free_qty').val().trim();
                var totalPrice = row.find('td:eq(9)').text().trim();

                // Create an object with key-value pairs
                var item = {
                    product_id: productId,
                    sale_price: productPrice,
                    box_quantity: box_quantity,
                    quantity: quantity,
                    total_price: totalPrice,
                    free_qty: free_qty,
                };

                // Push the object into the array
                arr.push(item);
            }


            var json = JSON.stringify(arr);
            var final_row = total_row - 1;

            var banks_datas = [];
            var inlvaid_payment_method = false;
            $('.bank-data-info').each(function(index) {
                var val_arr = [];
                var bankType = $(this).find('.bank_type :selected').val();
                var bankId = $(this).find('.bank_id :selected').val();
                var referanceNo = $(this).find('input[name="referance_no"]').val();
                var collectionAmount = parseFloat($(this).find('input[name="collection_amount[]"]')
                    .val()) || 0;

                if (collectionAmount > 0 && bankId == "") {
                    inlvaid_payment_method = true;
                }

                if (bankId != "" && collectionAmount == 0) {
                    inlvaid_payment_method = true;
                }

                if (collectionAmount > 0 && bankId != "") {

                    let bank_data = {
                        bankType: bankType,
                        bankId: bankId,
                        referanceNo: referanceNo,
                        collectionAmount: collectionAmount
                    };
                    banks_datas.push(bank_data);
                }

            });

            var jsonpaymentmethod = JSON.stringify(banks_datas);

            if (inlvaid_payment_method) {

                Swal.fire({
                    title: "Sorry!",
                    text: 'Invalid Collection. Select Collection Method Or Input Collection Amount.',
                    icon: "error"
                });
                return false;

            }

            var formData = new FormData();
            formData.append('arr', json);
            formData.append('customer_id', customer_id);
            formData.append('sale_date', sale_date);
            formData.append('invoice', invoice);
            formData.append('discount_amount', discount_amount);
            formData.append('campaign_discount', campaign_discount);
            formData.append('shipping_cost', shipping_cost);
            formData.append('grand_total', grand_total);
            formData.append('jsonpaymentmethod', jsonpaymentmethod);
            formData.append('remarks', remarks);
            formData.append('sales_type', sales_type);
            if (fileInput && fileInput.files.length > 0) {
                formData.append('document_file', fileInput.files[0]);
            }



            $(".bill_create").prop("disabled", true);
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                'url': "<?php echo e(route('local-sale.store')); ?>",
                'type': 'post',
                data: formData,
                processData: false, // Important
                contentType: false, // Important
                dataType: 'json',
                success: function(data) {

                    $(".bill_create").prop("disabled", false);

                    if (data.status == "success") {
                        Swal.fire({
                            position: "top-end",
                            icon: "success",
                            title: `Thanks! Local Sale create successfully`,
                            showConfirmButton: false,
                            timer: 2999
                        });

                        setTimeout(() => {
                            location.reload();
                        }, 3000);

                        return false
                    } else {
                        Swal.fire({
                            title: "Sorry !",
                            text: `${data.message}`,
                            icon: 'error'
                        });
                        return false
                    }

                },
                error: function(response) {
                    $.each(response.responseJSON.errors, function(field_name, error) {

                        Swal.fire({
                            title: "Sorry!",
                            text: errror,
                            icon: 'error'
                        });

                    })

                    return false;
                }
            });

        })
    </script>

    <script>
        $(document).on('keyup', '.collection_amount', function(e) {
            e.preventDefault();

            calculateTotals();
        })

        $(document).on('change', '.bank_type', function(e) {
            e.preventDefault();

            var $currentRow = $(this).closest('.d-flex');
            var bank_type = $(this).val();

            if (bank_type != "") {
                $currentRow.find(".referance_no").removeClass("d-none");
            } else {
                $currentRow.find(".referance_no").addClass("d-none");
            }

            // Perform the AJAX request to get accounts based on the selected bank type
            $.ajax({
                url: "<?php echo e(route('getbanktypewisebank')); ?>",
                type: 'GET',
                dataType: 'json',
                data: {
                    bank_type: bank_type,
                },
                success: function(response) {
                    var $bankIdField = $currentRow.find('.bank_id');

                    $bankIdField.empty();
                    $bankIdField.append(`<option value="">Select ${bank_type}</option>`);
                    $.each(response, function(index, item) {
                        $bankIdField.append('<option value="' + item.id + '">' + item
                            .bank_name + ' (' + item.account_number + ')</option>');
                    });
                }
            });

        });

        function addField() {

            const collectionAmounts = document.querySelectorAll('.collection_amount');

            // Check if any collection_amount fields are empty
            for (let i = 0; i < collectionAmounts.length; i++) {
                if (collectionAmounts[i].value === '') {
                    Swal.fire({
                        title: "Sorry !",
                        text: `Please fill in all the Amount fields before adding a new one.`,
                        icon: "error"
                    });
                    return false
                    return; // Stop execution if any field is empty
                }
            }


            const container = document.querySelector('#field_container');

            const field = document.createElement('div');
            field.setAttribute('class', 'd-flex flex-column flex-md-row align-items-md-center');
            field.style.gap = '12px';
            field.innerHTML = `<div class="d-flex align-items-md-center flex-column flex-md-row bank-data-info"
                                    style="flex-grow: 1; gap: 12px;">
                                    <div class="form-group mb-md-4 w-100">
                                        <label style="text-wrap: nowrap;">Payment Method</label>
                                        <select class="form-control bank_type" id="bank_type" name="bank_type" required>
                                            <option value="">Select an option</option>
                                            <option value="Cash">Cash</option>
                                            <option value="Bank">Bank</option>
                                            <option value="Mobile Bank">Mobile Bank</option>
                                            <option value="Others">Others</option>
                                        </select>
                                    </div>
                                    <div class="form-group referance_no d-none mb-md-4 w-100">
                                        <label>Account</label>
                                        <select class="form-control bank_id select2_demo" id="bank_id" name="bank_id" required>
                                            <option value="">Select an option</option>
                                        </select>
                                    </div>
                                    <div class="form-group referance_no d-none mb-md-4 w-100">
                                        <label>Reference No</label>
                                        <input class="form-control main_referance_no" type="text" name="referance_no" >
                                    </div>
                                    <div class="form-group mb-md-4 w-100">
                                        <label>Amount</label>
                                        <input class="form-control collection_amount" type="number" step="any"
                                            name="collection_amount[]" required>
                                    </div>
                                </div>
                                <button class="btn btn-danger mt-1 remove" onclick="removeField(this)">
                                    <i class="ft-trash"></i>
                                </button>
                                <button class="btn btn-success mt-1" onclick="addField()">
                                    <i class="ft-plus"></i>
                                </button>
        `;
            container.appendChild(field);

            // Re-initialize select2 for the newly added select element
            $('.select2_demo').select2();

            disableBtn();
        }


        function disableBtn() {
            const container = document.querySelector('#field_container');
            const fieldLength = Array.from(container.children).length;

            if (fieldLength === 0) {
                addField();
                return;
            };

            const firstChild = container.firstElementChild;

            if (fieldLength === 1) {
                firstChild.querySelector('button.remove').setAttribute('disabled', true)
                return;
            }

            firstChild.querySelector('button.remove').removeAttribute('disabled')
        }

        function removeField(btn) {
            const element = btn.parentNode;
            const fieldLength = Array.from(element.parentNode.children).length;

            if (1 < fieldLength) {
                element.parentNode.removeChild(element);
                if (fieldLength === 2) {
                    disableBtn()
                }
            }

            calculateTotals();
        }

        disableBtn()
    </script>

    <script>
        $('document').ready(function() {
            $(".select2_demo").select2({

            });
        })
    </script>

    <script>
        $("#addCustomer").submit(function(e){
            e.preventDefault();

            let myForm = document.getElementById('addCustomer');
            let formData = new FormData(myForm);

            $("#customer_submit").prop('disabled', true);

            $.ajax({
                'url':"<?php echo e(route('customer.store')); ?>",
                'data': formData,
                'processData': false, // prevent jQuery from automatically transforming the data into a query string.
                'contentType': false,
                'type': 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {
                    $("#customer_submit").prop('disabled', true);
                    if (data.success) {

                        $("#exampleModalCenter").modal('hide');
                        $('#addCustomer')[0].reset(); // Resetting the form

                        Swal.fire({
                            position: "top-end",
                            icon: "success",
                            title: `Thanks! Customer Successfully Added`,
                            showConfirmButton: false,
                            timer: 2999
                        });


                        // Add "Select an option" prompt
                        const selectOption = document.createElement('option');
                        selectOption.value = "";
                        selectOption.textContent = "Select an option";
                        document.getElementById('customer_id').appendChild(selectOption);

                        data.customers.forEach(customer => {
                            const option = document.createElement('option');
                            option.value = customer.id;
                            option.textContent = customer.full_name + ' - ' + customer.mobile;
                            option.customer_due = customer.due_amount;
                            document.getElementById('customer_id').appendChild(option);
                        });

                        $("[name=customer_due]").val(data.customer_due);
                        $("#customer_id").val(data.customer_id);
                        $("#customer_id").trigger("change");

                    }else{
                        Swal.fire({
                            title: "Sorry !",
                            text: `Somting Went Wrong`,
                            type: "error"
                        });
                        return false
                    }
                }
            })


        })
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/local_sale/create.blade.php ENDPATH**/ ?>