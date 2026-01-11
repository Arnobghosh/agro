
<?php $__env->startSection('content'); ?>
<div class="page-content fade-in-up">
    <!-- BEGIN: Page heading-->
    <div class="page-heading">
        <div class="page-breadcrumb">
            <h1 class="page-title">Local Sale Reports</h1>
        </div>
    </div>
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-body">

                <?php echo $__env->make('components.alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


            <form class=" form-success mb-4" method="post">
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="">From <span class="material-icons" style="color: red;font-size: 10px;">star_rate</span></label>
                            <div class="md-form m-0">
                                <input class="form-control datetimepicker_5" value="<?php echo e(date('d-m-Y')); ?>" type="text" id="from_date" name="from_date" placeholder="Select date" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="">To <span class="material-icons" style="color: red;font-size: 10px;">star_rate</span></label>
                            <div class="md-form m-0">
                                <input class="form-control datetimepicker_5" type="text" id="to_date" name="to_date" value="<?php echo e(date('d-m-Y')); ?>" placeholder="Select date" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="">Select Customer</label>
                            <div class="md-form m-0">
                                <select class="form-control select2_demo" name="customer_id" id="customer_id">
                                    <option value="">Select an option</option>
                                    <?php $__currentLoopData = $all_customer; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($customer->id); ?>"><?php echo e($customer->full_name); ?> -> <?php echo e($customer->mobile); ?> -> <?php echo e($customer->address ?? ""); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="">Select AddeBy</label>
                            <div class="md-form m-0">
                                <select class="form-control select2_demo" name="user_id" id="user_id">
                                    <option value="">Select an option</option>
                                    <?php $__currentLoopData = $all_user; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($user->id); ?>"><?php echo e($user->name); ?> - <?php echo e($user->email); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-1">
                        <div class="form-group">
                            <button class="btn btn-primary btn-block" id="report" type="submit" style="margin-top:28px">REPORTS</button>
                        </div>
                    </div>
                </div>
            <?php echo Form::close(); ?>

            </div>
        </div>
        <center><img src="<?php echo e(URL::to('images/12.gif')); ?>" style="display: none;" id="loader" alt=""></center>
        <span id="get_content"></span>

    </div>
    <!-- END: Page content-->
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
   <script>


     $('#report').click(function(e){
       e.preventDefault();
       var from_date    = $('#from_date').val();
       var to_date      = $('#to_date').val();
       var customer_id  = $('#customer_id').val();
       var user_id      = $('#user_id').val();


        if(from_date == ''){
                alert('Select From Date');
                return false ;
        }
        if(to_date == ''){
                alert('Select To Date');
                return false ;
        }


        $('#loader').removeAttr( 'style' );
            $.ajaxSetup({
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            'url':"<?php echo e(url('/getsalereport')); ?>",
            'type':'get',
            'dataType':'text',
            data:{
                from_date:from_date ,
                to_date:to_date ,
                customer_id:customer_id ,
                user_id:user_id,
            },
            success:function(data)
            {
                if(data =='f1'){
                    $('#loader').attr("style", "display: none;");
                }else{
                    $('#loader').attr("style", "display: none;");
                    $('#get_content').html(data);
                }
            }
        });
    });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/report/salereport.blade.php ENDPATH**/ ?>