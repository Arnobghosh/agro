<!-- BEGIN: Sidebar-->
<style>
    li.active>a {
        background: #4646dd;
        color: #fff
    }

    ul.nav-2-level.show {
        display: block;
    }

    .page-sidebar ul li .active {
        background: #676793;
        color: #fff
    }

    .sidebar-menu a:focus,
    .sidebar-menu a:hover {
        color: #fff;
        background-color: #4646dd;
    }

    /* Active state styles */
    .sidebar-menu li.active>a {
        background: #4646dd !important;
        color: #fff !important;
        font-weight: 600;
    }

    .sidebar-menu li.open>a {
        background: #3a3d66 !important;
    }

    .sidebar-menu .nav-2-level li a.active {
        background: #676793 !important;
        color: #fff !important;
        border-left: 3px solid #4646dd;
    }

    /* Better hover effects */
    .sidebar-menu a:hover {
        background: #3a3d66 !important;
        transition: all 0.3s ease;
    }

    /* Scrollbar styling */
    .sidebar-container::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar-container::-webkit-scrollbar-thumb {
        background: #4646dd;
        border-radius: 3px;
    }

    .sidebar-container::-webkit-scrollbar-track {
        background: #2b2e4a;
    }
    .table td, .table th {
    padding: .75rem;
    vertical-align: middle;
    border-top: 1px solid #dee2e6;
}
</style>
<!-- CSS -->
<!-- BEGIN: Sidebar-->
<div class="page-sidebar custom-scroll scrollable-content" id="sidebar">
    <div class="sidebar-header"><a class="sidebar-brand" href="<?php echo e(URL::to('dashboard')); ?>">IT Plan BD</a><a
            class="sidebar-brand-mini" href="index.html">Rd</a><span class="sidebar-points"><span
                class="badge badge-success badge-point mr-2"></span><span
                class="badge badge-danger badge-point mr-2"></span><span
                class="badge badge-warning badge-point"></span></span></div>
    <ul class="sidebar-menu metismenu">

        

        <?php if(session('app_locale') == 'bn'): ?>
            <?php echo $__env->make('admin.bangla_sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php else: ?>
            <?php echo $__env->make('admin.english_sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

    </ul>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Save scroll position before page reload
        window.addEventListener('beforeunload', function() {
            localStorage.setItem('sidebarScrollPosition', document.getElementById('sidebar').scrollTop);
        });

        // Restore scroll position after page load
        window.addEventListener('load', function() {
            const savedPosition = localStorage.getItem('sidebarScrollPosition');
            if (savedPosition) {
                document.getElementById('sidebar').scrollTo(0, savedPosition);
                localStorage.removeItem('sidebarScrollPosition');
            }

            // Highlight active menu item
            const currentUrl = window.location.href;
            const menuLinks = document.querySelectorAll('.sidebar-menu a');

            menuLinks.forEach(link => {
                if (link.href === currentUrl) {
                    // Remove active classes from all items first
                    document.querySelectorAll('.sidebar-menu li').forEach(item => {
                        item.classList.remove('active', 'open');
                    });
                    document.querySelectorAll('.nav-2-level').forEach(submenu => {
                        submenu.classList.remove('mm-show');
                    });

                    // Add active class to current item
                    let parentLi = link.closest('li');
                    if (parentLi) {
                        parentLi.classList.add('active');

                        // If it's in a submenu, open the parent
                        const submenu = parentLi.closest('.nav-2-level');
                        if (submenu) {
                            submenu.classList.add('mm-show');
                            const parentMenuItem = submenu.closest('li');
                            if (parentMenuItem) {
                                parentMenuItem.classList.add('active', 'open');
                            }
                        }
                    }
                }
            });
        });
    });
</script>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/msparents/resources/views/admin/sidebar.blade.php ENDPATH**/ ?>