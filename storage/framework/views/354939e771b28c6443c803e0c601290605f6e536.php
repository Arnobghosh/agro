
<li class="sidebar-search-menu">
    <div class="search-container">
        <input type="text" id="sidebar-search" class="form-control" placeholder="Search menu items..."
            style="margin: 10px; border-radius: 20px; padding: 8px 15px; font-size: 14px; border: 1px solid #ddd;">
        <i class="fa fa-search search-icon"
            style="position: absolute; right: 25px; top: 50%; transform: translateY(-50%); color: #888;"></i>
    </div>
</li>

<li class="mm-active"><a href="<?php echo e(URL::to('/dashboard')); ?>">
        <i class="sidebar-item-icon ft-home"></i><span class="nav-label">Dashboard</span></a>
</li>

<li class="d-none"><a href="<?php echo e(URL::to('/balancesheet')); ?>">
        <i class="sidebar-item-icon fa fa-balance-scale"></i><span class="nav-label">Balance Sheet</span></a>
</li>

<li class="heading"><span>Main Menu</span></li>

<?php
    $user = Auth::user();
?>
<li>
    <a href="javascript:;">
        <i class="sidebar-item-icon fa fa-language"></i>
        <span class="nav-label">Language</span>
        <i class="arrow la la-angle-right"></i>
    </a>
    <ul class="nav-2-level">
        <li><a href="<?php echo e(url('/change-language/en')); ?>" class="">English</a></li>
        <li><a href="<?php echo e(url('/change-language/bn')); ?>" class="">বাংলা</a></li>
    </ul>

</li>

<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['create user', 'view user', 'create role', 'view role'])): ?>
    <li><a href="javascript:;"><i class="sidebar-item-icon ft-anchor"></i><span class="nav-label">User</span><i
                class="arrow la la-angle-right"></i></a>
        <ul class="nav-2-level">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view user', 'create user'])): ?>
                <li><a href="<?php echo e(route('user')); ?>">User Management</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view role', 'create role'])): ?>
                <li><a href="<?php echo e(route('user_role_list')); ?>">User Role</a></li>
            <?php endif; ?>
        </ul>
    </li>
<?php endif; ?>


<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['create area', 'view area'])): ?>
    <li class="<?php echo e(request()->routeIs('area.*') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-map"></i>
            <span class="nav-label">Area</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level <?php echo e(request()->routeIs('area.*') ? 'mm-show' : ''); ?>">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view area')): ?>
                <li class="<?php echo e(request()->routeIs('area.index') ? 'active' : ''); ?>"><a href="<?php echo e(route('area.index')); ?>">All
                        Area</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create area')): ?>
                <li class="<?php echo e(request()->routeIs('area.create') ? 'active' : ''); ?>"><a href="<?php echo e(route('area.create')); ?>">Add
                        New Area</a></li>
            <?php endif; ?>
        </ul>
    </li>
<?php endif; ?>


<?php if($user->hasAnyPermission(['view customer', 'edit customer', 'create customer', 'delete customer'])): ?>
    <li class="<?php echo e(request()->routeIs('customer.*') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-users"></i>
            <span class="nav-label">Customer</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level <?php echo e(request()->routeIs('customer.*') ? 'mm-show' : ''); ?>">

            <?php if($user->can('create customer')): ?>
                <li>
                    <a href="<?php echo e(route('customer.create')); ?>"
                        class="<?php echo e(request()->routeIs('customer.create') ? 'active' : ''); ?>">
                        Create Customer
                    </a>
                </li>
            <?php endif; ?>

            <?php if($user->can('view customer')): ?>
                <li>
                    <a href="<?php echo e(route('customer.index')); ?>"
                        class="<?php echo e(request()->routeIs('customer.index') ? 'active' : ''); ?>">
                        Customer List
                    </a>
                </li>
            <?php endif; ?>

        </ul>
    </li>
<?php endif; ?>


<?php if($user->hasAnyPermission(['view sale', 'create sale', 'delete sale', 'edit-sale'])): ?>
    <li class="<?php echo e(request()->routeIs('sale.*') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-shopping-cart"></i>
            <span class="nav-label">Sale</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level <?php echo e(request()->routeIs('sale.*') ? 'mm-show' : ''); ?>">

            <?php if($user->can('create sale')): ?>
                <li>
                    <a href="<?php echo e(route('sale.create')); ?>"
                        class="<?php echo e(request()->routeIs('sale.create') ? 'active' : ''); ?>">
                        Create Sale
                    </a>
                </li>
            <?php endif; ?>

            <?php if($user->can('view sale')): ?>
                <li>
                    <a href="<?php echo e(route('sale.index')); ?>"
                        class="<?php echo e(request()->routeIs('sale.index') ? 'active' : ''); ?>">
                        Sale List
                    </a>
                </li>
            <?php endif; ?>

        </ul>
    </li>
<?php endif; ?>

<?php if($user->hasAnyPermission(['create retail sale', 'view retail sale'])): ?>
    <li class="<?php echo e(request()->routeIs('local-sale.*') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-cart-arrow-down"></i>
            <span class="nav-label">Retail Sale</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level <?php echo e(request()->routeIs('local-sale.*') ? 'mm-show' : ''); ?>">

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create retail sale')): ?>
                <li>
                    <a href="<?php echo e(route('local-sale.create')); ?>"
                        class="<?php echo e(request()->routeIs('local-sale.create') ? 'active' : ''); ?>">
                        Retail Sale Create
                    </a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view retail sale')): ?>
                <li>
                    <a href="<?php echo e(route('local-sale.index')); ?>"
                        class="<?php echo e(request()->routeIs('local-sale.index') ? 'active' : ''); ?>">
                        Retail Sale List
                    </a>
                </li>
            <?php endif; ?>

        </ul>
    </li>
<?php endif; ?>


<?php if($user->hasAnyPermission(['view damage', 'create damage', 'view damage stock'])): ?>
    <li class="<?php echo e(request()->routeIs('damage.*') || request()->routeIs('DamageStock') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-steam-square"></i>
            <span class="nav-label">Damage</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul
            class="nav-2-level <?php echo e(request()->routeIs('damage.*') || request()->routeIs('DamageStock') ? 'mm-show' : ''); ?>">

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view damage')): ?>
                <li>
                    <a href="<?php echo e(route('damage.index')); ?>"
                        class="<?php echo e(request()->routeIs('damage.index') ? 'active' : ''); ?>">
                        Damage List
                    </a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create damage')): ?>
                <li>
                    <a href="<?php echo e(route('damage.create')); ?>"
                        class="<?php echo e(request()->routeIs('damage.create') ? 'active' : ''); ?>">
                        Create Damage
                    </a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view damage stock')): ?>
                <li>
                    <a href="<?php echo e(route('DamageStock')); ?>" class="<?php echo e(request()->routeIs('DamageStock') ? 'active' : ''); ?>">
                        Damage Stock
                    </a>
                </li>
            <?php endif; ?>

        </ul>
    </li>
<?php endif; ?>

<?php if($user->hasAnyPermission(['view damage return', 'create damage return'])): ?>
    <li class="<?php echo e(request()->routeIs('damage-return.*') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-chain-broken"></i>
            <span class="nav-label">Damage Return</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level <?php echo e(request()->routeIs('damage-return.*') ? 'mm-show' : ''); ?>">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view damage return')): ?>
                <li>
                    <a href="<?php echo e(route('damage-return.index')); ?>"
                        class="<?php echo e(request()->routeIs('damage-return.index') ? 'active' : ''); ?>">
                        Damage Return List
                    </a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create damage return')): ?>
                <li>
                    <a href="<?php echo e(route('damage-return.create')); ?>"
                        class="<?php echo e(request()->routeIs('damage-return.create') ? 'active' : ''); ?>">
                        Damage Return
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </li>
<?php endif; ?>

<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view short loss product', 'create short loss product'])): ?>
    <li class="<?php echo e(request()->routeIs('short-product.*') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-chain-broken"></i>
            <span class="nav-label">Short/Loss Products</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level <?php echo e(request()->routeIs('short-product.*') ? 'mm-show' : ''); ?>">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create short loss product')): ?>
                <li><a href="<?php echo e(route('short-product.create')); ?>"
                        class="<?php echo e(request()->routeIs('short-product.create') ? 'active' : ''); ?>">Add Short/Loss Product</a>
                </li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view short loss product')): ?>
                <li><a href="<?php echo e(route('short-product.index')); ?>"
                        class="<?php echo e(request()->routeIs('short-product.index') ? 'active' : ''); ?>">Short/Loss Product List</a>
                </li>
            <?php endif; ?>

        </ul>
    </li>
<?php endif; ?>

<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['create damage short product', 'view damage short product'])): ?>
    <li class="<?php echo e(request()->routeIs('damage-short-product.*') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-chain-broken"></i>
            <span class="nav-label">Damage Short Products</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level <?php echo e(request()->routeIs('damage-short-product.*') ? 'mm-show' : ''); ?>">

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view damage short product')): ?>
                <li><a href="<?php echo e(route('damage-short-product.index')); ?>"
                        class="<?php echo e(request()->routeIs('damage-short-product.index') ? 'active' : ''); ?>">Damage Short Product
                        List</a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create damage short product')): ?>
                <li><a href="<?php echo e(route('damage-short-product.create')); ?>"
                        class="<?php echo e(request()->routeIs('damage-short-product.create') ? 'active' : ''); ?>">Add Damage Short
                        Product</a></li>
            <?php endif; ?>

        </ul>
    </li>
<?php endif; ?>


<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['create collection', 'view collection', 'create staff collection', 'view staff collection'])): ?>
    <li class="<?php echo e(request()->routeIs('collection.*') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-money"></i>
            <span class="nav-label">Collection</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level <?php echo e(request()->routeIs('collection.*') ? 'mm-show' : ''); ?>">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create collection')): ?>
                <li class="<?php echo e(request()->routeIs('collection.create') ? 'active' : ''); ?>"><a
                        href="<?php echo e(route('collection.create')); ?>">Customer Collection</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view collection')): ?>
                <li class="<?php echo e(request()->routeIs('collection.index') ? 'active' : ''); ?>"><a
                        href="<?php echo e(route('collection.index')); ?>">Customer Collection List</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create staff collection')): ?>
                <li class="<?php echo e(request()->routeIs('staffcollection.create') ? 'active' : ''); ?>"><a
                        href="<?php echo e(route('staffcollection.create')); ?>">Staff Collection</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view staff collection')): ?>
                <li class="<?php echo e(request()->routeIs('staffcollection.index') ? 'active' : ''); ?>"><a
                        href="<?php echo e(route('staffcollection.index')); ?>">Staff Collection List</a></li>
            <?php endif; ?>
        </ul>
    </li>
<?php endif; ?>


<?php if(
    $user->hasAnyPermission([
        'create product',
        'view product',
        'create company',
        'view company',
        'view unit',
        'create unit',
    ])): ?>
    <li
        class="<?php echo e(request()->routeIs('company.*') || request()->routeIs('category.*') || request()->routeIs('unit.*') || request()->routeIs('product.*') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-product-hunt"></i>
            <span class="nav-label">Product</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul
            class="nav-2-level <?php echo e(request()->routeIs('company.*') || request()->routeIs('category.*') || request()->routeIs('unit.*') || request()->routeIs('product.*') ? 'mm-show' : ''); ?>">

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view company')): ?>
                <li class="<?php echo e(request()->routeIs('company.index') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('company.index')); ?>">Company List</a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view category')): ?>
                <li class="<?php echo e(request()->routeIs('category.index') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('category.index')); ?>">Category List</a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view unit')): ?>
                <li class="<?php echo e(request()->routeIs('unit.index') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('unit.index')); ?>">Unit List</a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view product')): ?>
                <li class="<?php echo e(request()->routeIs('product.index') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('product.index')); ?>">Product List</a>
                </li>
            <?php endif; ?>

        </ul>
    </li>
<?php endif; ?>


<?php if($user->hasAnyPermission(['create opening stock', 'view opening stock'])): ?>
    <li class="<?php echo e(request()->routeIs('opstock.*') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-stack-exchange"></i>
            <span class="nav-label">Opening Stock</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level <?php echo e(request()->routeIs('opstock.*') ? 'mm-show' : ''); ?>">

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create opening stock')): ?>
                <li class="<?php echo e(request()->routeIs('opstock.create') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('opstock.create')); ?>">Add Opening Stock</a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view opening stock')): ?>
                <li class="<?php echo e(request()->routeIs('opstock.index') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('opstock.index')); ?>">Manage Opening Stock</a>
                </li>
            <?php endif; ?>

        </ul>
    </li>
<?php endif; ?>


<?php if($user->hasAnyPermission(['view supplier', 'create purchase', 'view purchase'])): ?>
    <li class="<?php echo e(request()->routeIs('supplier.*') || request()->routeIs('purchase.*') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-cart-arrow-down"></i>
            <span class="nav-label">Purchase</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul
            class="nav-2-level <?php echo e(request()->routeIs('supplier.*') || request()->routeIs('purchase.*') ? 'mm-show' : ''); ?>">

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view supplier')): ?>
                <li class="<?php echo e(request()->routeIs('supplier.index') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('supplier.index')); ?>">Supplier List</a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create purchase')): ?>
                <li class="<?php echo e(request()->routeIs('purchase.create') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('purchase.create')); ?>">Make Purchase</a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view purchase')): ?>
                <li class="<?php echo e(request()->routeIs('purchase.index') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('purchase.index')); ?>">Purchase List</a>
                </li>
            <?php endif; ?>

        </ul>
    </li>
<?php endif; ?>


<?php if($user->hasAnyPermission(['create purchase return', 'view purchase return'])): ?>
    <li class="<?php echo e(request()->routeIs('purchasereturn.*') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-registered"></i>
            <span class="nav-label">Purchase Return</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level <?php echo e(request()->routeIs('purchasereturn.*') ? 'mm-show' : ''); ?>">

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create purchase return')): ?>
                <li class="<?php echo e(request()->routeIs('purchasereturn.create') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('purchasereturn.create')); ?>">Return Create</a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view purchase return')): ?>
                <li class="<?php echo e(request()->routeIs('purchasereturn.index') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('purchasereturn.index')); ?>">Return List</a>
                </li>
            <?php endif; ?>

        </ul>
    </li>
<?php endif; ?>
<?php if($user->hasAnyPermission(['create payment', 'view payment'])): ?>
    <li class="<?php echo e(request()->routeIs('payment.*') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-credit-card-alt"></i>
            <span class="nav-label">Payment</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level <?php echo e(request()->routeIs('payment.*') ? 'mm-show' : ''); ?>">

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create payment')): ?>
                <li class="<?php echo e(request()->routeIs('payment.create') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('payment.create')); ?>">Payment</a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view payment')): ?>
                <li class="<?php echo e(request()->routeIs('payment.index') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('payment.index')); ?>">Payment List</a>
                </li>
            <?php endif; ?>

        </ul>
    </li>
<?php endif; ?>

<?php if($user->hasAnyPermission(['view expense category', 'create expense', 'view expense'])): ?>
    <li
        class="<?php echo e(request()->routeIs('expensecategory.*') || request()->routeIs('expense.*') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-etsy"></i>
            <span class="nav-label">Expense</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul
            class="nav-2-level <?php echo e(request()->routeIs('expensecategory.*') || request()->routeIs('expense.*') ? 'mm-show' : ''); ?>">

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view expense category')): ?>
                <li class="<?php echo e(request()->routeIs('expensecategory.index') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('expensecategory.index')); ?>">Expense Category</a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create expense')): ?>
                <li class="<?php echo e(request()->routeIs('expense.create') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('expense.create')); ?>">Make Expense</a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view expense')): ?>
                <li class="<?php echo e(request()->routeIs('expense.index') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('expense.index')); ?>">Expense List</a>
                </li>
            <?php endif; ?>

        </ul>
    </li>
<?php endif; ?>

<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any([
    'create designation',
    'view designation',
    'create staff',
    'view staff',
    'create salary payment',
    'view salary
    payment',
    ])): ?>
    <li
        class="<?php echo e(request()->routeIs('designation.*') || request()->routeIs('staff.*') || request()->routeIs('salary.*') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-header"></i>
            <span class="nav-label">HRM</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul
            class="nav-2-level <?php echo e(request()->routeIs('designation.*') || request()->routeIs('staff.*') || request()->routeIs('salary.*') ? 'mm-show' : ''); ?>">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['create designation', 'view designation'])): ?>
                <li class="<?php echo e(request()->routeIs('designation.index') ? 'active' : ''); ?>"><a
                        href="<?php echo e(route('designation.index')); ?>">Designation</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['create staff', 'view staff'])): ?>
                <li class="<?php echo e(request()->routeIs('staff.index') ? 'active' : ''); ?>"><a
                        href="<?php echo e(route('staff.index')); ?>">Staff</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create salary payment')): ?>
                <li class="<?php echo e(request()->routeIs('salary.create') ? 'active' : ''); ?>"><a
                        href="<?php echo e(route('salary.create')); ?>">Give Salary</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view salary payment')): ?>
                <li class="<?php echo e(request()->routeIs('salary.index') ? 'active' : ''); ?>"><a
                        href="<?php echo e(route('salary.index')); ?>">Salary List</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create salary payment')): ?>
                <li class="<?php echo e(request()->routeIs('salary.adjustment') ? 'active' : ''); ?>"><a
                        href="<?php echo e(route('salary.adjustment')); ?>">Salary Increase/Decrease</a></li>
            <?php endif; ?>
        </ul>
    </li>
<?php endif; ?>

<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any('create staff due add', 'view staff due add')): ?>
    <li class="<?php echo e(request()->routeIs('staff-due.*') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-map"></i>
            <span class="nav-label">Add Staff Due</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level <?php echo e(request()->routeIs('staff-due.*') ? 'mm-show' : ''); ?>">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view staff due add')): ?>
                <li class="<?php echo e(request()->routeIs('staff-due.index') ? 'active' : ''); ?>"><a
                        href="<?php echo e(route('staff-due.index')); ?>">All
                        Staff Due</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view staff due add')): ?>
                <li class="<?php echo e(request()->routeIs('staff-due.create') ? 'active' : ''); ?>"><a
                        href="<?php echo e(route('staff-due.create')); ?>">Add New Staff Due</a></li>
            <?php endif; ?>
        </ul>
    </li>
<?php endif; ?>




<?php if($user->hasAnyPermission(['view investor', 'view receive invest', 'view receive invest'])): ?>
    <li class="<?php echo e(request()->routeIs('investors.*') || request()->routeIs('invest.*') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-info"></i>
            <span class="nav-label">Invest</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul
            class="nav-2-level <?php echo e(request()->routeIs('investors.*') || request()->routeIs('invest.*') ? 'mm-show' : ''); ?>">

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view investor', 'create investor'])): ?>
                <li class="<?php echo e(request()->routeIs('investors.index') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('investors.index')); ?>">Investor List</a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view receive invest', 'create receive invest'])): ?>
                <li class="<?php echo e(request()->routeIs('invest.receivelist') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('invest.receivelist')); ?>">Receive Invest</a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view receive invest', 'create receive invest'])): ?>
                <li class="<?php echo e(request()->routeIs('invest.returnlist') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('invest.returnlist')); ?>">Return Invest</a>
                </li>
            <?php endif; ?>

        </ul>
    </li>
<?php endif; ?>


<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any([
    'view borrow person',
    'create borrow person',
    'view borrow send money',
    'view borrow receive money',
    'create
    borrow send money',
    'create borrow receive money',
    ])): ?>
    <li class="<?php echo e(request()->routeIs('borrow.*') || request()->routeIs('receive.history') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-bold" aria-hidden="true"></i>
            <span class="nav-label">Borrow</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul
            class="nav-2-level <?php echo e(request()->routeIs('borrow.*') || request()->routeIs('borrowhistory.*') || request()->routeIs('receive.history') || request()->routeIs('borrowreceive') ? 'mm-show' : ''); ?>">

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['create borrow person', 'view borrow person'])): ?>
                <li class="<?php echo e(request()->routeIs('borrow.index') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('borrow.index')); ?>">Borrow Person List</a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view borrow send money', 'create borrow send money'])): ?>
                <li
                    class="<?php echo e(request()->routeIs('borrowhistory.index') || request()->routeIs('borrowhistory.create') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('borrowhistory.index')); ?>">Send Money</a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view borrow receive money', 'create borrow receive money'])): ?>
                <li
                    class="<?php echo e(request()->routeIs('receive.history') || request()->routeIs('borrow.receive') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('receive.history')); ?>">Receive Money</a>
                </li>
            <?php endif; ?>

        </ul>
    </li>
<?php endif; ?>


<?php if($user->hasAnyPermission(['view claim', 'create claim'])): ?>
    <li class="<?php echo e(request()->routeIs('claim.*') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-contao"></i>
            <span class="nav-label">Claim</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level <?php echo e(request()->routeIs('claim.*') ? 'mm-show' : ''); ?>">

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view claim')): ?>
                <li class="<?php echo e(request()->routeIs('claim.index') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('claim.index')); ?>">Claim List</a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create claim')): ?>
                <li class="<?php echo e(request()->routeIs('claim.create') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('claim.create')); ?>">Create Claim</a>
                </li>
            <?php endif; ?>

        </ul>
    </li>
<?php endif; ?>

<?php if($user->hasAnyPermission(['create commission', 'view commission'])): ?>
    <li class="<?php echo e(request()->routeIs('commission.*') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-handshake-o"></i>
            <span class="nav-label">Commission</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level <?php echo e(request()->routeIs('commission.*') ? 'mm-show' : ''); ?>">

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create commission')): ?>
                <li class="<?php echo e(request()->routeIs('commission.create') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('commission.create')); ?>">Add Commission</a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view commission')): ?>
                <li class="<?php echo e(request()->routeIs('commission.index') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('commission.index')); ?>">Commission List</a>
                </li>
            <?php endif; ?>

        </ul>
    </li>
<?php endif; ?>

<?php if($user->hasAnyPermission(['view bank', 'view bank transaction', 'create bank transaction'])): ?>
    <li class="<?php echo e(request()->routeIs('bank.*') || Request::is('bankdeposit') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-university"></i>
            <span class="nav-label">Bank Transaction</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level <?php echo e(request()->routeIs('bank.*') || Request::is('bankdeposit') ? 'mm-show' : ''); ?>">

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view bank')): ?>
                <li><a href="<?php echo e(route('bank.index')); ?>"
                        class="<?php echo e(request()->routeIs('bank.*') ? 'active' : ''); ?>">Bank List</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view bank transaction')): ?>
                <li><a href="<?php echo e(url('bankdeposit')); ?>" class="<?php echo e(Request::is('bankdeposit') ? 'active' : ''); ?>">
                        Bank Transaction</a></li>
            <?php endif; ?>

        </ul>
    </li>
<?php endif; ?>

<?php
    $user = auth()->user();
?>

<?php if(
    $user->hasAnyPermission([
        'view current stock',
        'view damage stock',
        'view product summery',
        'view daily summery',
        'view daily sale report',
        'view daily product sale report',
        'view retail sale report',
        'view retail products sale report',
        'view opening stock report',
        'view sale return report',
        'view collection report',
        'view staff collection report',
        'view purchase report',
        'view purchase product report',
        'view purchase return report',
        'view purchase product return report',
        'view claim report',
        'view damage report',
        'view damage return report',
        'view payment report',
        'view commission report',
        'view expense report',
        'view salary report',
        'view borrow report',
        'view profit report',
        'view customer due ledger report',
        'view staff due ledger report',
        'view company setting',
        'view database backup',
        'view daily sales data',
        'view monthly sale report',
        'view last 8 days sale',
        'view purchase history',
        'view sale history',
        'view best sellers',
        'view market info',
        'view low stock',
        'view main dashboard',
        'view bank balance',
        'view daily sale',
        'view retail sale',
        'view whole sale',
    ])): ?>
    <li class="<?php echo e(Request::is('*report*') || Request::is('current-stock') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-bug"></i>
            <span class="nav-label">Reports</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level <?php echo e(Request::is('*report*') || Request::is('current-stock') ? 'mm-show' : ''); ?>">

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view current stock')): ?>
                <li><a href="<?php echo e(url('current-stock')); ?>"
                        class="<?php echo e(Request::is('current-stock') ? 'active' : ''); ?>">Current Stock</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view damage stock')): ?>
                <li><a href="<?php echo e(url('damage-stock-report')); ?>"
                        class="<?php echo e(Request::is('damage-stock-report') ? 'active' : ''); ?>">Damage Stock</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view product summery')): ?>
                <li><a href="<?php echo e(url('product-summery')); ?>"
                        class="<?php echo e(Request::is('product-summery') ? 'active' : ''); ?>">Product Summary</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view daily summery')): ?>
                <li><a href="<?php echo e(url('daily-summery')); ?>"
                        class="<?php echo e(Request::is('daily-summery') ? 'active' : ''); ?>">Daily Summary</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view daily sale report')): ?>
                <li><a href="<?php echo e(url('daily-sale-report')); ?>"
                        class="<?php echo e(Request::is('daily-sale-report') ? 'active' : ''); ?>">Daily Sale Report</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view daily product sale report')): ?>
                <li><a href="<?php echo e(url('daily-sale_product-report')); ?>"
                        class="<?php echo e(Request::is('daily-sale_product-report') ? 'active' : ''); ?>">Daily Sale Product
                        Report</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view retail sale report')): ?>
                <li><a href="<?php echo e(url('local-sale-report')); ?>"
                        class="<?php echo e(Request::is('local-sale-report') ? 'active' : ''); ?>">Retail Sale Report</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view retail products sale report')): ?>
                <li><a href="<?php echo e(url('local-sale_product-report')); ?>" class="<?php echo e(Request::is('local-sale_product-report') ? 'active' : ''); ?>">Retail Sale Product
                        Report</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view opening stock report')): ?>
                <li><a href="<?php echo e(url('opening-stock-report')); ?>"
                        class="<?php echo e(Request::is('opening-stock-report') ? 'active' : ''); ?>">Opening Stock Report</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view sale return report')): ?>
                <li><a href="<?php echo e(url('sale-return-report')); ?>"
                        class="<?php echo e(Request::is('sale-return-report') ? 'active' : ''); ?>">Sale Return Report</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view collection report')): ?>
                <li><a href="<?php echo e(url('collection-report')); ?>"
                        class="<?php echo e(Request::is('collection-report') ? 'active' : ''); ?>">Collection Report</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view staff collection report')): ?>
                <li><a href="<?php echo e(url('staff-collection-report')); ?>"
                        class="<?php echo e(Request::is('staff-collection-report') ? 'active' : ''); ?>">Staff Collection Report</a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view purchase report')): ?>
                <li><a href="<?php echo e(url('purchase-report')); ?>"
                        class="<?php echo e(Request::is('purchase-report') ? 'active' : ''); ?>">Purchase Report</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view purchase product report ')): ?>
                <li><a href="<?php echo e(url('purchaseproductreport')); ?>"
                        class="<?php echo e(Request::is('purchaseproductreport') ? 'active' : ''); ?>">Purchase Product Report</a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view purchase return report')): ?>
                <li><a href="<?php echo e(url('purchase-return-report')); ?>"
                        class="<?php echo e(Request::is('purchase-return-report') ? 'active' : ''); ?>">Purchase Return Report</a>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view purchase product return report')): ?>
                <li><a href="<?php echo e(url('purchase-return-product-report')); ?>"
                        class="<?php echo e(Request::is('purchase-return-product-report') ? 'active' : ''); ?>">Purchase Return
                        Product Report</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view claim report')): ?>
                <li><a href="<?php echo e(url('claim-report')); ?>"
                        class="<?php echo e(Request::is('claim-report') ? 'active' : ''); ?>">Claim Report</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view damage report')): ?>
                <li><a href="<?php echo e(url('damage-report')); ?>"
                        class="<?php echo e(Request::is('damage-report') ? 'active' : ''); ?>">Damage Report</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view damage return report')): ?>
                <li><a href="<?php echo e(url('damage-return-report')); ?>"
                        class="<?php echo e(Request::is('damage-return-report') ? 'active' : ''); ?>">Damage Return Report</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view payment report')): ?>
                <li><a href="<?php echo e(url('payment-report')); ?>"
                        class="<?php echo e(Request::is('payment-report') ? 'active' : ''); ?>">Payment Report</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view commission report')): ?>
                <li><a href="<?php echo e(url('commission-report')); ?>"
                        class="<?php echo e(Request::is('commission-report') ? 'active' : ''); ?>">Commission Report</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view expense report')): ?>
                <li><a href="<?php echo e(url('expense-report')); ?>"
                        class="<?php echo e(Request::is('expense-report') ? 'active' : ''); ?>">Expense Report</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view salary report')): ?>
                <li><a href="<?php echo e(url('salary-report')); ?>"
                        class="<?php echo e(Request::is('salary-report') ? 'active' : ''); ?>">Salary Report</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view borrow report')): ?>
                <li><a href="<?php echo e(url('borrow-report')); ?>"
                        class="<?php echo e(Request::is('borrow-report') ? 'active' : ''); ?>">Borrow Report</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view profit report')): ?>
                <li><a href="<?php echo e(url('profit-report')); ?>"
                        class="<?php echo e(Request::is('profit-report') ? 'active' : ''); ?>">Income Statement</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view customer due ledger report')): ?>
                <li><a href="<?php echo e(url('customer-ledger-report')); ?>"
                        class="<?php echo e(Request::is('customer-ledger-report') ? 'active' : ''); ?>">Customer Due/Ledger
                        Report</a></li>
            <?php endif; ?>

            <li><a href="<?php echo e(url('customer-due-report')); ?>"
                    class="<?php echo e(Request::is('customer-due-report') ? 'active' : ''); ?>">Customer Due
                    Report</a></li>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view staff due ledger report')): ?>
                <li><a href="<?php echo e(url('staff-ledger-report')); ?>"
                        class="<?php echo e(Request::is('staff-ledger-report') ? 'active' : ''); ?>">Staff Due/Ledger Report</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view product filter report')): ?>
                <li><a href="<?php echo e(url('product-filter-report')); ?>"
                        class="<?php echo e(Request::is('product-filter-report') ? 'active' : ''); ?>">Product Filter</a></li>
            <?php endif; ?>

        </ul>
    </li>
<?php endif; ?>


<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view company setting', 'view database backup'])): ?>
    <li class="<?php echo e(request()->routeIs('setting') || Request::is('databasebackup') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-cog"></i>
            <span class="nav-label">Accounting</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level <?php echo e(request()->routeIs('setting') || Request::is('databasebackup') ? 'mm-show' : ''); ?>">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view product filter report')): ?>
                <li><a href="<?php echo e(url('balance-sheet')); ?>"
                        class="<?php echo e(Request::is('balance-sheet') ? 'active' : ''); ?>">Balance Sheet</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view product filter report')): ?>
                <li><a href="<?php echo e(url('trial-balance')); ?>"
                        class="<?php echo e(Request::is('trial-balance') ? 'active' : ''); ?>">Trial Balance</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view product filter report')): ?>
                <li><a href="<?php echo e(url('journals')); ?>"
                        class="<?php echo e(Request::is('journals') ? 'active' : ''); ?>">Journal</a></li>
            <?php endif; ?>
        </ul>
    </li>
<?php endif; ?>


<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view company setting', 'view database backup'])): ?>
    <li class="<?php echo e(request()->routeIs('setting') || Request::is('databasebackup') ? 'active open' : ''); ?>">
        <a href="javascript:;">
            <i class="sidebar-item-icon fa fa-cog"></i>
            <span class="nav-label">Settings</span>
            <i class="arrow la la-angle-right"></i>
        </a>
        <ul class="nav-2-level <?php echo e(request()->routeIs('setting') || Request::is('databasebackup') ? 'mm-show' : ''); ?>">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view company setting')): ?>
                <li><a href="<?php echo e(route('setting')); ?>" class="<?php echo e(request()->routeIs('setting') ? 'active' : ''); ?>">Company
                        Settings</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view database backup')): ?>
                <li><a href="<?php echo e(url('databasebackup')); ?>"
                        class="<?php echo e(Request::is('databasebackup') ? 'active' : ''); ?>">Database Backup</a></li>
            <?php endif; ?>
        </ul>
    </li>
<?php endif; ?>

<style>
    .search-container {
        position: relative;
        margin-right: 15px;
    }

    .sidebar-search-menu {
        border-bottom: 1px solid #eee;
        margin-bottom: 10px;
    }

    .no-results {
        padding: 10px 20px;
        color: #888;
        font-style: italic;
        text-align: center;
    }
</style>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/msparents/resources/views/admin/english_sidebar.blade.php ENDPATH**/ ?>