@extends('admin.layout.Site')

@section('content')
<div class="panel-header panel-header-sm panel-header-custom"></div>
<!-- DataTable -->
<div class="content content-custom">
    <div class="card">
        <div class="card-header">
          <h5 class="">Manage <b>{{ $role->name }}</b> Permissions</h5>
          <hr>
          <div class="row">
                <div class="col-sm-6">

                </div>
                <div class="col-sm-6">
                </div>
          </div>
        </div>

        <div class="card-body">

            <div class="toolbar">
                <!--        Here you can write extra buttons/actions for the toolbar              -->
            </div>
            <table id="datatable#" class="table table-striped table-bordered" cellspacing="0" width="100%" style="    margin-bottom: 151px;">
                <thead>
                    <tr>
                         <!-- <th >##</th> -->
                            <th>Role</th>
                            <th>Route Name</th>
                            <th>Action</th>
                            <th>Description</th>
                        <th class="disabled-sorting">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($routes as $item)
                        <tr>
                            <td class="font-w600">
                                @if(is_object($item->role))
                                    {{ $item->role->name }}
                                @endif
                            </td>
                            <td class="font-w600">
                                @if(is_object($item->permission))
                                    {{ $item->permission->name }}
                                @endif
                            </td>
                            <td class="">
                                @if(is_object($item->permission))
                                    {{ $item->permission->controller.'@'.$item->permission->method }}
                                @endif
                            </td>
                            <td class="d-none d-sm-table-cell">
                                @if(is_object($item->permission))
                                    {!! $item->permission->description !!}
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="dropdown">
                                      <button type="button" class="btn btn-secondary dropdown-toggle" id="btnGroupVerticalDrop3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Manage</button>
                                    <ul class="dropdown-menu  dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink1">
                                        <a class="dropdown-item" href="{{ url('access/edit/'.$item->id) }}">
                                            <i class="fa fa-fw fa-bell"></i>Edit Record
                                        </a>
                                        <a class="dropdown-item" href="{{ url('permission/assign/'.$item->id) }}">
                                            <i class="fa fa-fw fa-envelope"></i>Assign Permission
                                        </a>
                                        <a class="dropdown-item" href="{{ url('permission/roles/'.$item->id) }}">
                                            <i class="fa fa-fw fa-envelope"></i>View Role Access
                                        </a>
                                        <a class="dropdown-item" onclick="return confirm('Are you sure?');" href="{{ url('delete/permission/'.$item->id) }}">
                                            <i class="fa fa-fw fa-trash"></i>Delete
                                        </a>
                                    </ul>
                                </span>
                            </td>
                        </tr>
                @endforeach
                </tbody>
                  {{ $routes->links() }}
            </table>

        </div>
    </div>
</div>
@endsection

