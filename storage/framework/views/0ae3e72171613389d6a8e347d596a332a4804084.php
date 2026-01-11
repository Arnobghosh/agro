<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="keywords" content="admin template, angular admin template, bootstrap admin template, modern admin template, modern design admin template, dashboard template, responsive admin template, angular web app, crypto dashboard, bitcoin dashboard">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Admin | Dashboard</title>
    <!-- GLOBAL VENDORS-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" media="all">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
    <link href="<?php echo e(URL::to('admin/assets/vendors/feather-icons/feather.css')); ?>" rel="stylesheet" />
    <link href="<?php echo e(URL::to('admin/assets/vendors/themify-icons/themify-icons.css')); ?>" rel="stylesheet" />
    <link href="<?php echo e(URL::to('admin/assets/vendors/line-awesome/css/line-awesome.min.css')); ?>" rel="stylesheet" />
    <link href="<?php echo e(URL::to('admin/assets/vendors/perfect-scrollbar/css/perfect-scrollbar.css')); ?>" rel="stylesheet" /><!-- PAGE LEVEL VENDORS-->
    <link href="<?php echo e(URL::to('admin/assets/vendors/DataTables/datatables.min.css')); ?>" rel="stylesheet" />
    <link href="<?php echo e(URL::to('admin/assets/vendors/bootstrap-daterangepicker/daterangepicker.css')); ?>" rel="stylesheet" />
    <link href="<?php echo e(URL::to('admin/assets/vendors/bootstrap-datepicker/dist/css/bootstrap-datepicker3.min.css')); ?>" rel="stylesheet" />
    <link href="<?php echo e(URL::to('admin/assets/vendors/smalot-bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css')); ?>" rel="stylesheet" />
    <link href="<?php echo e(URL::to('admin/assets/vendors/jvectormap/jquery-jvectormap-2.0.3.css')); ?>" rel="stylesheet" /><!-- THEME STYLES-->
    <link href="<?php echo e(URL::to('admin/assets/vendors/animate.css/animate.min.css')); ?>" rel="stylesheet" /><!-- THEME STYLES-->
    <link href="<?php echo e(URL::to('admin/assets/vendors/select2/dist/css/select2.min.css')); ?>" rel="stylesheet" />
    <link href="<?php echo e(URL::to('admin/assets/vendors/multiselect/css/multi-select.css')); ?>" rel="stylesheet" /><!-- THEME STYLES-->
    <link href="<?php echo e(URL::to('admin/assets/vendors/select2/dist/css/select2.min.css')); ?>" rel="stylesheet" />
    <link href="<?php echo e(URL::to('admin/assets/css/app.min.css')); ?>" rel="stylesheet" /><!-- PAGE LEVEL STYLES-->
    <link rel="stylesheet" href="<?php echo e(URL::to('//code.jquery.com/ui/1.14.0/themes/base/jquery-ui.css')); ?>">
    
    <link rel="stylesheet" href="<?php echo e(URL::to('//stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css')); ?>">
    <link href="<?php echo e(URL::to('//cdn.jsdelivr.net/npm/sweetalert2@11.10.6/dist/sweetalert2.min.css')); ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(URL::to('//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css')); ?>">


    <?php echo $__env->yieldContent('header-css'); ?>

    <style>
        .tasks-list>li {
            padding-right: 0;
            padding-left: 0;
            padding: .8rem 1.5rem;
        }
        .task-actions {
            display: none;
            position: absolute;
            right: 20px;
            top: 50%;
            margin-top: -15px;
        }
        .task-actions>a.dropdown-toggle {
            color: #aaa;
            height: 30px;
            width: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .task-info {
        padding-left: 34px;
        }
        .tasks-list>li .checkbox input:checked~span {
            text-decoration: line-through;
        }
        .tasks-list>li:hover .task-actions {
            display: block
        }
        .data-widget-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 40px;
            color: #6a89d7;
        }

        /* Chrome, Safari, Edge, Opera */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }

        .show-product{
            margin-top: 20px;
            max-height: 300px; /* Set the maximum height */
            overflow-y: auto; /* Enable vertical scrolling */
            background-color: #f9f9f9; /* Background color */
            border: 1px solid #ccc; /* Border */
            border-radius: 4px; /* Rounded corners */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Box shadow */
            padding: 10px; /* Padding inside the container */
            z-index: 50; /* Ensures the container appears above other elements */
            position: relative; /* Required for z-index to work properly */
        }

        .product-item {
            cursor: pointer;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin: 5px 0;
            transition: background-color 0.3s ease;
        }

        .product-item:hover {
            background-color: #f0f0f0;
        }

        .d-icons {
            display: inline-flex; /* Ensures the circle adjusts to the content size */
            align-items: center;
            justify-content: center;
            width: 60px; /* Set the width and height to the same value for a circle */
            height: 60px;
            background-color: blue; /* Replace with your desired background color */
            border-radius: 50%; /* Makes the background circular */
        }

        .d-icons i {
            color: #ffffff; /* Replace with your desired icon color */
            font-size: 25px; /* Adjust the size of the icon */
        }
        .d-content{
            margin: 10px
        }

        .select2-container--default{
            width: 100%!important;
        }
    </style>
</head>

<body>
    <div class="page-wrapper">
        <div class="content-wrapper">
            <?php echo $__env->make('admin.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <!-- BEGIN: Content-->
            <div class="content-area">
                <?php echo $__env->make('admin.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="page-content fade-in-up">
                    <?php echo $__env->yieldContent('content'); ?>
                </div>
                <!-- BEGIN: Footer-->
                <footer class="page-footer flexbox">
                    <div class="text-muted"><?php echo date('Y') ?> © <strong>copyrights</strong>. All rights reserved</div><a class="btn btn-primary btn-rounded" href="" target="_blank">Design & Developed By IT Plan BD</a>
                </footer><!-- END: Footer-->
            </div><!-- END: Content-->
        </div>
    </div>
    <!-- BEGIN: Search form-->
    <div class="modal fade" id="search-modal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document" style="margin-top: 100px">
            <div class="modal-content">
                <form class="search-top-bar" action="#"><input class="form-control search-input" type="text" placeholder="Search..."><button class="reset input-search-icon" type="submit"><i class="ft-search"></i></button><button class="reset input-search-close" type="button" data-dismiss="modal"><i class="ft-x"></i></button></form>
            </div>
        </div>
    </div><!-- END: Search form-->

    <!-- BEGIN: Page backdrops-->
    <div class="sidenav-backdrop backdrop"></div>
    <div class="preloader-backdrop">
        <div class="page-preloader">Loading</div>
    </div><!-- END: Page backdrops-->
    <!-- CORE PLUGINS-->
    <script src="<?php echo e(URL::to('admin/assets/vendors/jquery/dist/jquery.min.js')); ?>"></script>
    <script src="<?php echo e(URL::to('admin/assets/vendors/DataTables/datatables.min.js')); ?>"></script>
    <script src="<?php echo e(URL::to('admin/assets/vendors/bootstrap/dist/js/bootstrap.bundle.min.js')); ?>"></script>
    <script src="<?php echo e(URL::to('admin/assets/vendors/metismenu/dist/metisMenu.min.js')); ?>"></script>
    <script src="<?php echo e(URL::to('admin/assets/vendors/perfect-scrollbar/dist/perfect-scrollbar.min.js')); ?>"></script><!-- PAGE LEVEL PLUGINS-->
    <script src="<?php echo e(URL::to('admin/assets/vendors/moment/min/moment.min.js')); ?>"></script>
    <script src="<?php echo e(URL::to('admin/assets/vendors/bootstrap-daterangepicker/daterangepicker.js')); ?>"></script>
    <script src="<?php echo e(URL::to('admin/assets/vendors/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js')); ?>"></script>
    <script src="<?php echo e(URL::to('admin/assets/vendors/smalot-bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js')); ?>"></script>
    <script src="<?php echo e(URL::to('admin/assets/vendors/chart.js/dist/Chart.min.js')); ?>"></script>
    <script src="<?php echo e(URL::to('admin/assets/vendors/apexcharts/dist/apexcharts.min.js')); ?>"></script>
    <script src="<?php echo e(URL::to('admin/assets/vendors/jvectormap/jquery-jvectormap-2.0.3.min.js')); ?>"></script>
    <script src="<?php echo e(URL::to('admin/assets/vendors/jvectormap/jquery-jvectormap-world-mill-en.js')); ?>"></script><!-- CORE SCRIPTS-->
    <script src="<?php echo e(URL::to('admin/assets/vendors/sweetalert2/dist/sweetalert2.all.min.js')); ?>"></script>
    <script src="<?php echo e(URL::to('admin/assets/vendors/select2/dist/js/select2.full.min.js')); ?>"></script>
    <script src="<?php echo e(URL::to('admin/assets/vendors/multiselect/js/jquery.multi-select.js')); ?>"></script><!-- CORE SCRIPTS-->
    <script src="<?php echo e(URL::to('//cdn.jsdelivr.net/npm/sweetalert2@11.10.6/dist/sweetalert2.all.min.js')); ?>"></script>
    <script src="<?php echo e(URL::to('admin/assets/js/app.min.js')); ?>"></script>
    <script src="<?php echo e(URL::to('admin/assets/vendors/chart.js/dist/Chart.min.js')); ?>"></script><!-- CORE SCRIPTS-->
    
    <script src="<?php echo e(URL::to('admin/assets/js/scripts/sweetalert-demo.js')); ?>"></script>
    <script src="<?php echo e(URL::to('//cdnjs.cloudflare.com/ajax/libs/jquery.form/4.3.0/jquery.form.min.js')); ?>" ></script>
    <script src="<?php echo e(URL::to('//code.jquery.com/ui/1.12.1/jquery-ui.min.js')); ?>"></script>
    <script src="<?php echo e(URL::to('//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js')); ?>" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer" ></script>



    
    <script>
        $(function() {
            $(".select2_demo").select2({
                //placeholder: "Select an option",
            });
            $("#select2_placeholder").select2({
                placeholder: "Select a state",
                allowClear: !0
            });
            $("#select2_limit").select2({
                placeholder: "Select a state",
                maximumSelectionLength: 2
            });
            $("#select2_hide_search").select2({
                placeholder: "Select an option",
                minimumResultsForSearch: Infinity
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },

            });
        });

        $('#dt-responsive').DataTable({
            responsive: true,
        });

        formSuccess = function(responseText, statusText, xhr, $form) {
            // Optionally remove loading state from submit button
            // removeLoadingButton($form.find("button[type=submit]"));

            Swal.fire("Congratulations!", responseText.message, "success");
        };

        formError = function(xhr, status, error, $form) {
            var obj = JSON.parse(xhr.responseText);

            Swal.fire("Errors!", obj.message, "error");

            // Optionally remove loading state from submit button
            // removeLoadingButton($form.find("button[type=submit]"));

            $.each(obj.errors, function(key, error) {
                let input = $form.find(":input[id='" + key + "']");
                let select = $form.find(":select[id='" + key + "']");
                let textarea = $form.find(":textarea[id='" + key + "']");

                if (document.getElementById(key)) {
                    if (input.length) {
                        displayErrorMessage(input, error[0]);
                    } else if (select.length) {
                        displayErrorMessage(select, error[0]);
                    } else if (textarea.length) {
                        displayErrorMessage(textarea, error[0]);
                    }
                } else {
                    input = $form.find(":input[name='" + key + "']");
                    select = $form.find(":select[name='" + key + "']");
                    textarea = $form.find(":textarea[name='" + key + "']");

                    if (input.length) {
                        displayErrorMessage(input, error[0]);
                    } else if (select.length) {
                        displayErrorMessage(select, error[0]);
                    } else if (textarea.length) {
                        displayErrorMessage(textarea, error[0]);
                    }
                }
            });
        };

        displayErrorMessage = function(element, message) {
            element.addClass('form-control-danger').removeClass('form-control-success');
            if (typeof message !== "undefined") {
                element.after(
                    $("<div class='form-control-feedback'>" + message + "</div>")
                );
            }
        };

    </script>
    <script>
        $(function() {
            $(".datetimepicker_5").datetimepicker({
                todayHighlight: !0,
                autoclose: !0,
                startView: 2,
                minView: 2,
                format: "dd-mm-yyyy",
            });
        });

        $("#datetimepicker_1, #datetimepicker_2").datetimepicker({
            todayHighlight: !0,
            autoclose: !0,
            startView: 2,
            minView: 1,
            format: "dd-mm-yyyy hh:ii",
        });
    </script>


    <script>
        $(document).ready(function() {
            $('#sidebar-search').on('keyup', function() {
                var searchTerm = $(this).val().toLowerCase();
                var hasResults = false;

                // Remove existing "no results" message
                $('.no-results').remove();

                // Remove previous highlights
                $('li').removeClass('highlight');

                if (searchTerm === '') {
                    // Show all menu items if search is empty
                    $('li').not('.sidebar-search-menu').show();
                    return;
                }

                // Hide all menu items first
                $('li').not('.sidebar-search-menu').hide();

                // Search through all menu items
                $('li').not('.sidebar-search-menu').each(function() {
                    var menuText = $(this).find('.nav-label, a').text().toLowerCase();
                    var isParent = $(this).find('ul.nav-2-level').length > 0;
                    var hasVisibleChild = false;

                    // Check if this item matches the search
                    if (menuText.includes(searchTerm)) {
                        $(this).show();
                        $(this).addClass('highlight');
                        hasResults = true;

                        // If it's a parent menu, show it and expand it
                        if (isParent) {
                            $(this).addClass('active open');
                            $(this).find('ul.nav-2-level').addClass('mm-show');
                            $(this).find('li').show();
                        }
                    }

                    // Check submenu items
                    if (isParent) {
                        $(this).find('li').each(function() {
                            var subMenuText = $(this).text().toLowerCase();
                            if (subMenuText.includes(searchTerm)) {
                                $(this).show();
                                $(this).addClass('highlight');
                                $(this).parents('li').first().show();
                                $(this).parents('li').first().addClass('active open');
                                $(this).parents('ul.nav-2-level').addClass('mm-show');
                                hasVisibleChild = true;
                                hasResults = true;
                            }
                        });

                        // Show parent if any child matches
                        if (hasVisibleChild) {
                            $(this).show();
                        }
                    }
                });

                // Show "no results" message if nothing found
                if (!hasResults) {
                    $('.sidebar-search-menu').after('<li class="no-results">No menu items found matching "' + searchTerm + '"</li>');
                }
            });

            // Clear search when clicking the search input
            $('#sidebar-search').on('focus', function() {
                if ($(this).val() === '') {
                    $('li').not('.sidebar-search-menu').show();
                    $('.no-results').remove();
                    $('li').removeClass('highlight');
                }
            });
        });
    </script>

    <!-- PAGE LEVEL SCRIPTS-->
    <?php echo $__env->yieldContent('script'); ?>

</body>
</html>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/msparents/resources/views/admin/masterAdmin.blade.php ENDPATH**/ ?>