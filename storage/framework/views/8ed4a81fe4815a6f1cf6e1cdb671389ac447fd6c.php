<!DOCTYPE HTML>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <title>Sale Invoice</title>
    <style type="text/css">
        table.nila {
            border-collapse: collapse;
        }

        table.nila,
        td.nila,
        th.nila {
            border: 1px solid black;
            padding: 7px;
        }

        @media  print {

            table.nila,
            td.nila th.nila {
                font-size: 14px;
            }

            .text-right {
                text-align: right;
            }
        }

        .settings-wrapping {
            width: 100%;
            display: flex;
        }

        .col-2 {
            width: 10%;
            text-align: right;
            margin-top: -22px;
            padding-top: 0;
        }

        .col-10 {
            width: 90%;
        }

        .col-12 {
            width: 100%;
        }
    </style>
</head>

<body style="font-family:arial;">
    <div class="settings-wrapping">
        <div class="col-12">
            <div class="compnayInfo">
                <?php
                $settings = App\Models\Setting::first();
                ?>
                <center>
                    <p style="padding:0px;margin:0px;font-family:arial;font-size:20px;font-weight:bold;"><span
                            style="padding-right:4px;"><?php echo e($settings->company_name); ?></span></p>
                    <p style="padding:0px;margin:0px;font-size:14px;"><?php echo e($settings->mobile_number); ?></p>
                    <p style="padding:0px;margin:0px;font-size:14px;"><?php echo e($settings->address); ?></p>
                </center>
                <span style="padding-right:15px;float:right;font-size:10px;">Printed On <span> : </span>
                    <?php echo date('d-m-Y h:i:s A'); ?></span>
            </div>
        </div>
    </div>

    <center>
        <h5><span
                style="font-family:arial;border:1px solid #000;padding-top:4px;padding-bottom:4px;padding-left:27px;padding-right:27px;">SALE
                INVOICE</span></h5>
    </center>

    <table style="width: 100%;font-family:arial;font-size:12px;">

        <tr>
            <td>Sale Date</td>
            <td>:</td>
            <td><?php echo e(date('d-m-Y', strtotime($sale->sale_date))); ?></td>


            <td>Total Amount</td>
            <td>:</td>
            <td class="text-right">
                <?php echo e(number_format($sale->total_amount + $sale->total_return_amount + $sale->total_damage_amount + $sale->campaign_discount, 2)); ?>

            </td>
        </tr>


        <tr>
            <td>Company</td>
            <td>:</td>
            <?php
                $salelist = \App\Models\Sale::with('sale_product.company')->find($sale->id);
                $companies = $sale->sale_product->pluck('company')->unique('id')->values();
            ?>

            <td>
                <?php $__currentLoopData = $companies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo e($company->company_name ?? ''); ?> |
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </td>


            <td>Return Amount</td>
            <td>:</td>
            <td class="text-right"><?php echo e(number_format($sale->total_return_amount, 2)); ?></td>
        </tr>

        <tr>
            <td>Staff Name</td>
            <td>:</td>
            <td><?php echo e($sale->staff ? $sale->staff->name : ''); ?></td>

            <td>Damage Amount</td>
            <td>:</td>
            <td class="text-right"><?php echo e(number_format($sale->total_damage_amount, 2)); ?></td>
        </tr>



        <tr>
            <td>Invoice</td>
            <td>:</td>
            <td><?php echo e($sale->manual_invoice ? $sale->manual_invoice : $sale->invoice ?? ''); ?></td>
            <td>Discount Amount</td>
            <td>:</td>
            <td class="text-right"><?php echo e(number_format($sale->total_discount, 2)); ?></td>
        </tr>
        <tr>
            <td>Area</td>
            <td>:</td>
            <td><?php echo e($sale->area->name ?? ''); ?></td>

            <td>Campaign Discount</td>
            <td>:</td>
            <td class="text-right"><?php echo e(number_format($sale->campaign_discount, 2)); ?></td>


        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>

            <td>Final Amount</td>
            <td>:</td>
            <td class="text-right"><?php echo e(number_format($sale->total_amount - $sale->total_discount, 2)); ?></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>

            <td>Collection Amount</td>
            <td>:</td>
            <td class="text-right"><?php echo e(number_format($sale->collection_amount, 2)); ?></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>

            <td>Expense Amount</td>
            <td>:</td>
            <td class="text-right"><?php echo e(number_format($sale->total_expense, 2)); ?></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>

            <td>Due Amount</td>
            <td>:</td>
            <td class="text-right">
                <?php echo e(number_format($sale->total_amount - ($sale->collection_amount + $sale->total_expense + $sale->total_discount), 2)); ?></td>
        </tr>

    </table>


    <div class="row" style="margin-top:10px">

        <table width="100%" class="nila" style="font-family:arial;font-size:12px;">

            <thead class="thead-light">
                <tr>
                    <th class="nila">SL</th>
                    <th class="nila">Product Details</th>
                    <th class="nila">TP Rate</th>
                    <th class="nila">Single Qty</th>
                    <th class="nila">Box Qty</th>
                    <th class="nila">Free Qty</th>
                    <th class="nila">Total Qty</th>
                    <th class="nila">Order Value</th>
                    <th class="nila">Return Pcs</th>
                    <th class="nila">Return Value</th>
                    <th class="nila">Sale Qty</th>
                    <th class="nila">D.Cost</th>
                    <th class="nila">Damage</th>
                    <th class="nila">Damage Value</th>
                    <th class="nila">Total Sale Value Tk</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sl = 1 ;
                $total_final_amount = 0;
                foreach ($sale->sale_product as $value) {
            ?>
                <tr>
                    <td class="nila"><?php echo $sl++; ?></td>
                    <td class="nila"><?php echo $value->product->product_name; ?></td>
                    <td class="nila">
                        <?php echo e($value->sale_price); ?>

                    </td>
                    <td class="nila text-right">
                        <?php echo e($value->single_quantity ?? '0'); ?>

                    </td>
                    <td class="nila text-right">
                        <?php echo e($value->box_quantity ?? '0'); ?>

                    </td>
                    <td class="nila text-right">
                        <?php echo e($value->free_quantity ?? '0'); ?>

                    </td>
                    <td class="nila text-right">
                        <?php echo e($value->total_quantity ?? '0'); ?>

                    </td>
                    <td class="nila text-right"><?php echo $value->total_quantity * $value->sale_price; ?></td>
                    <td class="nila text-right"><?php echo e($value->return_quantity > 0 ? $value->return_quantity : ''); ?></td>

                    <td class="nila text-right">
                        <?php echo e($value->return_quantity > 0 ? number_format($value->return_quantity * $value->sale_price, 2) : ''); ?>

                    </td>

                    <td class="nila text-right">
                        <?php echo e($sale->status == 1 ? number_format($value->total_quantity - $value->return_quantity) : ''); ?>

                    </td>


                    <td class="nila text-right">
                        <?php echo e($value->damage_rate > 0 ? number_format($value->damage_rate, 2) : ''); ?>

                    </td>
                    <td class="nila text-right">
                        <?php echo e($value->damage_quantity > 0 ? $value->damage_quantity : ''); ?>

                    </td>

                    <td class="nila text-right">
                        <?php echo e($value->damage_quantity > 0 ? number_format($value->damage_quantity * $value->damage_rate, 2) : ''); ?>

                    </td>

                    <td class="nila text-right">
                        <?php

                        $total_return_amount = $value->return_quantity * $value->sale_price;
                        $total_damage_amount = $value->damage_quantity * $value->sale_price;
                        $final_sale_aomunt = $value->total_quantity * $value->sale_price - ($total_return_amount + $total_damage_amount);

                        $total_final_amount += $final_sale_aomunt;
                        if ($sale->status == 1) {
                            echo number_format($final_sale_aomunt, 2);
                        }

                        ?>
                    </td>
                </tr>

                <?php } ?>

                <tr>
                    <td colspan="5" class="nila text-right">Total</td>
                    <td class="nila text-right"><?php echo e(number_format($sale->sale_product->sum('free_quantity'), 2)); ?></td>
                    <td class="nila text-right"><?php if ($sale->total_sale_quantity > 0) {
                        echo number_format($sale->total_sale_quantity + $sale->total_return_quantity, 2);
                    } ?></td>
                    <td class="nila text-right"><?php
                    if ($sale->total_amount > 0) {
                        echo number_format($sale->total_amount + $sale->total_return_amount + $sale->total_damage_amount, 2);
                    }
                    ?></td>
                    <td class="nila text-right"><?php if ($sale->total_return_quantity > 0) {
                        echo $sale->total_return_quantity;
                    } ?></td>
                    <td class="nila text-right"><?php if ($sale->total_return_quantity > 0) {
                        echo number_format($sale->total_return_amount, 2);
                    } ?></td>
                    <td class="nila text-right"><?php if ($sale->status == 1) {
                        echo $sale->total_sale_quantity;
                    } ?></td>
                    <td></td>
                    <td class="nila text-right"><?php if ($sale->total_damage_quantity > 0) {
                        echo $sale->total_damage_quantity;
                    } ?></td>
                    <td class="nila text-right"><?php if ($sale->total_damage_quantity > 0) {
                        echo number_format($sale->total_damage_amount, 2);
                    } ?></td>

                    <td class="nila text-right">
                        <?php echo e($sale->status == 1 ? number_format($total_final_amount, 2) : ''); ?></td>
                </tr>
            </tbody>
        </table>

        <script type="text/javascript">
            window.print();
        </script>
</body>

</html>
<?php /**PATH E:\laragon\www\msparents\resources\views/sale/show.blade.php ENDPATH**/ ?>