
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->

    <div>
        <style>
            .dataTables_wrapper .dt-buttons {
                float: right;
                /* Move buttons to the right */
                margin-bottom: 10px;
                /* Optional: Add space below buttons */
            }

            th,
            td {
                text-align: center;
            }
        </style>
        <div class="card">
            <div class="card-header">

                <form method="POST" id="form-filter" class="col-md-12 px-0 row" style="align-items: center">
                    <?php echo csrf_field(); ?>
                    <div class="form-group col-12 col-md-5 col-lg-5">
                        <label for="category_id" class=" col-form-label">Company</label>
                        <select id="company_id" name="company_id" class="form-control select2_demo">
                            <option value="">Select Company</option>
                            <?php $__currentLoopData = $all_company; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($company->id); ?>"><?php echo e($company->company_name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="form-group col-12 col-md-5 col-lg-5">
                        <label for="category_id" class=" col-form-label">Category</label>
                        <select id="category_id" name="category_id" class="form-control select2_demo">
                            <option value="">Select category</option>
                            <?php $__currentLoopData = $all_category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($category->id); ?>"><?php echo e($category->category_name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <div style="margin-top:28px;">
                            <div style="margin-top:28px;">
                                <button id="btn-filter" class="btn btn-primary btn-floating" type="button"><i
                                        class="fa fa-search" aria-hidden="true"></i></button>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
            <div class="card-body">
                <br>
                <?php echo $__env->make('components/alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="stock-table">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Product Name</th>
                                <th>Product Code</th>
                                <th>Stock Unit</th>
                                <th>Box Size</th>
                                <th>Cost Price</th>
                                <th>In</th>
                                <th>Out</th>
                                <th>Stock Qty</th>
                                <th>Stock Value</th>
                                <th>Sale Value</th>
                            </tr>
                        </thead>

                        <tbody>

                        </tbody>

                        <tfoot>
                            <tr>
                                <td colspan="8" class="text-center">Total</td>
                                <td class="total_stock text-center"></td>
                                <td class="total_purchase_value text-center"></td>
                                <td class="total_sale_value text-center"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>


    </div>
    <!-- END: Page content-->
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
    <script>
        var table = $('#stock-table').DataTable({
            processing: true,
            responsive: true,
            serverSide: true,
            destroy: true,
            ajax: {
                url: "<?php echo e(route('current.stock')); ?>",
                type: 'GET',
                cache: false,
                data: function(d) {
                    d.category_id = $('#category_id :selected').val();
                    d.brand_id = $('#brand_id :selected').val();
                    d.company_id = $('#company_id :selected').val();
                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'product.product_name',
                    name: 'product.product_name'
                },
                {
                    data: 'product.product_code',
                    name: 'product.product_code'
                },
                {
                    data: 'product.unit.unit_name',
                    name: 'product.unit.unit_name'
                },
                {
                    data: 'product.box_size',
                    name: 'product.box_size'
                },
                {
                    data: 'purchase_price',
                    name: 'purchase_price',
                    render: function(data, type, row) {
                        return parseFloat(data).toFixed(2);
                    }
                },
                {
                    data: 'stock_in',
                    name: 'stock_in',
                },
                {
                    data: 'stock_out',
                    name: 'stock_out',
                },
                {
                    data: 'available_stock',
                    name: 'available_stock',
                    render: function(data, type, row) {
                        if (row.available_stock > 0 && row.product.box_size > 0) {
                            var boxSize = parseFloat(row.product.box_size);
                            var totalQty = parseFloat(row.available_stock);

                            var boxes = Math.floor(totalQty / boxSize);
                            var pieces = totalQty % boxSize;

                            return boxes + ' Box & ' + pieces.toFixed(2) + ' Piece';
                        } else {
                            return '0';
                        }
                    }
                },
                {
                    // Calculate and display total_purchase_value
                    data: null,
                    name: 'total_purchase_value',
                    render: function(data, type, row) {
                        let purchasePrice = parseFloat(row.purchase_price) || 0;
                        let availableStock = parseFloat(row.available_stock) || 0;
                        let totalPurchaseValue = purchasePrice * availableStock;
                        return totalPurchaseValue.toFixed(2);
                    }
                },
                {
                    // Calculate and display total_sale_value
                    data: null,
                    name: 'total_sale_value',
                    render: function(data, type, row) {
                        let salePrice = parseFloat(row.product.sale_price) || 0;
                        let availableStock = parseFloat(row.available_stock) || 0;
                        let totalSaleValue = salePrice * availableStock;
                        return totalSaleValue.toFixed(2);
                    }
                }
            ],
            dom: 'Blfrtip',
            lengthMenu: [
                [25, 100, 500, 1000, 2000, -1], // Values
                [25, 100, 500, 1000, 2000, 'All'] // Display labels
            ],
            pageLength: 25, // Default page length
            footerCallback: function(row, data, start, end, display) {
                var api = this.api();

                // Function to remove formatting and convert to float
                var intVal = function(i) {
                    return typeof i === 'string' ?
                        i.replace(/[\$,]/g, '') * 1 :
                        typeof i === 'number' ?
                        i : 0;
                };

                // var totalQty = api
                //     .column(5, {
                //         page: 'current'
                //     }) // column 5 = available_stock
                //     .data()
                //     .reduce(function(a, b) {
                //         return intVal(a) + intVal(b);
                //     }, 0);

                let totalBoxes = 0;
                let totalPieces = 0;

                // Loop through all data in column 5 (available_stock)
                data.forEach(function(row) {
                    var stock = parseFloat(row.available_stock);
                    var boxSize = parseFloat(row.product.box_size);

                    if (!isNaN(stock) && !isNaN(boxSize) && boxSize > 0) {
                        totalBoxes += Math.floor(stock / boxSize);
                        totalPieces += stock % boxSize;
                    }
                });
                totalPieces = parseFloat(totalPieces.toFixed(2));

                // Show total as Box & Piece in column 5 footer
                $(api.column(8).footer()).html(`${totalBoxes} Box & ${totalPieces.toFixed(2)} Piece`);


                // Total for `available_stock`
                var totalStock = api
                    .column(8, {
                        page: 'current'
                    })
                    .data()
                    .reduce(function(a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);


                // Update the footer with the totals
                // $(api.column(8).footer()).html(totalStock);

                // Calculate total for `total_purchase_value`
                var totalPurchaseValue = api
                    .column(9, {
                        page: 'current'
                    })
                    .data()
                    .reduce(function(a, b) {
                        return intVal(a) + (intVal(b.available_stock) * b.purchase_price);
                    }, 0);

                // Calculate total for `total_sale_value`
                var totalSaleValue = api
                    .column(10, {
                        page: 'current'
                    })
                    .data()
                    .reduce(function(a, b) {
                        let sale_main_price = b.product.sale_price * b.available_stock;
                        return intVal(a) + intVal(sale_main_price);
                    }, 0);

                // Update the footer with the totals
                // $(api.column(5).footer()).html(totalQty.toFixed(2));
                $(api.column(9).footer()).html(totalPurchaseValue.toFixed(2));
                $(api.column(10).footer()).html(totalSaleValue.toFixed(2));
            }

        });

        $("#btn-filter").click(function() {
            table.ajax.reload(); // Reload the data with filters applied
        })
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/report/currentstock.blade.php ENDPATH**/ ?>