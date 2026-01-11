
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ERP Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <?php
      $setting        = App\Models\Setting::first();
  ?>
    <style>
        body {
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }
        .registration {
            padding: 60px 0;
        }
        .registration .container {
            max-width: 420px;
        }
        .top_info {
            text-align: center;
            margin-bottom: 30px;
            color: #fff;
        }
        .top_info .title {
            font-size: 26px;
            font-weight: 600;
        }
        .logo img {
            background: #fff;
            padding: 10px;
            border-radius: 50%;
            box-shadow: 0 4px 12px rgba(0,0,0,.2);
        }
        form {
            background: #ffffff;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0,0,0,.2);
        }
        .input_groups {
            position: relative;
        }
        .input_groups input {
            width: 100%;
            padding: 12px 45px 12px 14px;
            border-radius: 8px;
            border: 1px solid #ddd;
            outline: none;
            font-size: 15px;
        }
        .input_groups input:focus {
            border-color: #0d6efd;
        }
        .input_groups input.error {
            border-color: #dc3545;
        }
        .see_pass {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6c757d;
        }
        .forget_password {
            text-align: right;
            margin-top: 10px;
        }
        .forget_password a {
            font-size: 14px;
            color: #0d6efd;
            text-decoration: none;
        }
        .submit_btn button {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: none;
            background: #0d6efd;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            margin-top: 10px;
            transition: .3s;
        }
        .submit_btn button:hover {
            background: #0b5ed7;
        }
        .dont_have_account p {
            font-size: 14px;
            margin-bottom: 8px;
        }
        .dont_have_account a {
            color: #0d6efd;
            text-decoration: none;
            font-weight: 500;
        }
    </style>
</head>
<body>

<main>
    <!-- registration area start -->
    <section class="registration">
        <div class="container">
            <div class="logo text-center d-flex justify-content-center w-100 mb-4">
                <a href="#">
                    <img src="<?php echo e(asset('public/images/'.$setting->logo)); ?>" alt="logo" width="80" height="80">
                </a>
            </div>
        </div>

        <div class="container">
            <div class="top_info">
                <h1 class="title">Login to continue</h1>
            </div>

            <div class="row">
                <div class="col-12">
                    <?php if(Session::has('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Success</strong> <?php echo e(Session::get('success')); ?>

                            <?php Session::put('success', null) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <form action="<?php echo e(route('auth.userlogin')); ?>" method="post">
                <?php echo csrf_field(); ?>
                <div class="row gy-3">

                    <div class="col-12">
                        <div class="input_groups">
                            <input class="<?php echo e($errors->has('mobile') ? 'error' : ''); ?>" type="number" name="mobile" placeholder="Mobile Number" value="<?php echo e(old('mobile')); ?>" required>
                        </div>
                        <?php if($errors->has('mobile')): ?>
                            <small class="text-danger ps-2"><?php echo e($errors->first('mobile')); ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="col-12">
                        <div class="input_groups">
                            <input type="password" name="password" id="password" placeholder="Password" required>
                            <button class="see_pass" type="button" id="togglePass"><i class="fas fa-eye-slash"></i></button>
                        </div>
                        <?php if($errors->has('password')): ?>
                            <small class="text-danger ps-2"><?php echo e($errors->first('password')); ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="col-12">
                        <div class="forget_password">
                            <a href="<?php echo e(URL::to('forgot-password')); ?>">Forgot Password?</a>
                        </div>
                    </div>

                    <div class="col-12 submit_btn">
                        <div class="dont_have_account text-center">
                            <p>Don't have an account yet? <a href="<?php echo e(URL::to('registration')); ?>">Register now</a></p>
                        </div>
                        <button type="submit">Login</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
    <!-- registration area end -->
</main>

<script>
    document.getElementById('togglePass').addEventListener('click', function () {
        const pass = document.getElementById('password');
        const icon = this.querySelector('i');
        if (pass.type === 'password') {
            pass.type = 'text';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        } else {
            pass.type = 'password';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        }
    });
</script>

</body>
</html>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/msparents/resources/views/frontend/login.blade.php ENDPATH**/ ?>