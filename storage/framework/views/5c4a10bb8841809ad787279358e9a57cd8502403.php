
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page heading-->

    <div>

        <style>
            /* Modern Dashboard Styles */
            .card {
                border: none;
                border-radius: 15px;
                box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
                margin-bottom: 20px;
            }

            .card:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            }

            .card-body {
                padding: 1.5rem !important;
            }

            .d-icons {
                width: 60px;
                height: 60px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 24px;
                color: white;
                margin-right: 15px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
                box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            }

            .d-content h6 {
                color: #6c757d;
                font-weight: 500;
                font-size: 0.9rem;
            }

            .d-content .h3 {
                color: #2c3e50;
                font-weight: bold;
                font-size: 1.8rem;
            }

            /* Vibrant Section Headers */
            .dbhr {
                background: linear-gradient(135deg, #ff6b6b 0%, #4ecdc4 50%, #45b7d1 100%);
                color: white;
                padding: 15px 25px;
                border-radius: 15px;
                margin: 15px 0 15px 0;
                box-shadow: 0 8px 30px rgba(255, 107, 107, 0.3);
                position: relative;
                overflow: hidden;
            }

            .dbhr::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
                transition: left 0.5s;
            }

            .dbhr:hover::before {
                left: 100%;
            }

            /* Different colors for different sections */
            .dbhr:nth-of-type(1) {
                background: linear-gradient(135deg, #ff6b6b 0%, #ffa500 100%);
                box-shadow: 0 8px 30px rgba(255, 107, 107, 0.3);
            }

            .dbhr:nth-of-type(2) {
                background: linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%);
                box-shadow: 0 8px 30px rgba(78, 205, 196, 0.3);
            }

            .dbhr:nth-of-type(3) {
                background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
                box-shadow: 0 8px 30px rgba(116, 185, 255, 0.3);
            }

            .dbhr:nth-of-type(4) {
                background: linear-gradient(135deg, #fd79a8 0%, #e84393 100%);
                box-shadow: 0 8px 30px rgba(253, 121, 168, 0.3);
            }

            .dbhr:nth-of-type(5) {
                background: linear-gradient(135deg, #00b894 0%, #55a3ff 100%);
                box-shadow: 0 8px 30px rgba(0, 184, 148, 0.3);
            }

            .dbhr:nth-of-type(6) {
                background: linear-gradient(135deg, #fdcb6e 0%, #e17055 100%);
                box-shadow: 0 8px 30px rgba(253, 203, 110, 0.3);
            }

            .dbhr h4 {
                color: white !important;
                margin-bottom: 0px;
                font-weight: 600;
                font-size: 1.1rem;
            }

            .dbhr span {
                display: none;
            }

            /* Vibrant Card Color Variations - More Colorful! */
            .card:nth-child(8n+1) .d-icons {
                background: linear-gradient(135deg, #ff6b6b 0%, #ffa500 100%) !important;
                box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4) !important;
            }

            .card:nth-child(8n+2) .d-icons {
                background: linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%) !important;
                box-shadow: 0 8px 25px rgba(78, 205, 196, 0.4) !important;
            }

            .card:nth-child(8n+3) .d-icons {
                background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%) !important;
                box-shadow: 0 8px 25px rgba(168, 237, 234, 0.4) !important;
            }

            .card:nth-child(8n+4) .d-icons {
                background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%) !important;
                box-shadow: 0 8px 25px rgba(252, 182, 159, 0.4) !important;
            }

            .card:nth-child(8n+5) .d-icons {
                background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%) !important;
                box-shadow: 0 8px 25px rgba(116, 185, 255, 0.4) !important;
            }

            .card:nth-child(8n+6) .d-icons {
                background: linear-gradient(135deg, #fd79a8 0%, #e84393 100%) !important;
                box-shadow: 0 8px 25px rgba(253, 121, 168, 0.4) !important;
            }

            .card:nth-child(8n+7) .d-icons {
                background: linear-gradient(135deg, #00b894 0%, #55a3ff 100%) !important;
                box-shadow: 0 8px 25px rgba(0, 184, 148, 0.4) !important;
            }

            .card:nth-child(8n+8) .d-icons {
                background: linear-gradient(135deg, #fdcb6e 0%, #e17055 100%) !important;
                box-shadow: 0 8px 25px rgba(253, 203, 110, 0.4) !important;
            }

            /* Colorful Card Backgrounds with subtle gradients */
            .card:nth-child(8n+1) {
                background: linear-gradient(135deg, rgba(255, 107, 107, 0.05) 0%, rgba(255, 165, 0, 0.05) 100%);
                border-left: 4px solid #ff6b6b;
            }

            .card:nth-child(8n+2) {
                background: linear-gradient(135deg, rgba(78, 205, 196, 0.05) 0%, rgba(68, 160, 141, 0.05) 100%);
                border-left: 4px solid #4ecdc4;
            }

            .card:nth-child(8n+3) {
                background: linear-gradient(135deg, rgba(168, 237, 234, 0.05) 0%, rgba(254, 214, 227, 0.05) 100%);
                border-left: 4px solid #a8edea;
            }

            .card:nth-child(8n+4) {
                background: linear-gradient(135deg, rgba(255, 236, 210, 0.05) 0%, rgba(252, 182, 159, 0.05) 100%);
                border-left: 4px solid #fcb69f;
            }

            .card:nth-child(8n+5) {
                background: linear-gradient(135deg, rgba(116, 185, 255, 0.05) 0%, rgba(9, 132, 227, 0.05) 100%);
                border-left: 4px solid #74b9ff;
            }

            .card:nth-child(8n+6) {
                background: linear-gradient(135deg, rgba(253, 121, 168, 0.05) 0%, rgba(232, 67, 147, 0.05) 100%);
                border-left: 4px solid #fd79a8;
            }

            .card:nth-child(8n+7) {
                background: linear-gradient(135deg, rgba(0, 184, 148, 0.05) 0%, rgba(85, 163, 255, 0.05) 100%);
                border-left: 4px solid #00b894;
            }

            .card:nth-child(8n+8) {
                background: linear-gradient(135deg, rgba(253, 203, 110, 0.05) 0%, rgba(225, 112, 85, 0.05) 100%);
                border-left: 4px solid #fdcb6e;
            }

            /* Colorful Chart Cards */
            .card-fullheight {
                background: linear-gradient(135deg, #ffffff 0%, #f8f9ff 100%);
                border: none;
                border-radius: 20px;
                box-shadow: 0 10px 35px rgba(0, 0, 0, 0.1);
                margin-bottom: 25px;
                position: relative;
                overflow: hidden;
            }

            .card-fullheight::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 4px;
                background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #74b9ff, #fd79a8);
            }

            .card-fullheight:nth-child(odd)::before {
                background: linear-gradient(90deg, #00b894, #fdcb6e, #e17055, #a29bfe);
            }

            .card-fullheight .card-body {
                padding: 25px;
            }

            .box-title {
                background: linear-gradient(135deg, #667eea, #764ba2);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                font-weight: 700;
                margin-bottom: 20px;
                font-size: 1.2rem;
            }

            /* Colorful Media List for Best Sellers */
            .media-list-divider .media {
                padding: 15px 0;
                border-bottom: 1px solid #f8f9fa;
                transition: all 0.3s ease;
                position: relative;
            }

            .media-list-divider .media::before {
                content: '';
                position: absolute;
                left: 0;
                top: 50%;
                transform: translateY(-50%);
                width: 4px;
                height: 0;
                background: linear-gradient(135deg, #ff6b6b, #4ecdc4);
                border-radius: 2px;
                transition: height 0.3s ease;
            }

            .media-list-divider .media:hover {
                background: linear-gradient(135deg, rgba(255, 107, 107, 0.05), rgba(78, 205, 196, 0.05));
                border-radius: 12px;
                padding-left: 20px;
                padding-right: 15px;
                transform: translateX(5px);
            }

            .media-list-divider .media:hover::before {
                height: 40px;
            }

            .media-list-divider .media:nth-child(odd):hover {
                background: linear-gradient(135deg, rgba(116, 185, 255, 0.05), rgba(253, 121, 168, 0.05));
            }

            .media-list-divider .media:nth-child(odd)::before {
                background: linear-gradient(135deg, #74b9ff, #fd79a8);
            }

            .media-list-divider .media:last-child {
                border-bottom: none;
            }

            .hover-link {
                background: linear-gradient(135deg, #667eea, #764ba2);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                text-decoration: none;
                font-weight: 600;
                transition: all 0.3s ease;
            }

            .hover-link:hover {
                background: linear-gradient(135deg, #ff6b6b, #4ecdc4);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                text-decoration: none;
                transform: scale(1.02);
            }

            /* Colorful Badge Points with Animation */
            .badge-point {
                width: 14px;
                height: 14px;
                border-radius: 50%;
                display: inline-block;
                position: relative;
                animation: pulse 2s infinite;
            }

            .badge-point::after {
                content: '';
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 8px;
                height: 8px;
                background: rgba(255, 255, 255, 0.8);
                border-radius: 50%;
            }

            .badge-primary {
                background: linear-gradient(135deg, #667eea, #764ba2);
                box-shadow: 0 2px 8px rgba(102, 126, 234, 0.4);
            }

            .badge-danger {
                background: linear-gradient(135deg, #ff6b6b, #ee5a6f);
                box-shadow: 0 2px 8px rgba(255, 107, 107, 0.4);
            }

            .badge-warning {
                background: linear-gradient(135deg, #fdcb6e, #e17055);
                box-shadow: 0 2px 8px rgba(253, 203, 110, 0.4);
            }

            @keyframes  pulse {
                0% {
                    box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.4);
                }

                70% {
                    box-shadow: 0 0 0 6px rgba(102, 126, 234, 0);
                }

                100% {
                    box-shadow: 0 0 0 0 rgba(102, 126, 234, 0);
                }
            }

            /* Colorful Table Styling */
            .table {
                border-radius: 15px;
                overflow: hidden;
                box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            }

            .table thead th {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border-bottom: none;
                color: white;
                font-weight: 600;
                position: relative;
            }

            .table thead th::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 0;
                right: 0;
                height: 2px;
                background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #74b9ff);
            }

            .table tbody tr {
                transition: all 0.3s ease;
            }

            .table tbody tr:hover {
                background: linear-gradient(135deg, rgba(102, 126, 234, 0.05), rgba(255, 107, 107, 0.05));
                transform: scale(1.01);
            }

            /* Low Stock Table - Remove Colors */
            #low-stock-data thead th {
                background: #f8f9fa !important;
                background-image: none !important;
                color: #495057 !important;
                border-bottom: 1px solid #dee2e6 !important;
            }

            #low-stock-data thead th::after {
                display: none !important;
            }

            #low-stock-data tbody tr:hover {
                background: #f8f9fa !important;
                background-image: none !important;
                transform: none !important;
            }

            #low-stock-data {
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1) !important;
            }

            /* Colorful Page Title Enhancement */
            .page-title {
                background: linear-gradient(135deg, #667eea, #764ba2, #ff6b6b);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                position: relative;
            }

            .page-title::after {
                content: '';
                position: absolute;
                bottom: -5px;
                left: 0;
                width: 60px;
                height: 3px;
                background: linear-gradient(90deg, #ff6b6b, #4ecdc4);
                border-radius: 2px;
            }

            /* Comprehensive Responsive Design */

            /* Extra Small Devices - Android Phones (up to 575px) */
            @media (max-width: 575.98px) {
                .page-heading {
                    padding: 15px 10px;
                }

                .page-title {
                    font-size: 1.5rem !important;
                }

                .page-breadcrumb p {
                    font-size: 0.8rem;
                }

                .d-content .h3 {
                    font-size: 1.3rem;
                }

                .d-content h6 {
                    font-size: 0.75rem;
                    line-height: 1.3;
                }

                .d-icons {
                    width: 45px;
                    height: 45px;
                    font-size: 18px;
                    margin-right: 10px;
                }

                .dbhr {
                    padding: 10px 15px;
                    margin: 15px 0 10px 0;
                }

                .dbhr h4 {
                    font-size: 0.95rem;
                }

                .card-body {
                    padding: 1rem 0.8rem !important;
                }

                .card {
                    margin-bottom: 15px;
                }

                .card-fullheight .card-body {
                    padding: 15px;
                }

                .box-title {
                    font-size: 1rem;
                    margin-bottom: 15px;
                }
            }

            /* Small Devices - Large Phones/Small Tablets (576px to 767px) */
            @media (min-width: 576px) and (max-width: 767.98px) {
                .page-title {
                    font-size: 1.8rem !important;
                }

                .d-content .h3 {
                    font-size: 1.4rem;
                }

                .d-content h6 {
                    font-size: 0.8rem;
                }

                .d-icons {
                    width: 50px;
                    height: 50px;
                    font-size: 20px;
                }

                .dbhr {
                    padding: 12px 18px;
                    margin: 20px 0 12px 0;
                }

                .card-body {
                    padding: 1.2rem !important;
                }

                .card-fullheight .card-body {
                    padding: 20px;
                }
            }

            /* Medium Devices - Tablets (768px to 991px) */
            @media (min-width: 768px) and (max-width: 991.98px) {
                .page-title {
                    font-size: 2rem !important;
                }

                .d-content .h3 {
                    font-size: 1.6rem;
                }

                .d-content h6 {
                    font-size: 0.85rem;
                }

                .d-icons {
                    width: 55px;
                    height: 55px;
                    font-size: 22px;
                }

                .dbhr {
                    padding: 14px 22px;
                    margin: 25px 0 15px 0;
                }

                .card-body {
                    padding: 1.3rem !important;
                }
            }

            /* Large Devices - Small Laptops/Monitors 13.5"-15.5" (992px to 1199px) */
            @media (min-width: 992px) and (max-width: 1199.98px) {
                .page-title {
                    font-size: 2.2rem !important;
                }

                .d-content .h3 {
                    font-size: 1.7rem;
                }

                .d-content h6 {
                    font-size: 0.9rem;
                }

                .d-icons {
                    width: 58px;
                    height: 58px;
                    font-size: 23px;
                }

                .dbhr {
                    padding: 15px 24px;
                    margin: 28px 0 18px 0;
                }

                .card-body {
                    padding: 1.4rem !important;
                }

                .card-fullheight .card-body {
                    padding: 22px;
                }

                .box-title {
                    font-size: 1.05rem;
                }
            }

            /* Extra Large Devices - Large Screens (1200px and up) */
            @media (min-width: 1200px) {
                .page-title {
                    font-size: 2.5rem !important;
                }

                .d-content .h3 {
                    font-size: 1.9rem;
                }

                .d-content h6 {
                    font-size: 0.95rem;
                }

                .d-icons {
                    width: 65px;
                    height: 65px;
                    font-size: 26px;
                }

                .dbhr {
                    padding: 18px 28px;
                    margin: 35px 0 22px 0;
                }

                .card-body {
                    padding: 1.6rem !important;
                }

                .card-fullheight .card-body {
                    padding: 30px;
                }

                .box-title {
                    font-size: 1.15rem;
                    margin-bottom: 25px;
                }
            }

            /* Ultra Wide Screens (1400px and up) */
            @media (min-width: 1400px) {
                .page-title {
                    font-size: 2.8rem !important;
                }

                .d-content .h3 {
                    font-size: 2.1rem;
                }

                .d-content h6 {
                    font-size: 1rem;
                }

                .d-icons {
                    width: 70px;
                    height: 70px;
                    font-size: 28px;
                }

                .dbhr {
                    padding: 20px 32px;
                    margin: 40px 0 25px 0;
                }

                .card-body {
                    padding: 1.8rem !important;
                }

                .card-fullheight .card-body {
                    padding: 35px;
                }
            }

            /* Landscape orientation for mobile devices */
            @media (max-height: 500px) and (orientation: landscape) {
                .dbhr {
                    margin: 10px 0 8px 0;
                    padding: 8px 15px;
                }

                .card {
                    margin-bottom: 10px;
                }

                .card-body {
                    padding: 0.8rem !important;
                }
            }

            /* High DPI displays optimization */
            @media (-webkit-min-device-pixel-ratio: 2),
            (min-resolution: 192dpi) {
                .card {
                    box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
                }

                .card:hover {
                    box-shadow: 0 6px 25px rgba(0, 0, 0, 0.12);
                }

                .d-icons {
                    box-shadow: 0 2px 10px rgba(102, 126, 234, 0.2);
                }
            }
        </style>



        <div class="row">

            <div class="col-12">
                <div class="page-heading" style="margin-bottom: 5px; padding-bottom: 5px;">
                    <div class="page-breadcrumb">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h1 class="page-title mb-1" style="color: #2c3e50; font-weight: 600;">Dashboard</h1>
                                <p class="text-muted mb-0">Welcome! View your complete business overview here</p>
                                <p class="mb-0">Today: <?php echo e(date('d M Y, l')); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- BEGIN: Page content-->
            </div>

            <div class="row">

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view bank balance')): ?>
                    <div class="col-12 col-md-12">
                        <div class="dbhr" style="margin-top: 5px; margin-bottom: 15px;">
                            <h4><i class="fa fa-bank"></i>Current Balance</h4>
                            <span>-----------------------------</span>
                        </div>
                    </div>

                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-money"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Cash Balance</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalCashInHand, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-university"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Bank Balance</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalBankBalance, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-mobile"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Mobile Bank Balance</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalMobileBank, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-calculator"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Balance</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalMobileBank + $totalBankBalance + $totalCashInHand, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view main dashboard')): ?>
                    <div class="col-12 col-md-12">
                        <div class="dbhr">
                            <h4><i class="fa fa-dashboard"></i> Dashboard Summery</h4>
                            <span>-----------------------------</span>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #FF5733!important;">
                                    <i class="fa fa-cubes"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Available Stock</h6>
                                    <div class="h3 mb-0 font-weight-normal"><?php echo e($availableStock ?? '0'); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #33FF57!important;">
                                    <i class="fa fa-shopping-cart"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Purchase Stock Value</h6>
                                    <div class="h3 mb-0 font-weight-normal"><?php echo e(number_format($purchaseStockValue, 2) ?? '0'); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #3357FF!important;">
                                    <i class="fa fa-line-chart"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Sale Stock Value</h6>
                                    <div class="h3 mb-0 font-weight-normal"><?php echo e(number_format($saleStockValue, 2)); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #FF33A6!important;">
                                    <i class="fa fa-exclamation-triangle"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Available Damage Stock</h6>
                                    <div class="h3 mb-0 font-weight-normal"><?php echo e(number_format($availableDamageStock, 2)); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #57FF33!important;">
                                    <i class="fa fa-warning"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Damage Stock Value <span
                                            style="font-size: 10px">(purchase price)</span></h6>
                                    <div class="h3 mb-0 font-weight-normal"><?php echo e(number_format($availableDamageStockValue, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #FF5733!important;">
                                    <i class="fa fa-users"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Customer Due</h6>
                                    <div class="h3 mb-0 font-weight-normal"><?php echo e(number_format($totalCustomerDue, 2)); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #FF5733!important;">
                                    <i class="fa fa-users"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Staff Due</h6>
                                    <div class="h3 mb-0 font-weight-normal"><?php echo e(number_format($totalStaffDue, 2)); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #FF5733!important;">
                                    <i class="fa fa-users"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Due</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format(($totalStaffDue ?? 0) + ($totalCustomerDue ?? 0), 2)); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #33FFBD!important;">
                                    <i class="fa fa-truck"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Supplier Due</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalSupplierDue, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-user-circle"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Staff Collection</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($todayStaffCollection, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 col-sm-6 col-lg-3 d-none">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-user-circle"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Staff Collection</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalStaffCollection, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-handshake-o"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Customer Collection</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($todayCustomerCollection, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 col-sm-6 col-lg-3 d-none">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-handshake-o"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Customer Collection</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalCustomerCollection, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-credit-card"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Expense</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($todayExpense, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>



                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view daily sale')): ?>
                    <div class="col-12 col-md-12">
                        <div class="dbhr">
                            <h4><i class="fa fa-calendar"></i> Daily Sale</h4>
                            <span>-----------------------------</span>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-calendar-check-o"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Daily Sale</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($todayTotalDailySale->today_total ?? 0, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-calendar-check-o"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Sale Return</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($todayTotalDailySale->total_main_return_amount ?? 0, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-calendar-check-o"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Damage Return</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($todayTotalDailySale->total_main_damage_amount ?? 0, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-calendar-check-o"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Sale Amount</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format(($todayTotalDailySale->total_sale_amount ?? 0) + ($todayTotalDailySale->total_campaign_discount ?? 0), 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-calendar-check-o"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Sale Discount</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($todayTotalDailySale->today_total_discount ?? 0, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-calendar-check-o"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Campaign Discount</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($todayTotalDailySale->total_campaign_discount ?? 0, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-calendar-check-o"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Sale Expense</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($todayTotalDailySale->total_sale_expense ?? 0, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-calendar-check-o"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Sale Expense</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($todayTotalDailySale->total_sale_expense ?? 0, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-money"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Daily Sale Collection</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($todayTotalDailySale->total_collection_amount ?? 0, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-money"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Sale Staff Due</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($todayTotalDailySale->today_total_staff_due ?? 0, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-money"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Sale Customer Due</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($todayTotalDailySale->today_total_csutomer_due ?? 0, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-calendar-check-o"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Daily Sale</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalDailySale->today_total ?? 0, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-calendar-check-o"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Sale Return</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalDailySale->total_main_return_amount ?? 0, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-calendar-check-o"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Damage Return</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalDailySale->total_main_damage_amount ?? 0, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-calendar-check-o"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Sale Amount</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format(($totalDailySale->total_sale_amount ?? 0) + ($totalDailySale->total_campaign_discount ?? 0), 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-calendar-check-o"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Sale Discount</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalDailySale->today_total_discount ?? 0, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-calendar-check-o"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Campaign Discount</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalDailySale->total_campaign_discount ?? 0, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-calendar-check-o"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Sale Expense</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalDailySale->total_sale_expense ?? 0, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-calendar-check-o"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Sale Expense</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalDailySale->total_sale_expense ?? 0, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-money"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Daily Sale Collection</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalDailySale->total_collection_amount ?? 0, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-money"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Sale Staff Due</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalDailySale->today_total_staff_due ?? 0, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-money"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Sale Customer Due</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalDailySale->today_total_csutomer_due ?? 0, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view retail sale')): ?>
                    <div class="col-12 col-md-12">
                        <div class="dbhr">
                            <h4><i class="fa fa-shopping-bag"></i> Retail Sale</h4>
                            <span>-----------------------------</span>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-shopping-bag"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Retail Sale</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($todayRetaileSale->sale, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-shopping-bag"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Retail Sale Discount</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($todayRetaileSale->discount, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-shopping-bag"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Campaign Discount</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($todayRetaileSale->campaign_dis, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-usd"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Retail Sale Collection</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($todayRetaileSale->collection_amount, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-shopping-basket"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Retail Sale</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalRetailSale->sale, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-shopping-basket"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Retail Sale Discount</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalRetailSale->discount, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-shopping-basket"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Campaign Discount</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalRetailSale->campaign_dis, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-usd"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Retail Sale Collection</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalRetailSale->collection_amount, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>


                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view whole sale')): ?>
                    <div class="col-12 col-md-12">
                        <div class="dbhr">
                            <h4><i class="fa fa-industry"></i> Whole Sale</h4>
                            <span>-----------------------------</span>
                        </div>
                    </div>

                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-cube"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Whole Sale</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($todayWholeSale->sale, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-cube"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Whole Sale Discount</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($todayWholeSale->discount, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-cube"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Campaign Discount </h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($todayWholeSale->campaign_dis, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-cube"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Whole Sale Collection</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($todayWholeSale->collection_amount, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-cubes"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Whole Sale</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalWholeSale->sale, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-cubes"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Whole Sale Discount</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalWholeSale->discount, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-cubes"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Campaign Discount</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalWholeSale->campaign_dis, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #8C33FF!important;">
                                    <i class="fa fa-cubes"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Whole Sale COllection</h6>
                                    <div class="h3 mb-0 font-weight-normal">
                                        <?php echo e(number_format($totalWholeSale->collection_amount, 2)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>


                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view main dashboard')): ?>
                    <?php

                        $all_company = \App\Models\Company::get();

                        // dd($stocks);
                        $today_dates = date('Y-m-d');
                        $start_month_date = date('Y-m-01');
                        $end_month_date = date('Y-m-t');
                    ?>


                    <?php $__currentLoopData = $all_company; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $main_company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php

                            $company_id = $main_company->id;

                            $daily_sale = \App\Models\Sale::where('sale_date', $today_dates)
                                ->whereHas('sale_product', function ($qb) use ($company_id) {
                                    $qb->where('company_id', $company_id);
                                })
                                ->selectRaw(
                                    '
        COALESCE(SUM(total_amount + campaign_discount + total_return_amount), 0) as sale,
        COALESCE(SUM(total_discount), 0) as discount,
        COALESCE(SUM(campaign_discount), 0) as campaign_dis,
        COALESCE(SUM(collection_amount), 0) as collection_amount,
        COALESCE(SUM(total_damage_amount), 0) as damage
    ',
                                )
                                ->first();
                            $monthly_daily_sale = \App\Models\Sale::whereBetween('sale_date', [
                                $start_month_date,
                                $end_month_date,
                            ])
                                ->whereHas('sale_product', function ($qb) use ($company_id) {
                                    $qb->where('company_id', $company_id);
                                })
                                ->selectRaw(
                                    '
        COALESCE(SUM(total_amount + campaign_discount), 0) as sale,
        COALESCE(SUM(total_discount), 0) as discount,
        COALESCE(SUM(campaign_discount), 0) as campaign_dis,
        COALESCE(SUM(collection_amount), 0) as collection_amount,
        COALESCE(SUM(total_damage_amount), 0) as damage
    ',
                                )
                                ->first();

                            $todayRetaileSale = \App\Models\LocalSale::whereDate('sale_date', $today_dates)
                                ->whereHas('localSaleProduct.product', function ($qb) use ($company_id) {
                                    $qb->where('company_id', $company_id);
                                })
                                ->selectRaw(
                                    '
        COALESCE(SUM(total_amount), 0) as sale,
        COALESCE(SUM(total_discount), 0) as discount,
        COALESCE(SUM(campaign_dis), 0) as campaign_dis,
        COALESCE(SUM(collection_amount), 0) as collection_amount
    ',
                                )
                                ->first();
                            $monthlyRetaileSale = \App\Models\LocalSale::whereBetween('sale_date', [
                                $start_month_date,
                                $end_month_date,
                            ])
                                ->whereHas('localSaleProduct.product', function ($qb) use ($company_id) {
                                    $qb->where('company_id', $company_id);
                                })
                                ->selectRaw(
                                    '
        COALESCE(SUM(total_amount), 0) as sale,
        COALESCE(SUM(total_discount), 0) as discount,
        COALESCE(SUM(campaign_dis), 0) as campaign_dis,
        COALESCE(SUM(collection_amount), 0) as collection_amount
    ',
                                )
                                ->first();

                            $company_total_stock = \App\Models\Stock::whereHas('product', function ($qb) use (
                                $company_id,
                            ) {
                                $qb->where('company_id', $company_id);
                            })->sum('available_stock');
                            $company_total_stock_value = \App\Models\Stock::whereHas('product', function ($qb) use (
                                $company_id,
                            ) {
                                $qb->where('company_id', $company_id);
                            })->sum(DB::raw('stocks.available_stock * stocks.purchase_price'));
                            // $company_total_stock_value = DB::table('stocks')
                            //     ->join('products', 'stocks.product_id', '=', 'products.id')
                            //     ->where('products.company_id', $company_id)
                            //     ->sum(DB::raw('stocks.available_stock * stocks.purchase_price'));

                            $availableDamageStock = \App\Models\DamageStock::whereHas('product', function ($qb) use (
                                $company_id,
                            ) {
                                $qb->where('company_id', $company_id);
                            })->sum('available_quantity');

                            $availableDamageStockValue = DB::table('damage_stocks')
                                ->join('products', 'damage_stocks.product_id', '=', 'products.id')
                                ->where('products.company_id', $company_id)
                                ->sum(DB::raw('products.purchase_price * damage_stocks.available_quantity'));

                        ?>



                        <div class="col-md-12">
                            <h3 class="text-primary"><?php echo e($main_company->company_name ?? ''); ?></h3>
                        </div>

                        <div class="row col-12">
                            <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                                <div class="card">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="d-icons" style="background-color: #8C33FF!important;">
                                            <i class="fa fa-usd"></i>
                                        </div>
                                        <div class="d-content">
                                            <h6 class="mb-2 font-14 font-weight-bold">Current Stock</h6>
                                            <h6 class="mb-2 font-14 text-muted font-weight-normal">
                                                <?php echo e(number_format($company_total_stock_value, 2)); ?>TK</h6>
                                            <div class="h3 mb-0 font-weight-normal">
                                                <?php echo e(number_format($company_total_stock, 2) ?? '0'); ?> Qty
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-sm-6 col-lg-3 d-none">
                                <div class="card">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="d-icons" style="background-color: #8C33FF!important;">
                                            <i class="fa fa-usd"></i>
                                        </div>
                                        <div class="d-content">
                                            <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Sale</h6>
                                            <div class="h3 mb-0 font-weight-normal">
                                                <?php echo e(number_format(0, 2)); ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="col-12 col-md-3 col-sm-6 col-lg-3 d-none">
                                <div class="card">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="d-icons" style="background-color: #8C33FF!important;">
                                            <i class="fa fa-usd"></i>
                                        </div>
                                        <div class="d-content">
                                            <h6 class="mb-2 font-14 text-muted font-weight-normal">Monthly Sale</h6>
                                            <div class="h3 mb-0 font-weight-normal">
                                                <?php echo e(number_format(0, 2)); ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-sm-6 col-lg-3 d-none">
                                <div class="card">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="d-icons" style="background-color: #8C33FF!important;">
                                            <i class="fa fa-usd"></i>
                                        </div>
                                        <div class="d-content">
                                            <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Sale</h6>
                                            <div class="h3 mb-0 font-weight-normal">
                                                <?php echo e(number_format(0, 2)); ?>

                                                <?php echo e(number_format(0, 2)); ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-sm-6 col-lg-3 d-none">
                                <div class="card">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="d-icons" style="background-color: #8C33FF!important;">
                                            <i class="fa fa-usd"></i>
                                        </div>
                                        <div class="d-content">
                                            <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Damage</h6>
                                            <div class="h3 mb-0 font-weight-normal">
                                                <?php echo e(number_format(0, 2)); ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-sm-6 col-lg-3 d-none">
                                <div class="card">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="d-icons" style="background-color: #8C33FF!important;">
                                            <i class="fa fa-usd"></i>
                                        </div>
                                        <div class="d-content">
                                            <h6 class="mb-2 font-14 text-muted font-weight-normal">Total Damage</h6>
                                            <div class="h3 mb-0 font-weight-normal">
                                                <?php echo e(number_format(0, 2)); ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                                <div class="card">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="d-icons" style="background-color: #8C33FF!important;">
                                            <i class="fa fa-usd"></i>
                                        </div>
                                        <div class="d-content">
                                            <h6 class="mb-2 font-14 font-weight-bold">Damage Stock</h6>
                                            <h6 class="mb-2 font-14 text-muted font-weight-normal">
                                                <?php echo e(number_format($availableDamageStockValue ?? 0)); ?>Tk.</h6>
                                            <div class="h3 mb-0 font-weight-normal">
                                                <?php echo e(number_format($availableDamageStock, 2)); ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        

                        <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                            <div class="card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="d-icons" style="background-color: #8C33FF!important;">
                                        <i class="fa fa-shopping-bag"></i>
                                    </div>
                                    <div class="d-content">
                                        <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Daily Sale</h6>
                                        <div class="h3 mb-0 font-weight-normal">
                                            <?php echo e(number_format($daily_sale->sale, 2)); ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                            <div class="card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="d-icons" style="background-color: #8C33FF!important;">
                                        <i class="fa fa-shopping-bag"></i>
                                    </div>
                                    <div class="d-content">
                                        <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Daily Sale Discount</h6>
                                        <div class="h3 mb-0 font-weight-normal">
                                            <?php echo e(number_format($daily_sale->discount, 2)); ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                            <div class="card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="d-icons" style="background-color: #8C33FF!important;">
                                        <i class="fa fa-shopping-bag"></i>
                                    </div>
                                    <div class="d-content">
                                        <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Campaign Discount</h6>
                                        <div class="h3 mb-0 font-weight-normal">
                                            <?php echo e(number_format($daily_sale->campaign_dis, 2)); ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                            <div class="card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="d-icons" style="background-color: #8C33FF!important;">
                                        <i class="fa fa-usd"></i>
                                    </div>
                                    <div class="d-content">
                                        <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Daily Sale Collection
                                        </h6>
                                        <div class="h3 mb-0 font-weight-normal">
                                            <?php echo e(number_format($daily_sale->collection_amount, 2)); ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                            <div class="card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="d-icons" style="background-color: #8C33FF!important;">
                                        <i class="fa fa-shopping-basket"></i>
                                    </div>
                                    <div class="d-content">
                                        <h6 class="mb-2 font-14 text-muted font-weight-normal">Monthly Daily Sale</h6>
                                        <div class="h3 mb-0 font-weight-normal">
                                            <?php echo e(number_format($monthly_daily_sale->sale, 2)); ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                            <div class="card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="d-icons" style="background-color: #8C33FF!important;">
                                        <i class="fa fa-shopping-basket"></i>
                                    </div>
                                    <div class="d-content">
                                        <h6 class="mb-2 font-14 text-muted font-weight-normal">Monthly Daily Sale Discount
                                        </h6>
                                        <div class="h3 mb-0 font-weight-normal">
                                            <?php echo e(number_format($monthly_daily_sale->discount, 2)); ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                            <div class="card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="d-icons" style="background-color: #8C33FF!important;">
                                        <i class="fa fa-shopping-basket"></i>
                                    </div>
                                    <div class="d-content">
                                        <h6 class="mb-2 font-14 text-muted font-weight-normal">Monthly Campaign Discount</h6>
                                        <div class="h3 mb-0 font-weight-normal">
                                            <?php echo e(number_format($monthly_daily_sale->campaign_dis, 2)); ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                            <div class="card">
                                <div class="card-body d-flex align-items-center">
                                    <div class="d-icons" style="background-color: #8C33FF!important;">
                                        <i class="fa fa-usd"></i>
                                    </div>
                                    <div class="d-content">
                                        <h6 class="mb-2 font-14 text-muted font-weight-normal">Monthly Daily Sale Collection
                                        </h6>
                                        <div class="h3 mb-0 font-weight-normal">
                                            <?php echo e(number_format($monthly_daily_sale->collection_amount, 2)); ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view retail sale')): ?>
                            <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                                <div class="card">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="d-icons" style="background-color: #8C33FF!important;">
                                            <i class="fa fa-shopping-bag"></i>
                                        </div>
                                        <div class="d-content">
                                            <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Retail Sale</h6>
                                            <div class="h3 mb-0 font-weight-normal">
                                                <?php echo e(number_format($todayRetaileSale->sale, 2)); ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                                <div class="card">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="d-icons" style="background-color: #8C33FF!important;">
                                            <i class="fa fa-shopping-bag"></i>
                                        </div>
                                        <div class="d-content">
                                            <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Retail Sale Discount</h6>
                                            <div class="h3 mb-0 font-weight-normal">
                                                <?php echo e(number_format($todayRetaileSale->discount, 2)); ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                                <div class="card">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="d-icons" style="background-color: #8C33FF!important;">
                                            <i class="fa fa-shopping-bag"></i>
                                        </div>
                                        <div class="d-content">
                                            <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Campaign Discount</h6>
                                            <div class="h3 mb-0 font-weight-normal">
                                                <?php echo e(number_format($todayRetaileSale->campaign_dis, 2)); ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                                <div class="card">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="d-icons" style="background-color: #8C33FF!important;">
                                            <i class="fa fa-usd"></i>
                                        </div>
                                        <div class="d-content">
                                            <h6 class="mb-2 font-14 text-muted font-weight-normal">Today Retail Sale Collection
                                            </h6>
                                            <div class="h3 mb-0 font-weight-normal">
                                                <?php echo e(number_format($todayRetaileSale->collection_amount, 2)); ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                                <div class="card">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="d-icons" style="background-color: #8C33FF!important;">
                                            <i class="fa fa-shopping-basket"></i>
                                        </div>
                                        <div class="d-content">
                                            <h6 class="mb-2 font-14 text-muted font-weight-normal">Monthly Retail Sale</h6>
                                            <div class="h3 mb-0 font-weight-normal">
                                                <?php echo e(number_format($monthlyRetaileSale->sale, 2)); ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                                <div class="card">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="d-icons" style="background-color: #8C33FF!important;">
                                            <i class="fa fa-shopping-basket"></i>
                                        </div>
                                        <div class="d-content">
                                            <h6 class="mb-2 font-14 text-muted font-weight-normal">Monthly Retail Sale Discount
                                            </h6>
                                            <div class="h3 mb-0 font-weight-normal">
                                                <?php echo e(number_format($monthlyRetaileSale->discount, 2)); ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                                <div class="card">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="d-icons" style="background-color: #8C33FF!important;">
                                            <i class="fa fa-shopping-basket"></i>
                                        </div>
                                        <div class="d-content">
                                            <h6 class="mb-2 font-14 text-muted font-weight-normal">Monthly Campaign Discount</h6>
                                            <div class="h3 mb-0 font-weight-normal">
                                                <?php echo e(number_format($monthlyRetaileSale->campaign_dis, 2)); ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>



                            <div class="col-12 col-md-3 col-sm-6 col-lg-3">
                                <div class="card">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="d-icons" style="background-color: #8C33FF!important;">
                                            <i class="fa fa-usd"></i>
                                        </div>
                                        <div class="d-content">
                                            <h6 class="mb-2 font-14 text-muted font-weight-normal">Monthly Retail Sale Collection
                                            </h6>
                                            <div class="h3 mb-0 font-weight-normal">
                                                <?php echo e(number_format($monthlyRetaileSale->collection_amount, 2)); ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <div class="col-12 col-md-3 col-sm-6 col-lg-3 d-none">
                        <div class="card">
                            <div class="card-body d-flex align-items-center">
                                <div class="d-icons" style="background-color: #FF3367!important;">
                                    <i class="fa fa-usd"></i>
                                </div>
                                <div class="d-content">
                                    <h6 class="mb-2 font-14 text-muted font-weight-normal">TODAY PROFIT</h6>
                                    <div class="h3 mb-0 font-weight-normal">

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

            </div>

        </div>


        <div class="row">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view daily sales data')): ?>
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card card-fullheight">
                        <div class="card-body">
                            <div id="chartContainer" style="height:350px;"></div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view monthly sale report')): ?>
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card card-fullheight">
                        <div class="card-body">
                            <h5 class="box-title">Monthly Sale Reports</h5>
                            <canvas id="bar_chart" style="max-height:250px;"></canvas>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view last 8 days sale')): ?>
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card card-fullheight">
                        <div class="card-body">
                            <h5 class="box-title">Last 8 Days Sale History</h5>
                            <canvas id="line_chart" style="max-height:250px;"></canvas>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view purchase history')): ?>
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card card-fullheight">
                        <div class="card-body">
                            <h5 class="box-title">Purhcase History</h5>
                            <canvas id="purhcase_history" style="max-height:250px;"></canvas>
                        </div>
                    </div>
                </div>
            <?php endif; ?>


            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view sale history')): ?>
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card card-fullheight">
                        <div class="card-body">
                            <h5 class="box-title">Sale History</h5>
                            <canvas id="transaction_history" style="max-height:250px;"></canvas>
                        </div>
                    </div>
                </div>
            <?php endif; ?>


        </div>


        <div class="row">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view best sellers')): ?>
                <div class="col-12 col-lg-8 col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-5">
                                <h5 class="box-title mb-0">Top Selling Products</h5>
                            </div>
                            <div class="media-list-divider">

                                <?php $__currentLoopData = $total_selling_product; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $products): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($products): ?>
                                        <?php
                                        $product = DB::table('products')->where('id', $products->product_id)->first();
                                        ?>
                                        <div class="media py-3">
                                            <div class="media-body d-flex">
                                                <div class="flex-grow-1">
                                                    <h5><a class="hover-link"
                                                            href="#"><?php echo e($product?->product_name); ?></a></h5>
                                                    <div class="h5 text-primary"><?php echo e(number_format($product?->sale_price, 2)); ?>

                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <div class="text-muted">
                                                        <?php echo e(number_format($products->total_sale_quantity)); ?> sales</div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>

                        </div>
                    </div>
                </div>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view market info')): ?>
                <div class="col-12 col-lg-4 col-md-4">
                    <div class="card card-fullheight">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-5">
                                <div>
                                    <h5 class="box-title mb-2">Market info</h5>
                                </div><a class="text-muted" href="#"><i class="ti-info-alt"></i></a>
                            </div>
                            <div class="mb-5"><canvas id="donut_chart_1" style="height: 220px"></canvas></div>
                            <div>
                                
                                <div class="flexbox mb-3">
                                    <div><span class="badge-point badge-primary rounded-0 mr-2"></span><span>In-Store
                                            Sales</span></div><span class="h6 mb-0 font-16">TK</span>
                                </div>
                                <div class="flexbox mb-2">
                                    <div><span class="badge-point badge-danger rounded-0 mr-2"></span><span>Sale Return
                                            Sales</span></div><span class="h6 mb-0 font-16"><?php echo e($total_online_sale); ?> TK</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </div>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view low stock')): ?>
            <div class="row">

                <div class="col-12">
                    <div class="card card-fullheight">
                        <div class="card-body">
                            <h5 class="box-title">Low Stock</h5>
                            <table class="table table-bordered w-100" id="low-stock-data">
                                <thead class="thead-light">
                                    <tr>
                                        <th>SL</th>
                                        <th>Product</th>
                                        
                                        <th>Purchase</th>
                                        <th>Quantity</th>
                                        <th>Sub Total</th>
                                        
                                    </tr>
                                </thead>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div><!-- END: Page content-->

    <div>

    </div><!-- END: Page content-->
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
    <script>
        var monthlyData = <?php echo json_encode($monthly_sales->pluck('monthly_total_sales'), 15, 512) ?>; // Pluck the sales data
        var monthlyProfit = <?php echo json_encode($monthly_sales->pluck('monthly_sale_profit'), 15, 512) ?>; // Pluck the sales data
        var months = <?php echo json_encode($monthly_sales->pluck('month_name'), 15, 512) ?>; // Pluck the month names
        var color = Chart.helpers.color;

        var config = {
            type: 'bar',
            data: {
                labels: months,
                datasets: [{
                        label: 'Dataset 1',
                        backgroundColor: color(theme_color('primary')).rgbString(),
                        data: monthlyData
                    },
                    {
                        label: 'Dataset 2',
                        backgroundColor: theme_color('light'),
                        data: monthlyProfit
                    }
                ],
            },
            options: {
                responsive: true,
            }
        };
        var ctx = document.getElementById("bar_chart").getContext("2d");
        new Chart(ctx, config);

        // Extract dates, regular sales, and online sales from the fetched data
        var MonthNames = <?php echo json_encode($monthNames, 15, 512) ?>; // Pluck the sales data
        var totalPurchaseAmount = <?php echo json_encode($purchaseAmounts, 15, 512) ?>; // Pluck the sales data
        var totalPurchaseReturn = <?php echo json_encode($returnAmounts, 15, 512) ?>; // Pluck the month names


        var configs = {
            type: 'bar',
            data: {
                labels: MonthNames,
                datasets: [{
                        label: 'Purchase',
                        backgroundColor: color(theme_color('primary')).rgbString(),
                        data: totalPurchaseReturn
                    },
                    {
                        label: 'Purchase Return + Delete',
                        backgroundColor: theme_color('light'),
                        data: totalPurchaseAmount
                    }
                ],
            },
            options: {
                responsive: true,
            }
        };
        var ctxs = document.getElementById("purhcase_history").getContext("2d");
        new Chart(ctxs, configs);
    </script>

    <script>
        $(function() {
            if ($('#donut_chart_1').length) {
                var ctx = document.getElementById("donut_chart_1").getContext("2d");
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ["In-Store Sales", 'Online Sales'],
                        datasets: [{
                            data: [0, <?php echo e($total_online_sale); ?>],
                            backgroundColor: [
                                theme_color('primary'),
                                theme_color('danger'),
                                color(theme_color('primary')).alpha(0.4).rgbString(),
                            ],
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        legend: {
                            display: false
                        },
                        cutoutPercentage: 65,
                    }
                });
            }
        });
    </script>

    <script>
        window.onload = function() {

            var dataPoints = [];

            var options = {
                animationEnabled: true,
                theme: "light2",
                title: {
                    text: "Daily Sales Data"
                },
                axisX: {
                    valueFormatString: "DD MMM YYYY",
                },
                axisY: {
                    title: "BD",
                    titleFontSize: 24
                },
                data: [{
                    type: "spline",
                    yValueFormatString: "#,###.##",
                    dataPoints: dataPoints
                }]
            };

            function addData(data) {
                for (var i = 0; i < data.length; i++) {
                    dataPoints.push({
                        x: new Date(data[i].date),
                        y: data[i].units
                    });
                }
                $("#chartContainer").CanvasJSChart(options);
            }

            $.getJSON("<?php echo e(route('sale.lasteightdaysales')); ?>", addData);

            function updateChart(salesData) {
                // Extract dates, regular sales, and online sales from the fetched data
                const labels = salesData.map(sale => sale.day_name);
                const regularSales = salesData.map(sale => sale.online_sales);
                // const onlineSales = salesData.map(sale => sale.online_sales);

                // Chart.js configuration
                var ctx = document.getElementById("line_chart").getContext("2d");
                var config = {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                                label: 'Regular Sale',
                                data: regularSales,
                                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                                borderColor: 'rgba(54, 162, 235, 1)',
                                fill: false,
                                borderDash: [5, 5],
                            },
                            // {
                            //     label: 'Online Sale',
                            //     data: onlineSales,
                            //     backgroundColor: 'rgba(255, 99, 132, 0.2)',
                            //     borderColor: 'rgba(255, 99, 132, 1)',
                            //     fill: false,
                            // }
                        ]
                    },
                    options: {
                        responsive: true,
                    }
                };
                new Chart(ctx, config);
            }

            $.getJSON("<?php echo e(route('sale.lasteightdayallsales')); ?>", updateChart);

            $.ajax({
                url: '<?php echo e(route('sale.last8dyassalesummery')); ?>', // Replace with your actual endpoint
                method: 'GET',
                success: function(data) {
                    // Process the data to prepare for the chart
                    var labels = data.map(item => item.day_name);
                    var regularSales = data.map(item => item.online_sales);
                    // var regularSales = data.map(item => item.online_sales);
                    var regularReturnSales = data.map(item => item.regular_return_sales);
                    // var onlineReturnSales = data.map(item => item.online_return_sales);
                    var regularDeleteSales = data.map(item => item.regular_delete_sales);
                    // var onlineDeleteSales = data.map(item => item.online_delete_sales);

                    // Now you can render the chart using the processed data
                    var ctx = document.getElementById("transaction_history").getContext("2d");
                    var config = {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                    label: 'Regular Sales',
                                    data: regularSales,
                                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                                    borderColor: 'rgba(54, 162, 235, 1)',
                                    fill: false,
                                },
                                // {
                                //     label: 'Online Sales',
                                //     data: onlineSales,
                                //     backgroundColor: 'rgba(255, 99, 132, 0.2)',
                                //     borderColor: 'rgba(255, 99, 132, 1)',
                                //     fill: false,
                                // },
                                {
                                    label: 'Regular Return Sales',
                                    data: regularReturnSales,
                                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                                    borderColor: 'rgba(75, 192, 192, 1)',
                                    fill: false,
                                },
                                // {
                                //     label: 'Online Return Sales',
                                //     data: onlineReturnSales,
                                //     backgroundColor: 'rgba(153, 102, 255, 0.2)',
                                //     borderColor: 'rgba(153, 102, 255, 1)',
                                //     fill: false,
                                // },
                                {
                                    label: 'Regular Delete Sales',
                                    data: regularDeleteSales,
                                    backgroundColor: 'rgba(255, 159, 64, 0.2)',
                                    borderColor: 'rgba(255, 159, 64, 1)',
                                    fill: false,
                                },
                                // {
                                //     label: 'Online Delete Sales',
                                //     data: onlineDeleteSales,
                                //     backgroundColor: 'rgba(255, 206, 86, 0.2)',
                                //     borderColor: 'rgba(255, 206, 86, 1)',
                                //     fill: false,
                                // },
                            ]
                        },
                        options: {
                            responsive: true,
                        }
                    };
                    new Chart(ctx, config);
                },
                error: function(error) {
                    console.error("Error fetching sales data", error);
                }
            });


        }
    </script>
    <script src="<?php echo e(URL::to('//cdn.canvasjs.com/jquery.canvasjs.min.js')); ?>"></script>

    <script>
        $('#low-stock-data').DataTable({
            processing: true,
            responsive: true,
            serverSide: true,
            destroy: true,
            ajax: {
                url: "<?php echo e(route('lowstock.data')); ?>",
                type: 'GET',
                cache: false,
                data: function(d) {


                }
            },
            columns: [{
                    data: 'id',
                    name: 'id'
                },
                {
                    data: 'product.product_name',
                    name: 'product.product_name'
                },
                // {
                //     data: 'serials',
                //     name: 'serials'
                // },
                {
                    data: 'purchase_price',
                    name: 'purchase_price'
                },
                {
                    data: 'available_stock',
                    name: 'available_stock'
                },
                {
                    data: 'total_value',
                    name: 'total_value'
                }
            ]
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/msparents/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>