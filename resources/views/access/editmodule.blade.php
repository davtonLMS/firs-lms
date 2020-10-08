@extends('admin.layout.Site')
@section('content')
            <!-- End Navbar -->
            <div class="panel-header panel-header-sm panel-header-custom">
            </div>


            <!-- Stacked Form | Horizontal Form -->
            <div class="content content-custom">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card ">
                            <div class="card-header ">
                                <h4 class="card-title">Edit Access</h4>
                            </div>

                            <form action="" method="post" enctype="multipart/form-data">
                                @csrf

                            <div class="card-body ">
                                    <label>Name</label>
                                    <div class="form-group">
                                        <input type="text" name="name" value="{{ $access->name }}" class="form-control" >
                                    </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-fill btn-danger">Save</button>
                                </div>

                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
    @endsection

