@extends('admin.layout.Site')

@section('content')
            <!-- End Navbar -->
            <div class="panel-header panel-header-sm panel-header-custom">
                <!-- <canvas id="bigDashboardChart"></canvas> -->
            </div>
           

            <!-- Stacked Form | Horizontal Form -->
            <div class="content content-custom">
                <div class="row">
                    <div class="col-md-8">
                        <div class="card ">
                            <div class="card-header ">
                                <h4 class="card-title">Edit Permission</h4>
                            </div>

                            <form action="" method="post" enctype="multipart/form-data">
                                @csrf

                            <div class="card-body ">
                                    <label>Name</label>
                                    <div class="form-group">
                                        <input type="text" name="name" value="{{ $permission->name }}" class="form-control" >
                                    </div>


                                    <label>Key</label>
                                    <div class="form-group">
                                        <input type="text" name="key" value="{{ $permission->key }}" class="form-control" >
                                    </div>


                                    <label>Controller</label>
                                    <div class="form-group">
                                        <input type="text" name="controller" value="{{ $permission->controller }}" class="form-control" >
                                    </div>


                                    <label>Method</label>
                                    <div class="form-group">
                                        <input type="text" name="method" value="{{ $permission->method }}" class="form-control" >
                                    </div>


                                    <label>Description</label>
                                    <div class="form-group">
                                        <textarea name="description" data-provide="markdown" rows="15" cols="50" class="tinymce">{{ $permission->description }}</textarea>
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