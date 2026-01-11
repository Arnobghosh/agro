<!DOCTYPE HTML>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <title>Print Sale Product</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Saira+Stencil+One&display=swap" rel="stylesheet">
    <style>
        #company_title {
            font-family: "Saira Stencil One", sans-serif;
            font-weight: 400;
            font-style: normal;
        }
        .font_sml { font-size:11px; }
        .table_tr_td {
            border-top: 1px solid #dddddd;
            line-height: 1.42857;
            padding: 7px;
            vertical-align: top;
        }
        table.nila {
            border-collapse: collapse;
        }
        table.nila, td.nila, th.nila {
            border: 1px solid black;
        }
        table.roni {
            border-collapse: none;
        }
        table.roni, td.roni, th.roni {
            border: none;
        }
        .siam ul li {
            float: left;
        }
        .fixed {
            position: fixed;
            bottom: 0;
            right: 0;
            width: 100%;
        }
        .table > thead > tr > th,
        .table > tbody > tr > th,
        .table > tfoot > tr > th,
        .table > thead > tr > td,
        .table > tbody > tr > td,
        .table > tfoot > tr > td {
            padding: 8px;
            line-height: 1.42857143;
            vertical-align: top;
            border-top: 1px solid #000;
        }
        .table > thead > tr > th {
            vertical-align: bottom;
            border-bottom: 2px solid #000;
        }
        .main-info {
            display: flex;
        }
        .invoice_data {
            float: left;
            width: 55%;
        }
        .invoice_total {
            width: 45%;
            float: right;
            text-align: right;
        }
        @media  print {
            body {
                -webkit-print-color-adjust: exact;
                margin: 0;
                padding: 0;
            }
            body::after {
                content: "";
                background-image: url('path/to/your/logo.png'); /* Adjust the path to your logo */
                background-repeat: no-repeat;
                background-size: contain;
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                z-index: 9999;
                pointer-events: none;
                opacity: 0.2;
                width: 200px;
                height: 200px;
            }
            .fixed {
                display: none;
            }
            .last-page-footer {
                position: fixed;
                bottom: 0;
                width: 100%;
                text-align: center;
            }

        }

        .text-danger {
            color: red;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12" style="!border:1px dashed #333;">
                <div class="block-web">
                    <div class="header">
                        <table width="100%">
                            <tr>
                                <td>
                                    <center>
                                        <div>
                                            <span id="company_title" style="font-size:18px;"><?php echo $setting->company_name; ?></span><br>
                                            <span style="font-size:14px;">
                                                <?php echo $setting->address; ?>
                                            </span>
                                            <br/>
                                            <span style="font-size:14px;">
                                                <?php echo $setting->mobile; ?>
                                            </span>

                                        </div>
                                    </center>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <center><h3>SALE PRODUCT REPORT</h3></center>

                    <br/>
                    <div class="porlets-content">
                        <div class="table-responsive">
                            <table style="font-size:14px;!font-family:tahoma;" border="1" width="100%" class="table table-hover font_sml nila">
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Date</th>
                                        <th>Customer Name</th>
                                        <th>Mobile</th>
                                        <th>Address</th>
                                        <th>Product</th>
                                        <th>Sale Price</th>
                                        <th>Discount</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th>Profit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $totalAmount = 0;
                                    $totalDiscount = 0;
                                    $totalQuantity = 0;
                                    $totalProfit = 0;
                                    ?>

                                    <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                        // Calculating product price
                                        $productPrice = ($item->sale_price - $item->unit_discount) * $item->quantity;

                                        // Calculating total discount for the item
                                        $totalDiscountItem = $item->unit_discount * $item->quantity;

                                        // Calculating total cost for the item
                                        $totalCost = $item->purchase_price * $item->quantity;

                                        // Calculating profit for the item
                                        $profit = $productPrice - $totalCost;

                                        // Accumulating totals
                                        $totalAmount += $productPrice;
                                        $totalDiscount += $totalDiscountItem;
                                        $totalQuantity += $item['quantity'];
                                        $totalProfit += $profit;
                                        ?>

                                        <tr>
                                            <td><?php echo e($loop->iteration); ?></td>
                                            <td><?php echo e(\Carbon\Carbon::parse($item['on_sale_date'])->format('d-m-Y h:i A')); ?></td>
                                            <td><?php echo e($item['customers']['full_name']); ?></td>
                                            <td><?php echo e($item['customers']['mobile']); ?></td>
                                            <td><?php echo e($item['customers']['address']); ?></td>
                                            <td><?php echo e($item['product']['product_name']); ?></td>
                                            <td><?php echo e(number_format($item['sale_price'], 2)); ?></td>
                                            <td><?php echo e(number_format($item['unit_discount'], 2)); ?></td>
                                            <td><?php echo e(number_format($item['quantity'])); ?></td>
                                            <td><?php echo e(number_format($productPrice, 2)); ?></td>
                                            <td><?php echo e(number_format($profit, 2)); ?></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td colspan="7"><strong>Total:</strong></td>
                                        <td><strong><?php echo e(number_format($totalDiscount, 2)); ?></strong></td>
                                        <td><strong><?php echo e($totalQuantity); ?></strong></td>
                                        <td><strong><?php echo e(number_format($totalAmount, 2)); ?></strong></td>
                                        <td><strong><?php echo e(number_format($totalProfit, 2)); ?></strong></td>
                                    </tr>
                                </tbody>
                            </table>

                        </div><!--/table-responsive-->
                    </div><!--/porlets-content-->
                </div><!--/block-web-->
            </div><!--/col-md-12-->
        </div><!--/row-->
    </div><!--/container-fluid-->
    <!-- invoice print -->
    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function() {
            window.print();
        });
    </script>
</body>
</html>
<?php /**PATH E:\laragon\www\msparents\resources\views/print/printproductsalereport.blade.php ENDPATH**/ ?>