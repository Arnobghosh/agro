
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title"> Damage Stock</h5>
                <a href="<?php echo e(route('damage-return.create')); ?>" class="btn btn-primary btn-sm mb-10"> Damage Return</a>
            </div>
            <div class="card-body">
                <?php echo $__env->make('components/alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="purchase_table">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Company</th>
                                <th>Product</th>
                                <th>Purchase Price</th>
                                <th>Available Quantity</th>
                                <th>Total Value</th>
                            </tr>
                        </thead>

                    </table>
                </div>
            </div>
        </div>


    </div>
    <!-- END: Page content-->
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
    <script type="text/javascript">
        $('#purchase_table').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            destroy: true,
            ajax: {
                url: "<?php echo e(route('DamageStock')); ?>",
                type: 'GET',
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'company.company_name',
                    name: 'company.company_name'
                },
                {
                    data: 'product.product_name',
                    name: 'product.product_name'
                },
                {
                    data: 'purchase_price',
                    name: 'purchase_price',
                    render: data => parseFloat(data || 0).toFixed(2)
                },
                {
                    data: 'available_quantity',
                    name: 'available_quantity'
                },
                {
                    data: 'total_value',
                    name: 'total_value',
                }
            ]
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/damage/damage_stock.blade.php ENDPATH**/ ?>