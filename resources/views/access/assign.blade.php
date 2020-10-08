@extends('admin.layout.Site')

@section('content')
            <!-- End Navbar -->
            <div class="panel-header panel-header-sm panel-header-custom">
                <!-- <canvas id="bigDashboardChart"></canvas> -->
            </div>


            <!-- Stacked Form | Horizontal Form -->
            <div class="content content-custom">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card ">
                            <div class="card-header ">
                                <h4 class="card-title">Set Permission</h4>
                            </div>

                            <form action="" method="post" enctype="multipart/form-data">

                            <div class="card-body ">
                                    <label>Route Name</label>
                                    <div class="form-group">
                                        <input type="text" name="title" value="" class="form-control" disabled="" >
                                    </div>


                                    <label>Route Description </label>
                                    <div class="form-group">
                                        <input type="text" name="slug" value="" class="form-control" value="" disabled="" >
                                    </div>


                                    <label>Allow Update Permission</label>
                                    <div class="form-group">
                                        <select name="update_permission" required="" class="form-control" style="width:100%" >
                                                    <option value="0">Do not allow</option>
                                                    <option value="1">Allow</option>
                                        </select>

                                    </div>


                                    <label>Role</label>
                                    <div class="form-group">
                                        <select name="role_id[]" id="" class="select2" multiple style="width:100%" >
                                                    <option value="">Please select</option>
                                                    <option value="0">All Roles</option>
                                                    <?php foreach($roles as $item){ ?>
                                                    <option
                                                    value="<?php echo $item->id; ?>" ><?php echo $item->name; ?></option>
                                                    <?php  } ?>
                                        </select>

                                    </div>



                            </div>
                            <div class="card-footer ">
                                <button type="submit" class="btn btn-fill btn-danger">Save</button>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
@endsection
