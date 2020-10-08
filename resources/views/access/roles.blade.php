@extends('admin.layout.Site')

@section('content')
<div class="panel-header panel-header-sm panel-header-custom"></div>
<!-- DataTable -->
<div class="content content-custom">
    <div class="card">
        <div class="card-header">
          <h5 class="title">Roles Management</h5>
          <hr>
          <div class="row">
                <div class="col-sm-3">
                    <a href="{{ url('addrole') }}" class="btn btn-default btn-sm">Add Role</a>
                    <a href="{{ url('user/add') }}" class="btn btn-default btn-sm">Add User</a>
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
                            <th>Name</th>
                            <th>Slug</th>
                        <th>User Count</th>
                        <th>Access Count</th>
                        <th class="disabled-sorting">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records as $item)
                        <tr>
                            <td class="font-w600">{{ $item->name }}</td>
                            <td class="font-w600">{{ $item->slug }}</td>
                            <td class="">
                                @if(is_object($item->users))
                                    {{ $item->users->count() }}
                                @endif
                            </td>
                            <td class="">
                                @if(is_object($item->accessRoles))
                                    {{ $item->accessRoles->count() }}
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="dropdown">
                                      <button type="button" class="btn btn-secondary dropdown-toggle" id="btnGroupVerticalDrop3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Manage</button>
                                    <ul class="dropdown-menu  dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink1">
                                        <!-- <a class="dropdown-item" href="{{ url('admin/role/edit/'.$item->id) }}">
                                            <i class="fa fa-fw fa-bell"></i>Edit Record
                                        </a> -->
                                        <a class="dropdown-item" href="{{ url('role/assignperm/'.$item->id) }}">
                                            <i class="fa fa-fw fa-envelope"></i>Assign Permissions
                                        </a>
                                        <a class="dropdown-item" href="{{ url('role/access/'.$item->id) }}">
                                            <i class="fa fa-fw fa-envelope"></i>View Role Access
                                        </a>
                                    </ul>
                                </span>
                            </td>
                        </tr>
                @endforeach



                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

