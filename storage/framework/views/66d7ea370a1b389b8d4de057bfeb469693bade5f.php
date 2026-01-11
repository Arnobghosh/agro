<?php 
    $all_company    = App\Models\Company::where('status', 1)->orderBy('company_name', 'asc')->get();
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Web Ecommerce</title>
  <meta name="description" content="Ecommerce">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0">

  <link rel="shortcut icon" type="image/x-icon" href="assets/">
  <!-- Place favicon.ico in the root directory -->

  <!-- CSS here -->
  <link rel="stylesheet" href="<?php echo e(asset('frontend/css/bootstrap.min.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('frontend/fontawsome/css/all.min.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('frontend/fontawsome/css/fontawesome.min.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('frontend/css/animate.min.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('frontend/css/slick.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('frontend/css/select2.min.css')); ?>">
  <!-- <link rel="stylesheet" href="assets/css/odometer.css"> -->
  <link rel="stylesheet" href="<?php echo e(asset('frontend/css/magnific-popup.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('frontend/css/style.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('frontend/css/responsive.css')); ?>">

</head>

<body>

  <?php echo $__env->yieldContent('content'); ?>

  <!-- JS here -->
  <script src="<?php echo e(asset('frontend/js/vendor/jquery-3.6.0.min.js')); ?>"></script>
  <script src="<?php echo e(asset('frontend/js/bootstrap.bundle.min.js')); ?>"></script>
  <script src="<?php echo e(asset('frontend/js/wow.min.js')); ?>"></script>
  <script src="<?php echo e(asset('frontend/js/slick.min.js')); ?>"></script>
  <script src="<?php echo e(asset('frontend/js/select2.min.js')); ?>"></script>
  <script src="<?php echo e(asset('frontend/js/jquery.magnific-popup.min.js')); ?>"></script>
  <script src="<?php echo e(asset('frontend/js/countdown.min.js')); ?>"></script>
  <script src="<?php echo e(asset('frontend/js/jquery.odometer.min.js')); ?>"></script>
  <script src="<?php echo e(asset('frontend/js/script.js')); ?>"></script>

  <?php echo $__env->yieldContent('js'); ?>
</body>

</html><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/msparents/resources/views/layouts/webauth.blade.php ENDPATH**/ ?>