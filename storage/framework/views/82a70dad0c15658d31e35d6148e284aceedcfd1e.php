
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-12 col-lg-12 mt-4 mt-lg-0">
                <div class="card">
                    <div class="card-header">
                        <h5 class="box-title">Opening Stock</h5>
                    </div>
                    <div class="card-body">


                        <form id="form-submit" style="margin-top: -20px;">

                            <div class="row border-bottom pb-4">

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="stock_date">Date<span style="color: red;">*</span></label>
                                        </div>
                                        <input type="text" class="form-control datetimepicker_5" id="stock_date"
                                            name="stock_date" value="<?php echo e(date('d-m-Y')); ?>" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">

                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="invoice_number">Invoice Number</label>
                                        </div>
                                        <input type="text" class="form-control" name="invoice_number"
                                            id="invoice_number">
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
                                    &nbsp; Get
                                    All</button>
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
                                                <th>Code</th>
                                                <th>Unit</th>
                                                <th>Box Size</th>
                                                <th style="text-align: right">Net Unit Cost</th>
                                                <th style="text-align: right">Box Qty</th>
                                                <th style="text-align: right">Single Qty</th>
                                                <th style="text-align: right;display:none">Discount</th>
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
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <th></th>
                                                <th class="text-right" id="total_box_quantity">0</th>
                                                <th class="text-right" id="total_quantity">0</th>
                                                <th class="text-right d-none" style="display:none" id="total_discount">0.00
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

                            <div class="col-12">
                                <div class="form-group">
                                    <label>Notes</label>
                                    <textarea name="remarks" class="form-control"></textarea>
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
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
    <script>
        $(function() {

            function mulitcartupdate(datas) {
                datas.forEach(function(data) {
                    var product_id = data.id;
                    var product_name = data.product_name;
                    var product_code = data.product_code;
                    var unit_name = data.unit.unit_name;
                    var sale_price = data.purchase_price || 0;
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


                                let totalDiscount = 0;
                                let totalAmount = sale_price * ((totalBoxQuantity * box_size) +
                                    totalQuantity);
                                $(this).find('.quantity').val(totalQuantity);
                                $(this).find('td').eq(5).val(totalBoxQuantity.toFixed(2));
                                $(this).find('td').eq(7).text(totalAmount.toFixed(2));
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

                                <div>${product_name}  [Avbl. Qty = ${available_qty}]</div>
                            </td>
                            <td class="d-grid g-2 align-items-center">${product_code}
                            </td>
                            <td>${unit_name}</td>
                            <td class="box_size">${data.box_size}</td>
                            <td><input class='form-control text-right' value='${sale_price}' name="sale_price" /></td>
                            <td><input class='form-control text-right box_quantity' value='${boxquantity}' name="box_quantity" /></td>
                            <td><input class='form-control text-right quantity' value='${quantity}' name="quantity" /></td>
                            <td class="text-right d-none"></td>
                            <td class="text-right d-none">0</td>
                            <td class="text-right">${total_amount.toFixed(2)}</td>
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
                    url: "<?php echo e(url('/getcompanywiseproductwithoutstock')); ?>",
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


            $("#company_id").change(function(e) {
                e.preventDefault();

                var company_id = $(this).val();

                $.ajax({
                    url: "<?php echo e(url('purchaseproductsearchs')); ?>",
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        company_id: company_id,
                    },
                    success: function(response) {
                        $('#product_id').empty();
                        $('#product_id').append('<option value="">Select an option</option>');
                        if (response.data && response.data.length > 0) {
                            response.data.forEach(function(product) {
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

            $row.find('td').eq(9).text(total_sale_price.toFixed(2));
        }

        function calculateTotals() {
            let totalQuantity = 0;
            let totalBoxQuantity = 0;
            let totalDiscount = 0;
            let totalAmount = 0;
            let total_item = 0;
            $('tr.total-row').each(function() {
                total_item += 1;
                const rowData = getRowData(this);
                totalQuantity += rowData.quantity || 0;
                totalBoxQuantity += rowData.box_quantity || 0;
                totalDiscount += rowData.discountAmount || 0;
                totalAmount += rowData.total_amount || 0;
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
        $(document).on('keyup', '.quantity,.box_quantity, input[name="sale_price"]', function() {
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
        $(".bill_create").click(function(e) {
            e.preventDefault();

            var stock_date = $("[name=stock_date]").val();
            var remarks = $("[name=remarks]").val();
            var invoice_number = $("[name=invoice_number]").val();
            var total_amount = parseFloat($("#total_amount").text()) || 0;

            if (total_amount === 0) {
                Swal.fire({
                    icon: "warning",
                    title: "No Products!",
                    text: "Please add at least one product before creating the bill.",
                    timer: 2500
                });
                return false; // Stop execution here
            }


            var total_row = $('#pur_item_table tbody tr').length; // Update the selector to target tbody rows


            var arr = [];
            for (var i = 0; i < total_row; i++) {
                var row = $('#pur_item_table tbody tr:eq(' + i + ')'); // Select each row
                var productId = row.find('.product_id').eq(0).val();
                var productPrice = row.find('input[name="sale_price"]').val();
                var box_quantity = parseFloat(row.find('td:eq(5) .box_quantity').val().trim()) || 0;
                var quantity = parseFloat(row.find('td:eq(6) .quantity').val().trim()) || 0;
                var totalPrice = row.find('td:eq(7)').text().trim();

                // Create an object with key-value pairs
                var item = {
                    product_id: productId,
                    sale_price: productPrice,
                    box_quantity: box_quantity,
                    quantity: quantity,
                    total_price: totalPrice
                };

                // Push the object into the array
                arr.push(item);
            }


            var json = JSON.stringify(arr);
            var final_row = total_row - 1;


            var formData = new FormData();
            formData.append('arr', json);
            formData.append('stock_date', stock_date);
            formData.append('remarks', remarks);
            formData.append('invoice_number', invoice_number);
            $(".bill_create").prop("disabled", true);

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                'url': "<?php echo e(route('opstock.store')); ?>",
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
                            title: `Thanks! Opening Stock Added successfully`,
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

                        Swal.fire({
                            title: "Sorry!",
                            text: errror,
                            type: "eror"
                        });

                    })

                    return false;
                }
            });

        })
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/opening_stock/create.blade.php ENDPATH**/ ?>