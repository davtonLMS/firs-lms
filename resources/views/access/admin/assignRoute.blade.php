@extends('layouts.Access')
@section('content')
            <!-- End Navbar -->
            <div class="panel-header panel-header-sm panel-header-custom"></div>

            <!-- Stacked Form | Horizontal Form -->
            <div class="content content-custom">
                <div class="row">
                    <div class="col-md-5">
                        <div class="card ">
                            <div class="card-header ">
                                <h4 class="card-title">Set Permission</h4>
                            </div>

                            <form action="" method="post" enctype="multipart/form-data">
                                @csrf

                                <div class="card-body ">
                                    <label>Module</label>
                                    <div class="form-group">
                                        <input type="text" name="title" value="{{ $access->name }}" class="form-control" disabled="" >
                                    </div>

                                    <label>Routes</label>
                                    <div class="form-group">
                                        <select name="route_id[]" id="" class="select2" multiple style="width:100%" >
                                            <option value="">Please select</option>
                                            {{--                                                    <option value="0">All Routes</option>--}}
                                            @foreach($routes as $item)
                                                <option
                                                    value="{{ $item->id }}" >
                                                    {{ $item->controller.'@'.$item->method }}
                                                </option>
                                            @endforeach
                                        </select>

                                    </div>



                                </div>
                                <div class="card-footer ">
                                    <button type="submit" class="btn btn-fill btn-danger">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="card ">
                            <div class="card-header ">
                                <h4 class="card-title">Set Permission</h4>
                            </div>

                            <table class="table table-striped table-bordered" cellspacing="0" width="100%" style="    margin-bottom: 151px;">
                                <thead>
                                <tr>
                                    <th >S/no</th>
                                    <th>Route</th>
                                    <th class="disabled-sorting">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($access_routes as $item)
                                    <tr>
                                        <td>{{ $i }}</td>
                                        <td class="font-w600">
                                            @if(is_object($item->route))
                                                {{ $item->route->controller.'@'.$item->route->method }}
                                            @endif
                                        </td>
                                        <td class="text-center">
                                <span class="dropdown">
                                      <button type="button" class="btn btn-secondary dropdown-toggle" id="btnGroupVerticalDrop3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Manage</button>
                                    <ul class="dropdown-menu  dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink1">
                                        <a class="dropdown-item" onclick="return confirm('Are you sure?');" href="{{ url('delete/access_route/'.$item->id) }}">
                                            <i class="fa fa-fw fa-trash"></i>Delete
                                        </a>
                                    </ul>
                                </span>
                                        </td>
                                    </tr>
                                    <?php $i++; ?>
                                @endforeach

                                {{ $access_routes->links() }}

                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
@endsection
