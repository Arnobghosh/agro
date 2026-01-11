
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">

            <div class="col-12 col-lg-12 mt-4 mt-lg-0">
                <div class="card">
                    <div class="card-header">
                        <h5 class="box-title">Damage Return</h5>
                        <a href="<?php echo e(route('damage-return.index')); ?>" class="btn btn-primary btn-sm mb-10">Back</a>
                    </div>
                    <div class="card-body">
                        <form id="form-submit">
                            <div class="row">
                                <div class="col-12 col-md-3 col-lg-3">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="showroom">Invoice No <span style="color: red;">*</span></label>
                                        </div>
                                        <input type="text" class="form-control" name="invoice"
                                            value="DAMAGE-<?php echo e(time()); ?>" />
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="return_date">Return Date<span style="color: red;">*</span></label>
                                        </div>
                                        <input type="text" class="form-control datetimepicker_5" id="return_date"
                                            name="return_date" value="<?php echo e(date('d-m-Y')); ?>" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-4">
                                        <label>Select Supplier <span style="color: red;">*</span></label>
                                        <select class="form-control select2_demo" id="supplier_id" name="supplier_id" required>
                                            <option value="">Select an option</option>
                                            <?php foreach ($all_supplier as $key => $supplier): ?>
                                            <option value="<?php echo e($supplier->id); ?>" supplier_due="<?php echo e($supplier->due_amount); ?>">
                                                <?php echo e($supplier->supplier_name); ?> - <?php echo e($supplier->contact_number); ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                </div>


                                <div class="col-12 col-md-2 col-lg-2">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="invoice_document">Return Status <span style="color: red;">*</span></label>
                                        </div>
                                        <select name="return_status" class="form-control select2_demo" id="return_status" required>
                                            <option value="">Select Return Status</option>
                                            <option value="pending" selected>Pending</option>
                                            <option value="approved">Approved</option>
                                        </select>
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-12 col-md-5 col-lg-5 mt-3">
                                    <div class="form-group mb-4">
                                        <label>Select Company <span class="text-danger">*</span></label>
                                        <select class="form-control select2_demo" id="company_id" name="company_id"
                                            required>
                                            <option value="">Select an option</option>
                                            <?php foreach ($all_company as $key => $company): ?>
                                            <option value="<?php echo e($company->company_id); ?>"
                                                <?php echo e($company->id == old('company_id') ? 'selected' : ''); ?>>
                                                <?php echo e($company->company->company_name); ?>

                                            </option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-1 col-lg-1 mt-5">
                                    <button class="form-control btn btn-success" id="searchbutton"><i
                                            class="fa fa-search"></i>
                                        &nbsp; Get
                                        All</button>
                                    <img src="<?php echo e(URL::to('images/6.gif')); ?>" alt="" style="display: none;"
                                        id="loading">
                                </div>

                                <div class="col-12 col-md-6 col-lg-6 mt-3">
                                    <div class="form-group mb-4">
                                        <label>Select Product</label>
                                        <select class="form-control select2_demo" id="product_id" name="product_id"
                                            required>
                                            <option value="">Select Company First</option>

                                        </select>
                                    </div>
                                </div>
                            </div>


                            <div class="col-12 mt-2 p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="pur_item_table">
                                        <thead>
                                            <tr class="bg-primary text-white">
                                                
                                                <th style="min-width: 200px">Product</th>
                                                <th>Box Size</th>
                                                <th>Stock</th>
                                                <th>Price</th>
                                                <th class="d-none">Discount</th>
                                                <th>Box Qty</th>
                                                <th>Single Qty</th>
                                                <th class="d-none">Free Qty</th>
                                                <th>Total Qty</th>
                                                <th>Subtotal</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                        <tfoot>
                                            <tr class="bg-primary text-white">
                                                <th>Total</th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th class="d-none" style="text-align: right" id="total_discount">0.00</th>
                                                <th style="text-align: right" id="total_box_quantity">0</th>
                                                <th style="text-align: right" id="total_quantity">0</th>
                                                

                                                <th style="text-align: right" id="grand_total_qty">0.00</th>
                                                <th style="text-align: right" id="total_amount">0.00</th>
                                                <th style="text-align: right">&times;</th>
                                            </tr>
                                        </tfoot>

                                    </table>
                                </div>
                            </div>

                    </div>
                    </form>

                    <div class="row m-4" style="margin-top: 0 !important;">

                        <div class="col-12 col-md-4 col-lg-4 not_for_pending d-none">
                            <div class="form-group mb-4">
                                <div class="w-100 d-flex justify-content-between pr-2">
                                    <label for="invoice_document">Return Type <span class="text-danger">*</span></label>
                                </div>
                                <select name="return_type" class="form-control select2_demo" id="return_type">
                                    <option value="">Select Return Type</option>
                                    <option value="cash">Cash Return</option>
                                    <option value="due">Due Adjust</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12 col-md-4 col-lg-4 not_for_pending d-none">
                            <div class="form-group">
                                <label>Adjustment Amount <span class="text-danger">*</span></label>
                                <input type="number" step="any" name="adjustment_amount" class="form-control">
                            </div>
                        </div>


                        <div class="col-12 col-md-4 col-lg-4">
                            <div class="form-group">
                                <label>Notes</label>
                                <input type="text" name="remarks" class="form-control">
                            </div>
                        </div>

                        <div class="col-12 payment_section d-none" id="field_container">
                            <div class="d-flex flex-column flex-md-row align-items-md-center" style=" gap: 12px;">
                                <div class="d-flex align-items-md-center flex-column flex-md-row bank-data-info"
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
                                        <select class="form-control select2_demo bank_id" id="bank_id" name="bank_id"
                                            required>
                                            <option value="">Select an option</option>

                                        </select>
                                    </div>
                                    <div class="form-group referance_no d-none mb-md-4 w-100">
                                        <label>Reference No</label>
                                        <input class="form-control main_referance_no" type="text" name="referance_no">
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

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <script>
        $(document).on('change', '#return_type', function(e) {
            var return_type = $(this).val();
            if (return_type == 'cash') {
                $('.payment_section').removeClass('d-none');
                $('.payment_section').show();
            } else {
                $('.payment_section').hide();
            }
        })
    </script>
    <script>
        $(document).ready(function() {

            // Check the number of options in the select
            function checkSelectOptions() {
                var optionCount = $('#salesman_id option').length;

                // Get the select2 container
                var select2Container = $('#salesman_id').next('.select2-container');
                select2Container.addClass('sale-staff-section');

            }

            // Initialize Select2
            $('#salesman_id').select2();

            // Once select2 is initialized, add the class
            checkSelectOptions();

        });
    </script>
    <script>
        $(function() {
            function mulitcartupdate(datas) {
                datas.forEach(function(data) {

                    var product_id      = data.id;
                    var product_name    = data.product_name;
                    var box_size        = data.box_size;
                    var unit_name       = data.unit.unit_name;
                    var sale_price      = data.purchase_price || 0;
                    var available_qty   = data.stock ? parseFloat(data.damage_stock.available_quantity) : 0;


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
                                $(this).find('td').eq(5).val(totalBoxQuantity.toFixed(2));
                                $(this).find('td').eq(9).text(totalAmount.toFixed(2));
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

                                <div>${product_name}</div>
                            </td>
                            <td class="d-grid g-2 align-items-center box_size">${box_size}
                            </td>
                            <td class="stock">${available_qty}</td>
                            <td><input class='form-control text-right' value='${sale_price}' name="sale_price" /></td>
                            <td style="display:none;"><input class='form-control text-right' value='' name="discount" /></td>
                            <td><input class='form-control text-right box_quantity' value='${boxquantity}' name="box_quantity" /></td>
                            <td><input class='form-control text-right quantity' value='${quantity}' name="quantity" /></td>
                            <td class="d-none"><input class='form-control text-right free_qty d-none' value='0' name="free_qty" /></td>
                            <td>0</td>
                            <td class="text-right d-none">0</td>
                            <td class="text-right">${total_amount.toFixed(2)}</td>
                            <td>
                                <a style="line-height:15px!important;background:#f00;"
                                onclick="pur_table_remove($(this).closest('tr').index());"
                                class="btn btn-danger btn-sm text-white">X</a>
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
            $("#company_id").change(function() {
                var company_id = $(this).val();
                $.ajax({
                    url: "<?php echo e(url('getproductcompanywisefordareturn')); ?>",
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        company_id: company_id,
                    },
                    success: function(response) {
                        console.log(response);
                        $('#product_id').empty();
                        $('#product_id').append('<option value="">Select an option</option>');
                        if (response.products && response.products.length > 0) {
                            response.products.forEach(function(product) {
                                $('#product_id').append(
                                    `<option value="${product.product_id}">${product.product.product_name}</option>`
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
            $("#searchbutton").click(function(e) {
                e.preventDefault(); // Prevent default form submission

                var company = $('#company_id').val(); // Get the company ID value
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
                    url: "<?php echo e(url('/getcompanywiseproductdmreturn')); ?>",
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
            var sale_price = updatedData.sale_price;
            var total_sale_price = ((box_size * box_quantity) + quantity) * sale_price;

            // $row.find('.quantity').val(quantity);
            // $row.find('input[name="sale_price"]').val(sale_price);
            // $row.find('td').eq(5).val(updatedData.discountAmount * quantity.toFixed(2));
            $row.find('td').eq(9).text(total_sale_price.toFixed(2));

        }

        function calculateTotals() {
            let totalQuantity = 0;
            let totalBoxQuantity = 0;
            let totalDiscount = 0;
            let totalAmount = 0;
            let total_item = 0;
            let totalFree = 0;
            let totalsaleQty = 0;
            $('tr.total-row').each(function() {
                total_item += 1;
                const rowData = getRowData(this);
                totalQuantity += rowData.quantity || 0;
                totalBoxQuantity += rowData.box_quantity || 0;
                totalDiscount += rowData.discountAmount || 0;
                totalAmount += rowData.total_amount || 0;
                totalFree += rowData.free_qty || 0;
                sale_price = rowData.sale_price || 0;
                totalsaleQty += (rowData.box_quantity * rowData.box_size) + rowData.quantity +
                    rowData.free_qty || 0;
                $(this).find('td').eq(8).text(
                    ((rowData.box_quantity * rowData.box_size) + rowData.quantity + rowData.free_qty)
                    .toFixed(2));
                $(this).find('td').eq(10).text(
                    ((rowData.box_quantity * rowData.box_size + rowData.quantity) * sale_price)
                    .toFixed(2));
            });

            // Parse and handle discount-related values
            let discount = parseFloat($("[name=order_discount]").val()) || 0;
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
            grandTotalAmount += tax_amount + shipping_cost;


            $('[name=grand_total]').val(grandTotalAmount.toFixed(2));
            // Calculate due amount
            let dueAmount = grandTotalAmount;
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
                    dueAmount = grandTotalAmount - total_collection_amount;
                }
            }

            // Display totals or update them in the DOM
            $('#total_quantity').text(totalQuantity);
            $('#total_box_quantity').text(totalBoxQuantity);
            $('#total_free_quantity').text(totalFree);
            $('#grand_total_qty').text(totalsaleQty);
            $('#total_discount').text(totalDiscount.toFixed(2));
            $('#total_amount').text(totalDiscount.toFixed(2));
            var items = `${total_item} ( ${totalQuantity} )`;
            var order_total_discount = discount;

            // Footer update
            $("#item").text(items);
            $('#total_amount').text(totalAmount.toFixed(2));
            $('#total_sub_amount').text(totalAmount.toFixed(2));
            $('#order_total_tax').text(tax_amount.toFixed(2));
            $('#order_total_discount').text(order_total_discount.toFixed(2));
            $('#shipping_total_cost').text(shipping_cost.toFixed(2));
            $('#grand_total').text(grandTotalAmount.toFixed(2));
            $('#net_total').val(grandTotalAmount.toFixed(2));
            $('#paid_amount').val(total_collection_amount.toFixed(2));
            $('#due_amount').val(dueAmount.toFixed(2));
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


        function locationreload(event) {
            event.preventDefault();
            window.location.reload(true);
        }
    </script>

    <script>
        // On row update
        $(document).on('keyup', '.quantity, input[name="sale_price"], input[name="discount_amount"]', function() {
            const row = $(this).closest('tr');
            const updatedData = getRowData(row);

            // Calculate the new total amount based on quantity, sale price, and discount
            updatedData.total_amount = updatedData.quantity * updatedData.sale_price - updatedData.discountAmount;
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
    </script>

    <script>
        $(".bill_create").click(function(e) {
            e.preventDefault();

            var supplier_id = $("#supplier_id").val();
            var company_id = $("#company_id").val();
            var return_type = $("#return_type").val();
            var grand_total = parseFloat($("#total_amount").text());
            var remarks = $("[name=remarks]").val();
            var return_date = $("[name=return_date]").val();
            var invoice = $("[name=invoice]").val();
            var adjustment_amount = $("[name=adjustment_amount]").val();
            var return_status = $("#return_status").val();


            if(return_status == "approved"){
                if(adjustment_amount == "" || adjustment_amount == null || adjustment_amount == undefined){
                    Swal.fire({
                        title: "Sorry!",
                        text: 'Input Adjustment Amount First.',
                        icon: "error"
                    });
                    return false;
                }


                if(return_type == "" || return_type == null || return_type == undefined){
                    Swal.fire({
                        title: "Sorry!",
                        text: 'Select Return Type First.',
                        icon: "error"
                    });
                    return false;
                }

            }


            if(return_status == "" || return_status == null || return_status == undefined){
                Swal.fire({
                    title: "Sorry!",
                    text: 'Select Return Status First.',
                    icon: "error"
                });
                return false;
            }


            // console.log(company_id);
            if (grand_total == undefined || grand_total == null || grand_total == NaN) {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Add Product In Cart First.',
                    icon: "error"
                });
                return false;
            }

            if (invoice == "" || invoice == null || invoice == undefined) {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Input Invoice First.',
                    icon: "error"
                });
                return false;
            }
            if (return_date == "" || return_date == null || return_date == undefined) {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Select Date First.',
                    icon: "error"
                });
                return false;
            }

            if (supplier_id == "" || supplier_id == null || supplier_id == undefined) {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Select Supplier First.',
                    icon: "error"
                });
                return false;
            }

            var total_row = $('#pur_item_table tbody tr').length;
            var arr = [];

            $('#pur_item_table tbody tr').each(function() {
                var row = $(this);

                var productId = row.find('.product_id').val();
                var productPrice = row.find('input[name="sale_price"]').val();
                var box_quantity = row.find('input[name="box_quantity"]').val().trim();
                var single_quantity = row.find('input[name="quantity"]').val().trim();
                var totalPrice = row.find('td:eq(10)').text().trim();

                    if(box_quantity > 0 || single_quantity > 0){
                    var item = {
                        product_id: productId,
                        sale_price: productPrice,
                        box_quantity: box_quantity,
                        single_quantity: single_quantity,
                        total_price: totalPrice,
                    };

                    arr.push(item);
                }
            });

            if (arr.length == 0) {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Add at least one product with quantity greater than zero.',
                    icon: "error"
                });
                return false;
            }

            var json = JSON.stringify(arr);
            var final_row = total_row - 1;

            var banks_datas = [];
            $('.bank-data-info').each(function(index) {

                var bankData = {
                    bankType: $(this).find('.bank_type :selected').val(),
                    bankId: $(this).find('.bank_id :selected').val(),
                    referanceNo: $(this).find('input[name="referance_no"]').val(),
                    collectionAmount: parseFloat($(this).find('input[name="collection_amount[]"]')
                        .val()) || 0
                };

                banks_datas.push(bankData);

            });

            var jsonpaymentmethod = JSON.stringify(banks_datas);


            $(".bill_create").prop("disabled", true);
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                'url': "<?php echo e(route('damage-return.store')); ?>",
                'type': 'post',
                'dataType': 'json',
                data: {
                    invoice: invoice,
                    grand_total: grand_total,
                    invoice_data: json,
                    remarks: remarks,
                    return_type: return_type,
                    supplier_id: supplier_id,
                    company_id: company_id,
                    return_date: return_date,
                    jsonpaymentmethod: jsonpaymentmethod,
                    adjustment_amount: adjustment_amount,
                    return_status: return_status,
                },
                success: function(data) {
                    $(".bill_create").prop("disabled", false);

                    if (data.status == "success") {
                        Swal.fire({
                            position: "top-end",
                            icon: "success",
                            title: `Thanks! Damage Return create successfully`,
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
                            type: "error"
                        });
                        return false
                    }

                },
                error: function(response) {
                    $.each(response.responseJSON.errors, function(field_name, error) {

                        $(document).find('[name=' + field_name + ']').after(
                            '<span class="text-strong textdanger">' + error + '</span>')
                    })
                }
            });

        })
    </script>

    <script>
        $('document').ready(function() {
            $(".select2_demo").select2({

            });
        })


        $("#addCustomer").submit(function(e) {
            e.preventDefault();

            let myForm = document.getElementById('addCustomer');
            let formData = new FormData(myForm);

            $("#customer_submit").prop('disabled', true);

            $.ajax({
                'url': "<?php echo e(route('customer.store')); ?>",
                'data': formData,
                'processData': false, // prevent jQuery from automatically transforming the data into a query string.
                'contentType': false,
                'type': 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {
                    $("#customer_submit").prop('disabled', false);
                    if (data.success) {

                        $("#addCustomers").modal('hide');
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
                        document.getElementById('customer').appendChild(selectOption);
                        data.customers.forEach(customer => {
                            const option = document.createElement('option');
                            option.value = customer.id;
                            option.textContent = customer.full_name + ' - ' + customer.mobile;
                            document.getElementById('customer').appendChild(option);
                        });

                        $("[name=available_point]").val(data.total_point);
                        $("#customer").val(data.customer_id);
                        $("#customer").trigger("change");

                    } else {
                        Swal.fire({
                            title: "Sorry !",
                            text: `Somting Went Wrong`,
                            icon: "error"
                        });
                        return false
                    }
                },
                error: function(response) {
                    $("#customer_submit").prop('disabled', false);
                    $.each(response.responseJSON.errors, function(field_name, error) {

                        Swal.fire({
                            title: "Sorry !",
                            text: `${error}`,
                            icon: "error"
                        });

                    })
                }
            })

        })
    </script>


    <script>

        $("#return_status").change(function(e) {
            e.preventDefault();

            var return_status = $(this).val();
            if (return_status == 'pending') {
                $('.not_for_pending').addClass('d-none');
            } else if (return_status == 'approved') {
                $('.not_for_pending').removeClass('d-none');
            }else{
                $('.not_for_pending').addClass('d-none');
            }
        });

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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/damage-return/create.blade.php ENDPATH**/ ?>