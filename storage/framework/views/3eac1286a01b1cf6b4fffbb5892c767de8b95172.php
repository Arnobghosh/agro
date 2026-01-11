
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->

    <div>
        <!-- Customer Info Card -->
        <div class="info-card">
            <div class="row">
                <div class="col-md-3">
                    <div class="info-item">
                        <div class="info-label">Customer Name</div>
                        <div style="font-size: 18px;">
                            <?php echo e($customer_info->full_name ?? 'N/A'); ?> <br>
                            <?php echo e($customer_info->shop_name ?? 'N/A'); ?>

                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-item">
                        <div class="info-label">Mobile</div>
                        <div style="font-size: 18px;"><?php echo e($customer_info->mobile ?? 'N/A'); ?></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-item">
                        <div class="info-label">Address</div>
                        <div style="font-size: 16px;"><?php echo e($customer_info->address ?? 'N/A'); ?></div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="info-item">
                        <div class="info-label">Current Due</div>
                        <div style="font-size: 18px; font-weight: bold;">৳ <?php echo e(number_format($customer_info->due_amount ?? 0, 2)); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="summary-card debit">
                    <div>Total Debit</div>
                    <div class="summary-value" id="total-debit">৳ <?php echo e(number_format($customer_ledger->sum('debit'), 2)); ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="summary-card credit">
                    <div>Total Credit + Discount</div>
                    <div class="summary-value" id="total-credit">৳ <?php echo e(number_format($customer_ledger->sum('credit') + $customer_ledger->sum('discount'), 2)); ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="summary-card balance">
                    <div>Final Balance</div>
                    <div class="summary-value" id="final-balance">৳ <?php echo e(number_format($customer_ledger->last()->balance ?? 0, 2)); ?></div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="box-title mb-0">Customer Full Ledger</h5>
                <button type="button" class="btn btn-success btn-sm print-ledger" id="print-ledger">
                    <i class="fa fa-print"></i> Print
                </button>
            </div>
            <div class="card-body">
                <!-- Date Filter Section -->
                <div class="filter-section">
                    <form id="filter-form" class="row align-items-end">
                        <div class="col-md-4">
                            <label for="from_date"><strong>From Date</strong></label>
                            <input class="form-control datetimepicker_5" value="<?php echo e(date('d-m-Y')); ?>" type="text" id="from_date" name="from_date" placeholder="Select date">
                        </div>
                        <div class="col-md-4">
                            <label for="to_date"><strong>To Date</strong></label>
                            <input class="form-control datetimepicker_5" value="<?php echo e(date('d-m-Y')); ?>" type="text" id="to_date" name="to_date" placeholder="Select date">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-filter"></i> Filter
                            </button>
                            <button type="button" class="btn btn-secondary" id="reset-filter">
                                <i class="fa fa-refresh"></i> Reset
                            </button>
                        </div>
                    </form>

                </div>

                <?php echo $__env->make('components/alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div id="ledger-table-container">
                    <?php echo $__env->make('customer.ledger_table', ['customer_ledger' => $customer_ledger], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
            </div>
        </div>


    </div>
    <!-- END: Page content-->

<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-css'); ?>
    <link rel="stylesheet" href="<?php echo e(URL::to('admin/assets/css/ledger_page.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    $(document).ready(function() {
        // Initialize DataTable
        function initDataTable() {
            if ($.fn.DataTable.isDataTable('#dt-responsives')) {
                $('#dt-responsives').DataTable().destroy();
            }
            $('#dt-responsives').DataTable({
                "ordering": false,
                "pageLength": 50
            });
        }

        initDataTable();

        // Handle print button with date filter
        $('body').on('click', '.print-ledger', function(e) {
            e.preventDefault();
            e.stopPropagation();

            console.log('Print button clicked');

            const fromDate = $('#from_date').val();
            const toDate = $('#to_date').val();

            console.log('From Date:', fromDate);
            console.log('To Date:', toDate);

            let printUrl = '<?php echo e(route("customer.printledger", $customer_info->id)); ?>';
            console.log('Base URL:', printUrl);

            // Add date parameters if filters are applied
            if (fromDate && toDate) {
                // Build URL with query parameters
                const separator = printUrl.includes('?') ? '&' : '?';
                printUrl += separator + 'from_date=' + encodeURIComponent(fromDate) + '&to_date=' + encodeURIComponent(toDate);
                console.log('Printing with date filter');
            } else {
                console.log('Printing all records (no date filter)');
            }

            console.log('Final Print URL:', printUrl);

            // Open in new window/tab for printing
            const newWindow = window.open(printUrl, '_blank');

            if (!newWindow) {
                console.error('Popup blocked! Please allow popups for this site.');
                alert('Please allow popups to print the ledger.');
            } else {
                console.log('Print window opened successfully');
            }
        });

        // Handle filter form submission
        $('#filter-form').on('submit', function(e) {
            e.preventDefault();

            const fromDate = $('#from_date').val();
            const toDate = $('#to_date').val();

            if (!fromDate || !toDate) {
                alert('Please select both from and to dates');
                return;
            }

            // Show loading
            $('#ledger-table-container').html('<div class="text-center p-5"><i class="fa fa-spinner fa-spin fa-3x"></i><br><br>Loading...</div>');

            $.ajax({
                url: '<?php echo e(route("customer.show", $customer_info->id)); ?>',
                method: 'GET',
                data: {
                    from_date: fromDate,
                    to_date: toDate
                },
                success: function(response) {
                    if (response.success) {
                        $('#ledger-table-container').html(response.html);

                        updateSummary(response.ledger);
                        initDataTable();
                    }
                },
                error: function(xhr) {
                    alert('Error loading ledger data');
                    console.error(xhr);
                }
            });
        });

        // Handle reset button
        $('#reset-filter').on('click', function() {
            $('#from_date').val('');
            $('#to_date').val('');
            location.reload();
        });

        // Update summary cards
        function updateSummary(ledger) {
            let totalDebit = 0;
            let totalCredit = 0;
            let finalBalance = 0;

            ledger.forEach(function(item) {
                totalDebit += parseFloat(item.debit || 0);
                totalCredit += parseFloat(item.credit || 0) + parseFloat(item.discount || 0);
                finalBalance = item.balance;
            });

            $('#total-debit').text('৳ ' + number_format(totalDebit, 2));
            $('#total-credit').text('৳ ' + number_format(totalCredit, 2));
            $('#final-balance').text('৳ ' + number_format(finalBalance, 2));
        }

        // Number format helper
        function number_format(number, decimals) {
            return parseFloat(number).toLocaleString('en-US', {
                minimumFractionDigits: decimals,
                maximumFractionDigits: decimals
            });
        }
    });

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/customer/show.blade.php ENDPATH**/ ?>