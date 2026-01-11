<!-- BEGIN: Header-->
<nav class="navbar navbar-expand navbar-light fixed-top header">
    <ul class="navbar-nav mr-auto">
        <li class="nav-item"><a class="nav-link navbar-icon sidebar-toggler" id="sidebar-toggler" href="#"><span
                    class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span></a></li>
    </ul>
    <ul class="navbar-nav">

        <li class="nav-item"><a class="nav-link navbar-icon" href="#"></strong></a></li>

        <li class="nav-divider"></li>
        <li class="nav-item dropdown"><a class="nav-link dropdown-toggle no-arrow d-inline-flex align-items-center"
                data-toggle="dropdown" href="#"><span
                    class="d-none d-sm-inline-block mr-2"><?php echo e(Auth::user()->name); ?></span><span
                    class="position-relative d-inline-block"><img class="rounded-circle"
                        src="<?php echo e(URL::to('admin/assets/img/users/admin-image.png')); ?>" alt="image"
                        width="36" /><span class="badge-point badge-success avatar-badge"></span></span></a>
            <div class="dropdown-menu dropdown-menu-right pt-0 pb-4" style="min-width: 280px;">
                <div class="p-4 mb-4 media align-items-center text-white" style="background-color: #2c2f48;"><img
                        class="rounded-circle mr-3" src="<?php echo e(URL::to('admin/assets/img/users/admin-image.png')); ?>"
                        alt="image" width="55" />
                    <div class="media-body">
                        <h5 class="mb-1"><?php echo e(Auth::user()->name); ?></h5>
                        <div class="font-13"><?php echo e(Auth::user()->type); ?></div>
                    </div>
                </div>
                <a class="dropdown-item d-flex align-items-center" href="<?php echo e(URL::to('change-password')); ?>"><i
                        class="fa fa-key mr-3 font-18 text-muted"></i>Change Password</a>
                <div class="dropdown-divider my-3"></div>
                <div class="mx-4">
                    <a class="btn btn-link p-0" href="javascript:void(0)"
                        onclick="event.preventDefault();document.getElementById('logout-form').submit();"><span
                            class="btn-icon"><i class="ft-power mr-2 font-18"></i>Logout</span></a>
                </div>
                <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
                    <?php echo e(csrf_field()); ?>

                </form>
            </div>
        </li>
        
    </ul>
</nav><!-- END: Header-->
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/msparents/resources/views/admin/header.blade.php ENDPATH**/ ?>