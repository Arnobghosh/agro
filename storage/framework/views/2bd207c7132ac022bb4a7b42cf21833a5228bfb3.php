<!DOCTYPE HTML>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <title>Customer Ledger</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap"
        rel="stylesheet">
    <style type="text/css">
        body {
            font-family: "Lato", sans-serif;
            font-weight: 400;
            font-style: normal
        }

        table.siam {
            border-collapse: collapse;
        }

        table.siam,
        td.siam,
        th.siam {
            border: 1px solid black;
            padding: 7px;
        }
    </style>
</head>

<body>
    <table>
        <tr>
            <td style="padding-left:150px !important;text-align:center">
                <div>
                    <span>
                        <?php echo $setting->company_name; ?>
                    </span>
                    <br>
                    <span style="font-size:13px;">
                        <?php echo $setting->address; ?>
                    </span>
                    <br />
                    <span style="font-size:13px;">
                        <?php echo $setting->mobile; ?>
                    </span>
                </div>
            </td>
        </tr>
    </table>
    <center>
        <h3><span
                style="font-family:tahoma;border:1px solid #000;padding-top:4px;padding-bottom:4px;padding-left:27px;padding-right:27px;">CUSTOMER
                LEDGER</span></h3>
    </center>
    <div class="row">
        <table style="font-size:12px;">

            <tr>
                <td>Area Name</td>
                <td>:</td>
                <td><?php echo e($area_info->name ?? 'All'); ?></td>
            </tr>

            <tr>
                <td>Staff Name</td>
                <td>:</td>
                <td><?php echo e($staff_info->name ?? 'All'); ?></td>
                <td><?php echo 'Print : ' . date('d-m-Y , h:i:s a'); ?></td>
            </tr>
        </table>

        <table width="100%" class="siam" style="font-size: 10px;">
            <thead class="thead-light">
                <tr>
                    <th class="siam">SL</th>
                    <th class="siam">Area</th>
                    <th class="siam">Staff</th>
                    <th class="siam">Customer</th>
                    <th class="siam" style="text-align:right;">Balance</th>

                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="siam"><?php echo e($key + 1); ?></td>
                        <td class="siam"><?php echo e($value->area?->name ?? '--'); ?></td>
                        <td class="siam"><?php echo e($value->staff?->name ?? ''); ?></td>
                        <td class="siam"><?php echo e($value->full_name ?? ''); ?></td>
                        <td class="siam" style="text-align:right;"><?php echo e(number_format($value->due_amount, 2)); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            <tfoot>
                <tr>
                    <th lass="siam" colspan="4" style="text-align:right;">Total:</th>
                    <th class="siam" style="text-align:right;"><?php echo e(number_format($result->sum('due_amount'), 2)); ?>

                    </th>
                </tr>
            </tfoot>
        </table>
        <script type="text/javascript">
            window.print();
        </script>
</body>

</html>
<?php /**PATH E:\laragon\www\msparents\resources\views/print/printCustomerDueSummery.blade.php ENDPATH**/ ?>