

<?php $__env->startSection('content'); ?>
    <style>
        .custom_design tbody tr td {
            /* padding: 3px !important; */
            min-width: 90px;
        }
    </style>
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-12 col-lg-12 mt-4 mt-lg-0">
                <div class="card">
                    <div class="card-body">
                        <form id="form-submit">
                            <div class="row">
                                <input type="hidden" name="sale_id" id="sale_id" value="<?php echo e($sale->id); ?>">
                                <div class="col-12 col-md-3 col-lg-2">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="showroom">Invoice No <span style="color: red;">*</span></label>
                                        </div>
                                        <input type="text" class="form-control" name="invoice"
                                            value="<?php echo e($sale->invoice); ?>" readonly />
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-2">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="sale_date">Sale Date<span style="color: red;">*</span></label>
                                        </div>
                                        <input type="text" class="form-control" id="sale_date" name="sale_date"
                                            value="<?php echo e($sale->sale_date); ?>" required readonly>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="sale_date">Staff Name<span style="color: red;">*</span></label>
                                        </div>
                                        <select class="form-control select2_demo" id="staff_id" name="staff_id">
                                            <option value="">Select an Option</option>
                                            <?php $__currentLoopData = $all_staff; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($staff->id); ?>"
                                                    <?php echo e($staff->id == old('staff_id', $sale->staff_id) ? 'selected' : ''); ?>>
                                                    <?php echo e($staff->name); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="sale_date">Route Name<span style="color: red;">*</span></label>
                                        </div>
                                        <select class="form-control select2_demo" id="area_id" name="area_id">
                                            <option value="">Select an Option</option>
                                            <?php $__currentLoopData = $all_area; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $area): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($area->id); ?>"
                                                    <?php echo e($area->id == old('area_id', $sale->area_id) ? 'selected' : ''); ?>>
                                                    <?php echo e($area->name); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-2">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="sale_date">Status<span style="color: red;">*</span></label>
                                        </div>
                                        <select class="form-control select2_demo" id="status" name="status" required>
                                            <option value="">Select an Option</option>
                                            <option value="1" <?php echo e($sale->status == 1 ? 'selected' : ''); ?>>Final Submit
                                            </option>
                                            <option value="2" <?php echo e($sale->status == 2 ? 'selected' : ''); ?>>Draft
                                            </option>
                                        </select>
                                    </div>
                                </div>


                            </div>


                            <div class="row">

                                <div class="col-12 mt-3">
                                    <div class="form-group mb-4">
                                        <label>Select Product</label>
                                        <select class="form-control select2_demo" id="product_id" name="product_id"
                                            required>
                                            <option value="">Select Product</option>
                                            <?php $__currentLoopData = $all_product; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($product->id); ?>"><?php echo e($product->product_name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>


                            <?php
                                $total_box_quantity = 0;
                                $total_single_qty = 0;
                                $total_free_qty = 0;
                                $totalqty = 0;
                                $total_amount = 0;
                                $totalcampaign = 0;
                            ?>


                            <div class="col-12 mt-2 p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered custom_design" id="pur_item_table">
                                        <thead>
                                            <tr class="bg-primary text-white">
                                                
                                                <th>Product</th>
                                                <th class="d-none">Box Size</th>
                                                <th class="d-none" style="min-width: 50px !important">Stock</th>
                                                <th>
                                                    Sale Info
                                                </th>
                                                <th style="display:none;">Price</th>
                                                <th class="d-none">Campaign Discount</th>
                                                <th class="d-none">Discount</th>
                                                <th style="display:none;">Total Qty</th>
                                                <th style="display:none;">Free Qty</th>
                                                <th style="display:none;">Subtotal</th>
                                                <th>R. Box Qty</th>
                                                <th>R. Single Qty</th>
                                                <th>R. Total Qty</th>
                                                <th>R. Free Qty</th>
                                                <th>Damage Rate</th>
                                                <th>Damage Qty</th>
                                                <th>F.Qty</th>
                                                <th>F.Amount</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__currentLoopData = $sale->sale_product; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $sumqty = $item->total_quantity;
                                                    $amount = $sumqty * $item->sale_price;
                                                    $total_amount += $amount;
                                                    // $sumqty += $item->free_quantity;
                                                    $total_box_quantity += $item->box_quantity;
                                                    $total_single_qty += $item->quantity;

                                                    $total_free_qty += $item->free_quantity;
                                                    $totalqty += $sumqty;

                                                    $box_stock = 0;
                                                    $single_stock = 0;
                                                    $available_stock = optional($item->product->stock)->available_stock;
                                                    if ($item->product->stock && $available_stock > 0 && $item->product->box_size > 0) {
                                                        $box_stock = floor($available_stock / $item->product->box_size);
                                                        $single_stock = $available_stock % $item->product->box_size;
                                                    }

                                                    if($item->product->box_size > 0){
                                                        $sale_box = floor($sumqty / $item->product->box_size);
                                                        $sale_single_item = fmod($sumqty, (float) $item->product->box_size);
                                                    }else{
                                                        $sale_box = 0;
                                                        $sale_single_item = $sumqty;
                                                    }


                                                ?>
                                                <tr class="total-row">
                                                    <td class="d-grid g-2 align-items-center">
                                                        <input type='hidden' class='product_id'
                                                            value='<?php echo e($item->product_id); ?>' />
                                                        <div>
                                                            <?php echo e($item->product->product_name); ?>

                                                            <br>
                                                            Box Size : <strong><?php echo e($item->product->box_size); ?></strong>
                                                            <br>
                                                            Available :
                                                            <strong><?php echo e($box_stock); ?></strong> Box
                                                            <strong><?php echo e($single_stock); ?></strong> Pisces
                                                        </div>
                                                    </td>
                                                    <td class="d-grid g-2 align-items-center box_size d-none"
                                                        style="min-width: 50px !important">
                                                        <?php echo e($item->product->box_size); ?>

                                                    </td>
                                                    <td class="stock d-none" style="min-width: 50px !important">
                                                        <?php echo e(optional($item->product->stock)->available_stock); ?></td>
                                                    <td>
                                                        <div>
                                                            Price :
                                                            <strong><?php echo e(number_format($item->sale_price, 2)); ?></strong>
                                                            <br>
                                                            Total Qty : <strong><?php echo e($sale_box); ?> </strong> Box
                                                            <strong><?php echo e($sale_single_item); ?> </strong> Pisces
                                                            <br>
                                                            Free Qty : <strong><?php echo e($item->free_quantity); ?></strong>
                                                            <br>
                                                            Subtotal :
                                                            <strong><?php echo e(number_format(round($amount), 2)); ?></strong>
                                                            <br>
                                                        </div>
                                                    </td>

                                                    <td class="d-none"><input class='form-control text-right'
                                                            value='<?php echo e($item->sale_price); ?>' name="sale_price"
                                                            style="min-width: 50px !important;" readonly />
                                                    </td>
                                                    <td class="d-none"><input
                                                            class='form-control text-right campaign_discount' value='0'
                                                            name="campaign_discount" readonly
                                                            style="min-width: 50px !important;" />
                                                    </td>

                                                    <td style="display:none;"><input class='form-control text-right'
                                                            value='<?php echo e($sumqty); ?>' name="sale_qty" readonly></td>
                                                    <td style="display:none;"><input
                                                            class='form-control text-right free_qty'
                                                            value='<?php echo e($item->free_quantity); ?>' name="free_qty"
                                                            readonly />
                                                    </td>
                                                    <td class="text-right d-none">0</td>
                                                    <td style="display:none;" class="text-right"><?php echo e(round($amount, 2)); ?>

                                                    </td>
                                                    <td><input class='form-control text-right return_box_qty'
                                                            value='<?php echo e($item->return_box_qty); ?>' name="return_box_qty" />
                                                    </td>
                                                    <td><input class='form-control text-right return_single_qty'
                                                            value='<?php echo e($item->return_single_qty); ?>'
                                                            name="return_single_qty" /></td>
                                                    <td><?php echo e($item->return_quantity); ?></td>
                                                    <td><input class='form-control text-right return_free_qty'
                                                            value='<?php echo e($item->return_free_quantity); ?>'
                                                            name="return_free_qty" />
                                                    </td>
                                                    <td><input class='form-control text-right damage_price'
                                                            value='<?php echo e($item->sale_price); ?>' name="damage_price"
                                                            value="<?php echo e($item->damage_rate); ?>" /></td>
                                                    <td><input class='form-control text-right damage_qty'
                                                            value='<?php echo e($item->damage_quantity); ?>' name="damage_qty" />
                                                    </td>
                                                    <td><input readonly class='form-control text-right raw_final_qty' value='' name="raw_final_qty" /></td>
                                                    <td><input readonly class='form-control text-right raw_final_amount' value='' name="raw_final_amount" /></td>
                                                    <td>
                                                        <a style="line-height:15px!important;background:#f00;"
                                                            onclick="pur_table_remove($(this).closest('tr').index());"
                                                            class="btn btn-danger btn-sm text-white">X</a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                        <tfoot>
                                            <tr class="bg-primary text-white">
                                                <th>Total</th>
                                                <th></th>
                                                <th style="display:none;"></th>
                                                <th class="d-none"></th>
                                                <th class="d-none" style="text-align: right" id="total_discount">0.00
                                                </th>
                                                <th style="display:none;" style="text-align: right"
                                                    id="total_campaign_discount">
                                                    <?php echo e($totalcampaign); ?>

                                                </th>
                                                <th style="display:none;" style="text-align: right" id="grand_total_qty">
                                                    <?php echo e($totalqty); ?>

                                                </th>
                                                <th style="display:none;" style="text-align: right"
                                                    id="total_free_quantity">
                                                    <?php echo e($total_free_qty); ?></th>
                                                <th style="display:none;" style="text-align: right" id="total_amount">
                                                    <?php echo e($total_amount); ?></th>
                                                <th style="text-align: right" id="total_return_box_quantity">0</th>
                                                <th style="text-align: right" id="total_return_single_quantity">0</th>
                                                <th style="text-align: right" id="total_return_quantity">0</th>
                                                <th style="text-align: right" id="total_return_free_quantity">0</th>
                                                <th></th>
                                                <th style="text-align: right" id="total_damage_quantity">0</th>
                                                <th style="text-align: right" id="total_final_qty"></th>
                                                <th style="text-align: right" id="total_final_amount"></th>
                                                <th style="text-align: right">&times;</th>
                                            </tr>
                                        </tfoot>

                                    </table>
                                </div>
                            </div>
                            <div class="col-12 mt-3 d-flex flex-column" style="gap: 12px">


                            </div>
                            <div class="col-12 mt-3 d-flex flex-column" style="gap: 12px">

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px">
                                    <div class="d-flex align-items-center" style="gap: 4px">
                                        <span>Final Sale Quantity </span>
                                        :
                                    </div>
                                    <input type="number" class="form-control w-100 text-right discount"
                                        placeholder="0.00" name="sale_quantity" id="sale_quantity"
                                        style="max-width: 320px" style="text-align: right"
                                        value="<?php echo e($totalqty - $sale->total_return_quantity); ?>" readonly>
                                </div>
                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px">
                                    <div class="d-flex align-items-center" style="gap: 4px">
                                        <span>Total Sale Amount </span>
                                        :
                                    </div>
                                    <input type="number" class="form-control w-100 text-right discount"
                                        placeholder="0.00" name="sale_amount" id="sale_amount" style="max-width: 320px"
                                        style="text-align: right" step="any" value="<?php echo e($total_amount); ?>" readonly>
                                </div>

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px">
                                    <span>Campaign Discount :</span>
                                    <input type="number" class="form-control w-100 text-right" placeholder="0.00"
                                        name="campaign_discount" id="campaign_discount" style="max-width: 320px"
                                        style="text-align: right" step="any" value="<?php echo e($sale->campaign_discount); ?>">
                                </div>

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px">

                                    <div class="d-flex align-items-center" style="gap: 4px">
                                        <span>Return Amount </span> :
                                    </div>
                                    <input type="number" class="form-control w-100 text-right adjustment_amount"
                                        placeholder="0.00" name="return_amount" id="return_amount"
                                        style="max-width: 320px" style="text-align: right"
                                        value="<?php echo e($sale->total_return_amount); ?>" step="any" readonly>
                                </div>

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px">
                                    <span>Damage Amount :</span>
                                    <input type="number" class="form-control w-100 text-right" placeholder="0.00"
                                        name="damage_amount" id="damage_amount" style="max-width: 320px"
                                        style="text-align: right" step="any"
                                        value="<?php echo e($sale->total_damage_amount); ?>" readonly>
                                </div>

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px;display:none">
                                    <span>Final Amount :</span>

                                    <?php
                                        $final_amount =
                                            (float) ceil(
                                                $total_amount -
                                                    ($sale->total_return_amount + $sale->total_damage_amount),
                                            ) - $sale->campaign_discount;
                                    ?>

                                    <input type="number" class="form-control w-100 text-right" placeholder="0.00"
                                        name="final_amount" id="final_amount" style="max-width: 320px"
                                        value="<?php echo e($final_amount); ?>" step="any" disabled>

                                </div>

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px;">
                                    <span>Discount Amount :</span>
                                    <input class="form-control text-right" type="text" id="discount_amount"
                                        name="discount_amount" style="max-width: 320px" placeholder="Discount Amount"
                                        value="<?php echo e($sale->total_discount); ?>" step="any" required>
                                </div>

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px;">
                                    <span>Select Expense :</span>
                                    <select class="form-control select_expense_id" name="select_expense_id"
                                        id="select_expense_id" style="max-width: 320px">
                                        <option value="">Select an option </option>
                                        <?php foreach ($expenses as $expense) { ?>
                                        <option value="<?php echo $expense->id; ?>"><?php echo $expense->category_name; ?>
                                        </option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <p id="expense_ids" class="m-0">
                                    <?php
                                        $total_expense_amount = 0;
                                    ?>
                                    <?php $__currentLoopData = $sale->tempExpense; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $total_expense_amount += $expense->amount;
                                        ?>

                                        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end expense"
                                            style="gap: 12px;">
                                            <span><?php echo e($expense->category->category_name); ?></span>
                                            <input type="hidden" class="expense_id" name="expense_id"
                                                value="<?php echo e($expense->expense_id); ?>">
                                            <input autofocus type="number" name="expense_amounts"
                                                class="form-control expense_amounts" value="<?php echo e($expense->amount); ?>"
                                                step="any" style="max-width: 275px">
                                            <button type="button" class="btn btn-danger btn-sm remove-expense">X</button>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </p>

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px;">
                                    <span>Grand Total Amount :</span>
                                    <?php
                                        $grand_total_amount =
                                            $final_amount - ($sale->total_discount + $total_expense_amount);
                                        $due_amount =
                                            $grand_total_amount -
                                            ($sale->total_staff_due +
                                                $sale->total_customer_due +
                                                $sale->collection_amount);
                                    ?>
                                    <input class="form-control text-right" type="text" id="grand_total_amount"
                                        name="grand_total_amount" value="<?php echo e($grand_total_amount); ?>"
                                        style="max-width: 320px" readonly>
                                </div>

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px;">
                                    <select class="form-control collection_method" name="collection_method"
                                        id="collection_method" style="max-width: 320px"> :
                                        <option value="">Select an Collection Method </option>
                                        <?php foreach ($all_bank as $bank) { ?>
                                        <option value="<?php echo $bank->id; ?>"
                                            <?php echo e($sale->tempBanTransaction && $sale->tempBanTransaction->bank_id == $bank->id ? 'selected' : ''); ?>>
                                            <?php echo e($bank->bank_name); ?>

                                            <?php echo e($bank->account_name ? '=>' . $bank->account_name : ''); ?>

                                        </option>
                                        <?php } ?>
                                    </select>
                                    <input class="form-control text-right" type="text" id="collection_amount"
                                        name="collection_amount"
                                        value="<?php echo e($sale->tempBanTransaction ? $sale->tempBanTransaction->amount : 0); ?>"
                                        style="max-width: 320px" required placeholder="Collection Amount">
                                </div>

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px;">
                                    <span>Select Staff :</span>
                                    <select class="form-control select_due_staff_id" name="select_due_staff_id"
                                        id="select_due_staff_id" style="max-width: 320px">
                                        <option value="">Select an option </option>
                                        <?php foreach ($all_staff as $staff) { ?>
                                        <option value="<?php echo $staff->id; ?>"><?php echo $staff->name; ?>
                                            <?php echo $staff->number; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <?php if(!$sale->tempStaffLedger): ?>
                                    <?php if($sale->staff_id): ?>
                                        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end staff"
                                            style="gap: 12px;">
                                            <span><?php echo e($sale->staff->name); ?> <?php echo e($sale->staff->number); ?>:</span>
                                            <input type="hidden" class="due_staff_id" name="due_staff_id"
                                                value="<?php echo e($sale->staff_id); ?>">
                                            <input type="number" name="staff_due_amounts"
                                                class="form-control staff_due_amounts" step="any"
                                                style="max-width: 275px">
                                            <button type="button" class="btn btn-danger btn-sm remove-staff">X</button>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <p id="staff_due_ids" class="m-0">
                                    <?php $__currentLoopData = $sale->tempStaffLedger; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staffLedg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end staff"
                                            style="gap: 12px;">
                                            <span><?php echo e($staffLedg->staff->name); ?> <?php echo e($staffLedg->staff->number); ?>:</span>
                                            <input type="hidden" class="due_staff_id" name="due_staff_id"
                                                value="<?php echo e($staffLedg->staff_id); ?>">
                                            <input type="number" name="staff_due_amounts"
                                                class="form-control staff_due_amounts" value="<?php echo e($staffLedg->amount); ?>"
                                                step="any" style="max-width: 275px">
                                            <button type="button" class="btn btn-danger btn-sm remove-staff">X</button>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </p>

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px;">
                                    <span>Select Customer :</span>
                                    <select class="form-control select_due_customer_id" name="select_due_customer_id"
                                        id="select_due_customer_id" style="max-width: 320px;width: 100%;">
                                        <option value="">Select an option </option>
                                        <?php foreach ($customers as $customer) { ?>
                                        <option value="<?php echo $customer->id; ?>"><?php echo $customer->full_name; ?>
                                            <?php echo $customer->mobile; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <p id="customer_due_ids" class="m-0">
                                    <?php $__currentLoopData = $sale->tempCustomerLegder; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customerle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end customer"
                                            style="gap: 12px;">
                                            <span><?php echo e($customerle->customer->full_name); ?>

                                                <?php echo e($customerle->customer->mobile); ?></span>
                                            <input type="hidden" class="due_customer_id" name="due_customer_id"
                                                value="<?php echo e($customerle->customer_id); ?>">
                                            <input autofocus type="number" name="customer_due_amounts"
                                                value="<?php echo e($customerle->amount); ?>"
                                                class="form-control customer_due_amounts" step="any"
                                                style="max-width: 275px">
                                            <button type="button"
                                                class="btn btn-danger btn-sm remove-customer">X</button>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </p>

                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end"
                                    style="gap: 12px;">
                                    <span>Due Amount :</span>
                                    <input class="form-control text-right" type="text" id="due_amount"
                                        name="due_amount" style="max-width: 320px" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Notes</label>
                                    <textarea name="remarks" class="form-control"><?php echo e($sale->remarks ?? ''); ?></textarea>
                                </div>
                            </div>

                    </div>
                    </form>
                    <div class="row m-4">
                        

                        <div class="container">
                            <div class="row">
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
        </div>
    </div>
    </div><!-- END: Page content-->

    <div class="modal fade" id="addCustomers" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">Add New Customer</h5><button class="close"
                        type="button" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">×</span></button>
                </div>

                <?php echo Form::open(['id' => 'addCustomer', 'method' => 'post', 'files' => true]); ?>

                <div class="modal-body">

                    <div class="row">

                        <div class="col-12">
                            <div class="form-group mb-4">
                                <label>Customer Name <span style="color: red;">*</span></label>
                                <input class="form-control" type="text" name="full_name"
                                    value="<?php echo e(old('full_name')); ?>" required>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group mb-4">
                                <label>Mobile Number <span style="color: red;">*</span></label>
                                <input class="form-control" type="text" name="mobile" value="<?php echo e(old('mobile')); ?>"
                                    required>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group mb-4">
                                <label>Address</label>
                                <textarea class="form-control" name="address"><?php echo e(old('address')); ?></textarea>
                            </div>
                        </div>

                        <input type="hidden" name="branch_id" value="<?php echo e(Auth::user()->branch_id); ?>">
                        <input type="hidden" name="type" value="1">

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
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var select = document.getElementById('collection_method');
            var options = Array.from(select.options).filter(opt => opt.value !== '');

            if (options.length === 1) {
                select.value = options[0].value;
            }
        });
        $(document).ready(function() {
            $("#sidebar-toggler").trigger('click');
            // Check the number of options in the select
            function checkSelectOptions() {
                var optionCount = $('#salesman_id option').length;

                // Get the select2 container
                var select2Container = $('#salesman_id').next('.select2-container');
                select2Container.addClass('sale-staff-section');

            }
            $('#salesman_id').select2();
            checkSelectOptions();

            // Calculate totals on page load to ensure proper formatting
            calculateTotals();

            // Add input validation for number fields
            $(document).on('blur',
                'input[type="number"], .return_single_qty, .return_box_qty, .return_free_qty, .damage_qty, .damage_price, .expense_amounts, .staff_due_amounts, .customer_due_amounts',
                function() {
                    var value = $(this).val();
                    if (value === '' || isNaN(value)) {
                        $(this).val(0);
                    }
                });
        });
    </script>
    <script>
        $(function() {
            function mulitcartupdate(datas) {
                datas.forEach(function(data) {
                    var product_id = data.id;
                    var product_name = data.product_name;
                    var box_size = data.box_size;
                    var unit_name = data.unit.unit_name;
                    var sale_price = data.sale_price || 0;
                    var available_qty = data.stock ? parseFloat(data.stock.available_stock) : 0;

                    var available_box = 0;
                    var available_pieces = 0;
                    if (available_qty > 0) {
                        var box_counts = available_qty / parseFloat(data.box_size);
                        available_box = Math.floor(box_counts);
                        available_pieces = available_qty % parseFloat(data.box_size);
                    }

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
                                        Box Size : <strong>${box_size}</strong>
                                    <br>
                                    Available : <strong>${available_box.toFixed(0)}</strong> Box <strong>${available_pieces.toFixed(2)}</strong> Pisces
                                </div>

                            </td>
                            <td>Price : <strong>${sale_price}</strong></td>
                            <td class="d-grid g-2 align-items-center box_size d-none">${box_size}</td>
                            <td class="stock d-none">${available_qty}</td>
                            <td class="d-none"><input class='form-control text-right' value='${sale_price}' name="sale_price" readonly/></td>
                                <td class="d-none">
                                    <input class='form-control text-right campaign_discount'
                                        value='0' name="campaign_discount" readonly
                                        style="min-width: 50px !important;" />
                                </td>

                                <td style="display:none;"><input class='form-control text-right' value='0'
                                        name="sale_qty" readonly></td>
                                <td style="display:none;"><input class='form-control text-right free_qty'
                                        value='0' name="free_qty" readonly />
                                </td>
                                <td class="text-right d-none">0</td>
                                <td class="text-right d-none">0</td>
                                <td><input class='form-control text-right return_box_qty'
                                        value='' name="return_box_qty" />
                                </td>
                                <td><input class='form-control text-right return_single_qty'
                                        value=''
                                        name="return_single_qty" /></td>
                                <td>0</td>
                                <td><input class='form-control text-right return_free_qty'
                                        value='' name="return_free_qty" />
                                </td>

                                <td><input class='form-control text-right damage_price'
                                        value='${sale_price}' name="damage_price" /></td>
                                <td><input class='form-control text-right damage_qty' value=''
                                        name="damage_qty" /></td>
                                td class="text-right final_qty">0</td>
                                <td class="text-right final_amount">0</td>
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

            $(".select_due_staff_id").change(function(e) {
                e.preventDefault();
                var due_staff_id = $(".select_due_staff_id :selected").val();
                var staff_name = $(".select_due_staff_id :selected").text();
                var productExists = false;

                $('.due_staff_id').each(function() {
                    var existingProductId = $(this).val();
                    if (existingProductId == due_staff_id) {
                        productExists = true;
                        return false;
                    }
                });

                if (productExists) {
                    toastr.warning('Staff already exists in the table.', {
                        positionClass: 'toast-bottom-full-width'
                    });
                    return;
                }

                if (due_staff_id) {
                    const newRow = `<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end staff"
                                        style="gap: 12px;">
                                        <span>${staff_name}:</span>
                        <input type="hidden" class="due_staff_id" name="due_staff_id"
                            value="${due_staff_id}">
                        <input autofocus type="number" name="staff_due_amounts"
                            class="form-control staff_due_amounts" step="any"
                            style="max-width: 275px">
                        <button type="button" class="btn btn-danger btn-sm remove-staff">X</button>
                    </div>`;

                    // Append the new row to the table
                    $('#staff_due_ids').after(newRow);
                }

            })

            $(".select_due_customer_id").change(function(e) {
                e.preventDefault();
                var due_staff_id = $(".select_due_customer_id :selected").val();
                var staff_name = $(".select_due_customer_id :selected").text();
                var productExists = false;

                $('.due_customer_id').each(function() {
                    var existingProductId = $(this).val();
                    if (existingProductId == due_staff_id) {
                        productExists = true;
                        return false; // Exit the loop
                    }
                });

                if (productExists) {
                    toastr.warning('Customer already exists in the table.', {
                        positionClass: 'toast-bottom-full-width'
                    });
                    return;
                }
                if (due_staff_id) {
                    const newRow = `<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end customer"
                                        style="gap: 12px;">
                        <span>${staff_name}:</span>
                        <input type="hidden" class="due_customer_id" name="due_customer_id"
                            value="${due_staff_id}">
                        <input autofocus type="number" name="customer_due_amounts"
                            class="form-control customer_due_amounts" step="any"
                            style="max-width: 275px">
                        <button type="button" class="btn btn-danger btn-sm remove-customer">X</button>
                    </div>`;

                    // Append the new row to the table
                    $('#customer_due_ids').after(newRow);
                }

            })
            $(".select_expense_id").change(function(e) {
                e.preventDefault();
                var due_staff_id = $(".select_expense_id :selected").val();
                var staff_name = $(".select_expense_id :selected").text();
                var productExists = false;


                $('.expense_id').each(function() {
                    var existingProductId = $(this).val();
                    if (existingProductId == due_staff_id) {
                        productExists = true;
                        return false; // Exit the loop
                    }
                });

                if (productExists) {
                    toastr.warning('Expense already exists in the table.', {
                        positionClass: 'toast-bottom-full-width'
                    });
                    return;
                }

                if (due_staff_id) {
                    const newRow = `<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-end expense"
                                        style="gap: 12px;">
                        <span>${staff_name}:</span>
                        <input type="hidden" class="expense_id" name="expense_id"
                            value="${due_staff_id}">
                        <input autofocus type="number" name="expense_amounts"
                            class="form-control expense_amounts" step="any"
                            style="max-width: 275px">
                        <button type="button" class="btn btn-danger btn-sm remove-expense">X</button>
                    </div>`;

                    // Append the new row to the table
                    $('#expense_ids').after(newRow);
                }

            })
        });
        $(document).on('click', '.remove-customer', function() {
            $(this).closest('div.d-flex').remove();
            calculateTotals(); // Recalculate when customer is removed
        });
        $(document).on('click', '.remove-staff', function() {
            $(this).closest('div.d-flex').remove();
            calculateTotals(); // Recalculate when staff is removed
        });
        $(document).on('click', '.remove-expense', function() {
            $(this).closest('div.d-flex').remove();
            calculateTotals(); // Recalculate when expense is removed
        });
    </script>
    <script>
        // Utility functions for consistent number formatting
        function formatNumber(value, decimals = 2) {
            if (isNaN(value)) return '0.00';
            return parseFloat(value).toFixed(decimals);
        }

        function safeParseFloat(value) {
            const parsed = parseFloat(value);
            return isNaN(parsed) ? 0 : parsed;
        }

        function getRowData(row) {
            const $row = $(row);

            // Utility function to safely parse float values
            const safeParseFloat = (value) => {
                const parsed = parseFloat(value);
                return isNaN(parsed) ? 0 : parsed;
            };

            return {
                product_id: $row.find('.product_id').val(),
                color_id: $row.find('.color_id').val(),
                product_name: $row.find('div').eq(0).text(),
                colorCode: $row.find('div').eq(1).text(),
                box_size: safeParseFloat($row.find('.box_size').text()),
                box_quantity: safeParseFloat($row.find('.box_quantity').val()),
                quantity: safeParseFloat($row.find('.quantity').val()),
                free_qty: safeParseFloat($row.find('.free_qty').val()),
                return_box_qty: safeParseFloat($row.find('.return_box_qty').val()),
                return_single_qty: safeParseFloat($row.find('.return_single_qty').val()),
                return_free_qty: safeParseFloat($row.find('.return_free_qty').val()),
                sale_price: safeParseFloat($row.find('input[name="sale_price"]').val()),
                sale_qty: safeParseFloat($row.find('input[name="sale_qty"]').val()),
                damage_qty: safeParseFloat($row.find('input[name="damage_qty"]').val()),
                damage_price: safeParseFloat($row.find('input[name="damage_price"]').val()),
                raw_final_qty: parseFloat($row.find('input[name="raw_final_qty"]').val()) || 0,
                discountAmount: safeParseFloat($row.find('td').eq(5).text()),
                total_amount: safeParseFloat($row.find('td').eq(9).text()),
            };
        }


        function updateRow(row, updatedData) {
            const $row = $(row);

            var main_data = getRowData(row);

            var box_size = updatedData.box_size;
            var box_quantity = updatedData.box_quantity;
            var quantity = updatedData.quantity;
            var sale_price = updatedData.sale_price;
            var total_sale_price = ((box_size * box_quantity) + quantity) * sale_price;
            // var total_final_qty = (box_size * box_quantity) + quantity;
            var row_total_amount = parseFloat(main_data.total_amount) || 0;

            var total_final_qty = parseFloat((main_data.return_box_qty * main_data.box_size) + main_data.return_single_qty) || 0;

            var sale_qty = parseFloat(main_data.sale_qty) || 0;
            var sale_main_amounts = parseFloat(main_data.total_amount) || 0;

            var total_sale_damage_qyt = parseFloat(main_data.damage_qty) || 0;
            var sale_price = parseFloat(main_data.sale_price) || 0;

            var final_sale_qty      = sale_qty - (total_final_qty + total_sale_damage_qyt);
            var main_total_amount   =  (final_sale_qty * sale_price);
            var final_amounts       = parseFloat(main_total_amount);


            $row.find('input[name="raw_final_qty"]').val(final_sale_qty);
            $row.find('input[name="raw_final_amount"]').val(final_amounts);
        }

        function calculateTotals() {

            let totalQuantity = 0;
            let totalBoxQuantity = 0;
            let totalDiscount = 0;
            let totalAmount = 0;
            let total_item = 0;
            let totalFree = 0;
            let totalsaleQty = 0;
            let totaloldsaleQty = 0;
            let totalsaleamount = 0;
            let totalreturnamount = 0;
            let totaldamageqty = 0;
            let totaldamagevalue = 0;
            let totalcampaigndiscount = 0;
            let totalexpense = 0;

            $('tr.total-row').each(function() {
                let saleqty = 0;
                total_item += 1;
                const rowData = getRowData(this);

                // Use parseFloat and ensure proper number handling
                totalQuantity += parseFloat(rowData.return_single_qty) || 0;
                totalBoxQuantity += parseFloat(rowData.return_box_qty) || 0;
                totalcampaigndiscount += parseFloat(rowData.totalcampaigndiscount) || 0;
                totalAmount += parseFloat(rowData.total_amount) || 0;
                totalFree += parseFloat(rowData.return_free_qty) || 0;
                sale_price = parseFloat(rowData.sale_price) || 0;

                // Fix the calculation to handle zeros properly
                let returnBoxQty = parseFloat(rowData.return_box_qty) || 0;
                let returnSingleQty = parseFloat(rowData.return_single_qty) || 0;
                let boxSize = parseFloat(rowData.box_size) || 1;

                saleqty = (returnBoxQty * boxSize) + returnSingleQty;
                totalsaleQty += saleqty;
                totaldamageqty += parseFloat(rowData.damage_qty) || 0;
                totaloldsaleQty += parseFloat(rowData.sale_qty) || 0;

                // Fix calculation precision
                let saleAmount = (parseFloat(rowData.sale_qty) || 0) - saleqty;
                totalsaleamount += (saleAmount * sale_price);
                totaldamagevalue += ((parseFloat(rowData.damage_qty) || 0) * (parseFloat(rowData.damage_price) ||
                    0));

                $(this).find('td').eq(12).text(formatNumber(saleqty));
                totalreturnamount += (saleqty * sale_price);

            });
            $('.expense').each(function() {
                let expenseValue = parseFloat($(this).find('.expense_amounts').val()) || 0;
                totalexpense += expenseValue;
            });

            var all_collection = document.querySelectorAll('.collection_amount');
            var total_collection_amount = 0;
            all_collection.forEach(element => {
                let collectionValue = parseFloat(element.value) || 0;
                total_collection_amount += collectionValue;
            });

            var all_staff_collection = document.querySelectorAll('.staff_due_amounts');
            var total_staff_due_amount = 0;
            all_staff_collection.forEach(element => {
                let staffDueValue = parseFloat(element.value) || 0;
                total_staff_due_amount += staffDueValue;
            });

            var all_customer_due = document.querySelectorAll('.customer_due_amounts');
            var total_customer_due_amount = 0;
            all_customer_due.forEach(element => {
                let customerDueValue = parseFloat(element.value) || 0;
                total_customer_due_amount += customerDueValue;
            });


            let grandTotalAmount = totalAmount;
            // grandTotalAmount -= discount;


            $('[name=grand_total]').val(grandTotalAmount.toFixed(4));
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

            // Display totals or update them in the DOM - Fix number formatting
            $('#total_return_single_quantity').text(formatNumber(totalQuantity));
            $('#total_return_box_quantity').text(formatNumber(totalBoxQuantity));
            $('#total_return_free_quantity').text(formatNumber(totalFree));
            $('#total_return_quantity').text(formatNumber(totalsaleQty));
            $('#total_discount').text(formatNumber(totalDiscount));
            $('#total_amount').text(formatNumber(totalAmount));
            $('#total_damage_quantity').text(formatNumber(totaldamageqty));


            var campaign_discount = safeParseFloat($("#campaign_discount").val());
            var items = `${total_item} ( ${Math.round(totalQuantity)} )`;

            // Calculate final amount with proper rounding
            var final_amount_calc = totalsaleamount - (totaldamagevalue + campaign_discount);
            var final_amount = Math.round(final_amount_calc * 100) / 100; // Round to 2 decimal places

            var discount = safeParseFloat($("#discount_amount").val());
            var collection = safeParseFloat($("#collection_amount").val());

            dueAmount = final_amount - (discount + totalexpense);
            $('#grand_total_amount').val(formatNumber(dueAmount));

            // Footer update check - consistent formatting
            $("#item").text(items);
            $('#total_amount').text(formatNumber(totalAmount));
            $('#sale_amount').val(formatNumber(totalAmount));
            $('#total_sub_amount').text(formatNumber(totalAmount));
            $('#return_amount').val(formatNumber(totalreturnamount));
            $('#sale_quantity').val(formatNumber(totaloldsaleQty - totalsaleQty));
            $('#damage_amount').val(formatNumber(totaldamagevalue));
            $('#final_amount').val(formatNumber(final_amount));

            // Calculate final due amount with proper precision
            dueAmount = dueAmount - collection - total_customer_due_amount - total_staff_due_amount;
            $('#due_amount').val(formatNumber(dueAmount));
        }

        // On row update
        // On row update
        $(document).on('keyup',
            '.return_single_qty,.return_box_qty,.return_free_qty,.damage_qty,.damage_price,.discount_amount,.expense_amounts,.customer_due_amounts,.staff_due_amounts,#collection_amount,#discount_amount,input[name="sale_price"],input[name="campaign_discount"]',
            function() {
                const row = $(this).closest('tr');
                const updatedData = getRowData(row);
                updateRow(row, updatedData);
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
            // updatedData.total_amount = updatedData.quantity * updatedData.sale_price - updatedData.discountAmount;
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

        function singlecartdata(response) {
            // Initialize variables for table rows and cart check
            var total_row = $('#pur_item_table tbody tr').length;
            var isAlreadyInCart = false;

            var product_id = response.product_id;
            var product_name = response.product_name;
            var sale_price = response.sale_price;
            var discountAmount = response.discountAmount || 0;
            var available_qty = response.stock;
            var final_sale_price = parseFloat(sale_price);

            if (available_qty == 0) {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Not Available Stock.',
                    icon: "error"
                });
                return false;
            }
            // Iterate through table rows to check for existing products
            $('#pur_item_table tbody tr').each(function() {

                var tbl_product_id = $(this).find('.product_id').eq(0).val();
                // var check_color = $(this).find('.color_id').eq(0).val();


                if (tbl_product_id == product_id) {
                    if (!isAlreadyInCart) {

                        isAlreadyInCart = true;
                        const rowData = getRowData(this);
                        let totalQuantity = rowData.quantity + 1 || 0;

                        if (available_qty < totalQuantity) {
                            Swal.fire({
                                title: "Sorry!",
                                text: 'Not Available Stock.',
                                icon: "error"
                            });
                            return false;
                        }

                        let totalDiscount = discountAmount * totalQuantity;
                        let totalAmount = final_sale_price * totalQuantity;

                        $(this).find('.quantity').val(totalQuantity);
                        $(this).find('td').eq(3).val(totalDiscount.toFixed(4));
                        $(this).find('td').eq(5).text(totalAmount.toFixed(4));

                    }
                }

            });


            // Add new row if product is not already in the cart
            if (!isAlreadyInCart) {
                var quantity = 1;

                var total_amount = quantity * sale_price;
                var newRow = `
                <tr class="total-row">
                    <td class="d-grid g-2 align-items-center">
                        <input type='hidden' class='product_id' value='${product_id}' />
                        <div>${product_name}</div>
                        <div><strong></strong></div>
                        <div><strong>In Stock</strong>: <span class='available_qty'>${available_qty}</span></div>
                    </td>
                    <td><input type="number" step="any" class='form-control quantity' value='${quantity}' name="quantity" /></td>
                    <td><input class='form-control' value='${final_sale_price}' name="sale_price" /></td>
                    <td><input class='form-control discount_amount' value=' ${discountAmount}' name="discount_amount" /></td>
                    <td class='d-none'>0</td>
                    <td>${total_amount.toFixed(4)}</td>
                    <td>
                        <a style="line-height:15px!important;background:#f00;"
                        onclick="pur_table_remove($(this).closest('tr').index());"
                        class="btn btn-danger btn-sm text-white">Remove</a>
                    </td>
                </tr>`;
                $('#pur_item_table tbody').append(newRow);
            }
            calculateTotals();
            $('.barcode_search').val('');
            $(".barcode_search").focus();

        }

        function locationreload(event) {
            event.preventDefault();
            window.location.reload(true);
        }
    </script>

    <script>
        $(".bill_create").click(function(e) {
            e.preventDefault();

            var staff_id = $("[name=staff_id] :selected").val();
            var area_id = $("[name=area_id] :selected").val();
            var sale_id = $("[name=sale_id]").val();
            var grand_total = parseFloat($("#total_amount").text());
            var remarks = $("[name=remarks]").val();
            var sale_date = $("[name=sale_date]").val();
            var invoice = $("[name=invoice]").val();
            var discount_amount = $("[name=discount_amount]").val();
            var campaign_discount = parseFloat($("#campaign_discount").val() || 0);
            var collection_method = $("[name=collection_method] :selected").val();
            var collection_amount = $("[name=collection_amount]").val();
            var due_amount = $("[name=due_amount]").val();
            var status = $("[name=status] :selected").val();

            if (grand_total == undefined || grand_total == null || grand_total == NaN || grand_total == 0) {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Add Proudct In Cart First.',
                    icon: "error"
                });
                return false;
            }

            if (status == "") {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Select Status.',
                    icon: "error"
                });
                return false;
            }

            if (invoice == "") {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Input Invoice First.',
                    icon: "error"
                });
                return false;
            }
            if (sale_date == "") {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Select Date First.',
                    icon: "error"
                });
                return false;
            }
            if (staff_id == "") {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Select Staff First.',
                    icon: "error"
                });
                return false;
            }
            if (area_id == "") {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Select Area First.',
                    icon: "error"
                });
                return false;
            }

            if (collection_amount > 0) {
                if (collection_method == "") {
                    Swal.fire({
                        title: "Sorry!",
                        text: 'Select Collection Method First.',
                        icon: "error"
                    });
                    return false;
                }
            }

            if (due_amount != 0 && status == 1) {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Due amount not 0.',
                    icon: "error"
                });
                return false;
            }

            var total_row = $('#pur_item_table tbody tr').length; // Update the selector to target tbody rows
            var arr = [];
            for (var i = 0; i < total_row; i++) {
                var row = $('#pur_item_table tbody tr:eq(' + i + ')'); // Update the selector to target tbody rows
                var val_arr = [];
                var productId = row.find('.product_id').eq(0).val();
                var productPrice = parseFloat(row.find('input[name="sale_price"]').val()) || 0;
                var boxquantity = parseFloat(row.find('td:eq(10) .return_box_qty').val()) || 0;
                var quantity = parseFloat(row.find('td:eq(11) .return_single_qty').val()) || 0;
                var freequantity = parseFloat(row.find('td:eq(13) .return_free_qty').val()) || 0;
                var damagerate = parseFloat(row.find('td:eq(14) .damage_price').val()) || 0;
                var damageqty = parseFloat(row.find('td:eq(15) .damage_qty').val()) || 0;

                val_arr.push(productId, productPrice, boxquantity, quantity, freequantity, damagerate, damageqty);
                arr.push(val_arr);
            }

            var json = JSON.stringify(arr);

            var due = [];
            $('.staff').each(function() {
                val_due = [];
                var dueStaffId = $(this).find('.due_staff_id').val();
                var staffDueAmount = parseFloat($(this).find('.staff_due_amounts').val()) || 0;

                if (dueStaffId && staffDueAmount > 0) {
                    val_due.push(dueStaffId, staffDueAmount);
                    due.push(val_due);
                }
            });
            var due_list = JSON.stringify(due);

            var customer_due = [];
            $('.customer').each(function() {
                val_due = [];
                var dueStaffId = $(this).find('.due_customer_id').val();
                var staffDueAmount = parseFloat($(this).find('.customer_due_amounts').val()) || 0;

                if (dueStaffId && staffDueAmount > 0) {
                    val_due.push(dueStaffId, staffDueAmount);
                    customer_due.push(val_due);
                }
            });
            var customer_due_list = JSON.stringify(customer_due);

            var expenses = [];
            $('.expense').each(function() {
                val_due = [];
                var dueStaffId = $(this).find('.expense_id').val();
                var staffDueAmount = parseFloat($(this).find('.expense_amounts').val()) || 0;

                if (dueStaffId && staffDueAmount > 0) {
                    val_due.push(dueStaffId, staffDueAmount);
                    expenses.push(val_due);
                }
            });
            var expense_list = JSON.stringify(expenses);

            if (arr.length == 0) {
                Swal.fire({
                    title: "Sorry!",
                    text: 'Select Product.',
                    type: "error"
                });
                return false;
            }


            $(".bill_create").prop("disabled", true);
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                'url': "<?php echo e(route('sale.finalstore')); ?>",
                'type': 'post',
                'dataType': 'json',
                data: {
                    sale_id: sale_id,
                    staff_id: staff_id,
                    area_id: area_id,
                    invoice: invoice,
                    grand_total: grand_total,
                    invoice_product: json,
                    due_list: due_list,
                    expense_list: expense_list,
                    customer_due_list: customer_due_list,
                    remarks: remarks,
                    sale_date: sale_date,
                    collection_amount: collection_amount,
                    collection_method: collection_method,
                    discount_amount: discount_amount,
                    campaign_discount: campaign_discount,
                    status: status,
                },
                success: function(data) {
                    $(".bill_create").prop("disabled", false);

                    if (data.status == "success") {
                        Swal.fire({
                            position: "top-end",
                            icon: "success",
                            title: `${data.message}`,
                            showConfirmButton: false,
                            timer: 2999
                        });

                        setTimeout(() => {
                            if (status == 1) {
                                var redirect_link = "<?php echo e(URL::to('sale')); ?>";
                                location.href = redirect_link;
                            }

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
        $("#showroom").select2({
            placeholder: "Select Showroom",
        });
        $("#customer").select2({
            placeholder: "Select Customer",
        });
        $("#brand").select2({
            placeholder: "Select Brand",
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
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/sale/final.blade.php ENDPATH**/ ?>