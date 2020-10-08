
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
                                        <input type="text" name="title" value="<?php echo $route->route_name; ?>" class="form-control" disabled="" >
                                    </div>


                                    <label>Route Description </label>
                                    <div class="form-group">
                                        <input type="text" name="slug" value="" class="form-control" value="<?php echo $route->route_description; ?>" disabled="" >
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
                                                    <?php foreach($role as $item){ ?>
                                                    <option 
                                                    value="<?php echo $item->role_id; ?>" ><?php echo $item->role_title; ?></option> 
                                                    <?php  } ?>
                                        </select>
                                        
                                    </div>


                                    <label>Users</label>
                                    <div class="form-group">
                                        <select name="user_id[]" id="" class="select2" multiple style="width:100%" >
                                                    <option value="">Please select</option>
                                                    <option value="0">All Users</option>
                                                    <?php foreach($users as $item){ ?>
                                                        <option value="<?php echo $item->user_id; ?>" > 
                                                            <?php echo $item->user_email; ?>
                                                        </option> 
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
                    <!-- <div class="col-md-6">
                        <div class="card ">
                            <div class="card-header ">
                                <h4 class="card-title">Horizontal Form</h4>
                            </div>
                            <div class="card-body ">
                                <form class="form-horizontal">
                                    <div class="row">
                                        <label class="col-md-3 col-form-label">Username</label>
                        
                                        <div class="col-md-9">
                                            <div class="form-group">
                                                <input type="text" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-md-3 col-form-label">Email</label>
                                        <div class="col-md-9">
                                            <div class="form-group">
                                                <input type="email" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-md-3 col-form-label">Password</label>
                        
                                        <div class="col-md-9">
                                            <div class="form-group">
                                                <input type="password" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-md-3"></label>
                        
                                        <div class="col-md-9">
                                            <div class="form-check">
                                                <label class="form-check-label">
                                                    <input class="form-check-input" type="checkbox">
                                                    <span class="form-check-sign"></span>
                                                    Remember me
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="card-footer ">
                                <div class="row">
                                    <label class="col-md-3"></label>
                                    <div class="col-md-9">
                                        <button type="submit" class="btn btn-fill btn-danger">Sign in</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>

           