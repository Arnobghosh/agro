
<?php $__env->startSection('content'); ?>
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Customer List</h5>
                <div>
                    <a href="<?php echo e(route('customer.create')); ?>" class="btn btn-primary btn-sm mb-10">Add Customer</a>
                    <a href="<?php echo e(route('customer.import-form')); ?>" class="btn btn-danger btn-sm mb-10">Import Customer</a>
                </div>
            </div>
            <div class="card-body">
                <br>
                <?php echo $__env->make('components/alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="dt-customers">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Date</th>
                                <th>Created By</th>
                                <th>Area</th>
                                <th>Name</th>
                                <th>Mobile Number</th>
                                <th>Address</th>
                                <th>Due</th>
                                <th>Status</th>
                                <th>Action</th>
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
    <script>
        var table = $('#dt-customers').DataTable({
            processing: true,
            responsive: true,
            serverSide: true,
            destroy: true,
            ajax: {
                url: "<?php echo e(route('customer.index')); ?>",
                type: 'GET',
                cache: false,
                data: function(d) {

                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    searchable: false,
                    orderable: false,
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                    render: function(data) {
                        // Convert the date string to a JavaScript Date object
                        var dateObject = new Date(data);
                        // Format the date using desired format
                        var formattedDate = $.datepicker.formatDate('dd-mm-yy', dateObject);
                        // Get hours and minutes
                        var hours = dateObject.getHours();
                        var minutes = ('0' + dateObject.getMinutes()).slice(-2);
                        // Set AM or PM
                        var ampm = hours >= 12 ? 'PM' : 'AM';
                        // Convert hours from 24-hour to 12-hour format
                        hours = hours % 12;
                        hours = hours ? hours : 12; // Handle midnight (0 hours)
                        // Combine date, time, and AM/PM
                        var formattedDateTime = formattedDate + ' ' + hours + ':' + minutes + ' ' +
                            ampm; // Example: 20-03-2024 03:30 PM
                        return formattedDateTime;
                    }
                },
                {
                    data: 'added_by.name',
                    name: 'added_by.name',
                    render: function(data, type, row) {
                        return data ? data : '';
                    }
                },
                {
                    data: 'area.name',
                    name: 'area.name',
                    render: function(data, type, row) {
                        return data ? data : '';
                    }
                },
                {
                    data: 'full_name',
                    name: 'full_name'
                },
                {
                    data: 'mobile',
                    name: 'mobile'
                },
                {
                    data: 'address',
                    name: 'address'
                },
                {
                    data: 'due_amount',
                    name: 'due_amount',
                    render: function(data, type, row) {
                        let amount = parseFloat(data);
                        return isNaN(amount) ? '0.00' : amount.toFixed(2);
                    }
                },
                {
                    data: 'main_status',
                    name: 'main_status',
                    className: 'text-center',
                    searchable: false,
                    orderable: false,
                },
                {
                    data: 'action',
                    name: 'action',
                    className: 'text-center'
                }
            ],
            lengthMenu: [
                [25, 100, 500, 1000, 2000, -1], // Values
                [25, 100, 500, 1000, 2000, 'All'] // Display labels
            ],
            pageLength: 25, // Default page length

        });


        $('body').on('click', '.tableDelete', function() {

            var id = $(this).data('id');

            Swal.fire({
                title: "Are you sure?",
                text: "Do you want to delete this customer? You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {

                    // Show loading state
                    Swal.fire({
                        title: 'Deleting...',
                        text: 'Please wait while we delete the customer.',
                        icon: 'info',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    var url = "<?php echo e(route('customer.destroy', ['customer' => ':id'])); ?>".replace(':id', id);

                    $.ajax({
                        url: url,
                        type: 'DELETE',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {

                            if (response.status == "success") {
                                Swal.fire({
                                    title: 'Deleted!',
                                    text: response.message || 'Customer has been deleted successfully.',
                                    icon: 'success',
                                    confirmButtonColor: '#3085d6',
                                    timer: 2000,
                                    timerProgressBar: true
                                }).then(() => {
                                    // Reload DataTable instead of entire page for better UX
                                    table.ajax.reload(null, false);
                                });
                            } else {
                                Swal.fire({
                                    title: 'Error!',
                                    text: response.message || 'Failed to delete customer.',
                                    icon: 'error',
                                    confirmButtonColor: '#3085d6'
                                });
                            }

                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);

                            let errorMessage = 'Failed to delete customer.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }

                            Swal.fire({
                                title: 'Error!',
                                text: errorMessage,
                                icon: 'error',
                                confirmButtonColor: '#3085d6'
                            });
                        }
                    });

                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    Swal.fire({
                        title: 'Cancelled',
                        text: 'Customer deletion has been cancelled.',
                        icon: 'info',
                        confirmButtonColor: '#3085d6',
                        timer: 1500,
                        timerProgressBar: true
                    });
                }
            });
        });

        function changestatus(event, id) {
            var status = event.target.checked ? 'active' : 'inactive';

            var url = "<?php echo e(route('customer.changestatus', ['id' => ':id', 'status' => ':status'])); ?>";
            url = url.replace(':id', id);
            url = url.replace(':status', status);

            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.status == "success") {
                        Swal.fire(`${response.message}`, "", "success");
                    } else {
                        Swal.fire(`${response.message}`, "", "error");
                    }
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                    Swal.fire("Failed to change status", "", "error");
                }
            });
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.masterAdmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\msparents\resources\views/customer/index.blade.php ENDPATH**/ ?>