<!DOCTYPE HTML>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <title><?php echo $__env->yieldContent('title', 'Print Report'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', Arial, sans-serif;
            font-size: 14px;
            line-height: 1.4;
            color: #333;
            background: #fff;
        }

        .print-container {
            margin: 0;
            padding: 10px;
            background: white;
        }

        /* Header Section */
        .print-header {
            display: flex;
            align-items: flex-start;
            margin-bottom: 10px;
        }

        .logo-section {
            flex: 0 0 auto;
            margin-right: 15px;
        }

        .logo {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .company-info {
            flex: 1;
            text-align: right;
        }

        .company-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 2px;
            line-height: 1.2;
        }

        .company-contact {
            font-size: 11px;
            margin-bottom: 1px;
        }

        .report-title-section {
            text-align: center;
            margin: 10px 0;
        }

        .report-title {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* Filter Section */
        .filter-section {
            padding: 5px;
            margin-bottom: 10px;
        }

        .filter-title {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 8px;
        }

        .filter-item {
            font-size: 11px;
        }

        .filter-label {
            font-weight: normal;
        }

        .filter-value {
            font-weight: bold;
        }

        /* Table Styles */
        .table-container {
            margin-bottom: 10px;
        }

        .print-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            border: 1px solid #000000;
        }

        .print-table th {
            font-weight: bold;
            padding: 4px;
            text-align: left;
            border: 1px solid #000000;
            font-size: 10px;
        }

        .print-table td {
            padding: 6px;
            border: 1px solid #000000;
            font-size: 14px;
        }

        /* Footer */
        .print-table tfoot td {
            border: 1px solid #000000;
            padding: 4px;
            font-weight: bold;
        }

        /* Text Alignment */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }

        /* Font Weights */
        .font-bold { font-weight: bold; }

        /* Utility Classes */
        .capitalize { text-transform: capitalize; }
        .uppercase { text-transform: uppercase; }

        /* Print Specific Styles */
        .print-footer {
            position: fixed;
            bottom: 10px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
        }

        @media  print {
            body {
                margin: 0;
                padding: 0;
            }

            .print-container {
                margin: 0;
                padding: 5px;
            }

            .print-header {
                margin-bottom: 5px;
                padding-bottom: 3px;
            }

            .print-footer {
                position: fixed;
                bottom: 5px;
                left: 0;
                right: 0;
                text-align: center;
                font-size: 8px;
            }

            .filter-section {
                background: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .print-table th {
                background: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .print-table tfoot {
                background: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            /* Page break controls */
            .page-break-before {
                page-break-before: always;
            }

            .page-break-after {
                page-break-after: always;
            }

            .no-page-break {
                page-break-inside: avoid;
            }

            .print-table {
                page-break-inside: auto;
            }

            .print-table tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            .print-table thead {
                display: table-header-group;
            }

            .print-table tfoot {
                display: table-footer-group;
            }
        }

        /* Responsive adjustments */
        @media  screen and (max-width: 768px) {
            .print-header {
                flex-direction: column;
                text-align: center;
            }

            .logo-section {
                margin-right: 0;
                margin-bottom: 15px;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .print-table {
                font-size: 12px;
            }

            .print-table th,
            .print-table td {
                padding: 8px 6px;
            }
        }
    </style>
    <?php echo $__env->yieldContent('additional_styles'); ?>
</head>
<body>
    <div class="print-container">
        <!-- Header Section -->
        <div class="print-header">
            <div class="logo-section">
                <?php if(isset($setting) && $setting->logo): ?>
                    <img src="<?php echo e(asset('public/images/' . $setting->logo)); ?>" alt="Company Logo" class="logo">
                <?php else: ?>
                    <div class="logo" style="display: flex; align-items: center; justify-content: center; background: #f3f4f6; color: #9ca3af; font-size: 12px;">
                        LOGO
                    </div>
                <?php endif; ?>
            </div>
            <div class="company-info">
                <div class="company-name"><?php echo e($setting->company_name ?? 'Company Name'); ?></div>
                <?php if(isset($setting)): ?>
                    <?php if($setting->address): ?>
                        <div class="company-contact"><?php echo e($setting->address); ?></div>
                    <?php endif; ?>
                    <?php if($setting->mobile): ?>
                        <div class="company-contact">Phone: <?php echo e($setting->mobile); ?></div>
                    <?php endif; ?>
                    <?php if($setting->email): ?>
                        <div class="company-contact">Email: <?php echo e($setting->email); ?></div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Report Title -->
        <div class="report-title-section">
            <div class="report-title"><?php echo $__env->yieldContent('report_title', 'Report'); ?></div>
            <?php if(View::hasSection('report_subtitle')): ?>
                <div class="report-subtitle"><?php echo $__env->yieldContent('report_subtitle'); ?></div>
            <?php endif; ?>
        </div>

        <!-- Filter Section -->
        <?php if(View::hasSection('filters')): ?>
            <div class="filter-section no-page-break">
                <div class="filter-title">Report Filters</div>
                <div class="filter-grid">
                    <?php echo $__env->yieldContent('filters'); ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Main Content -->
        <?php echo $__env->yieldContent('content'); ?>

        <!-- Print Footer -->
        <div class="print-footer" style="margin-top: 20px; text-align: center; font-size: 10px;">
            <div>Generated on: <?php echo e(date('F d, Y \a\t h:i A')); ?></div>
            <?php if(Auth::check()): ?>
                <div>Generated by: <?php echo e(Auth::user()->name); ?></div>
            <?php endif; ?>
        </div>
    </div>

    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH E:\laragon\www\msparents\resources\views/layouts/print_layout.blade.php ENDPATH**/ ?>