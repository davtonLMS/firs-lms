@extends('layouts.Access')
@section('content')
<div class="panel-header panel-header-sm panel-header-custom"></div>
<!-- DataTable -->
<div class="content content-custom">
    <div class="card">
        <div class="card-header">
          <h5 class="title">Manage Modules</h5>
          <hr>
          <div class="row">
              <div class="col-sm-5">
                  <a href="<?php echo url('access/add'); ?>" class="btn btn-default btn-sm">Add Module</a>
              </div>
                <div class="col-sm-6">
                    <!-- <a href="#" class="btn btn-default btn-sm">States</a> -->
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
                            <th>S/No</th>
                            <th>Name</th>
                        <th>Routes Count</th>
                        <th>Role Access Count</th>
                        <th class="disabled-sorting">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($routes as $item)
                        <tr>
                            <td class="font-w600">{{ $i }}</td>
                            <td class="font-w600">{{ $item->name }}</td>
                            <td class=" d-sm-table-cell">
                                @if(is_object($item->accessRoute))
                                    {{ $item->accessRoute->count() }}
                                @endif
                            </td>
                            <td class=" d-sm-table-cell">
                                @if(is_object($item->routes))
                                    {{ $item->routes->count() }}
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="dropdown">
                                      <button type="button" class="btn btn-secondary dropdown-toggle" id="btnGroupVerticalDrop3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Manage</button>
                                    <ul class="dropdown-menu  dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink1">
                                        <a class="dropdown-item" href="{{ url('access/edit/'.$item->id) }}">
                                            <i class="fa fa-fw fa-bell"></i>Edit
                                        </a>
                                        <a class="dropdown-item" href="{{ url('access/assignroute/'.$item->id) }}">
                                            <i class="fa fa-fw fa-envelope"></i>Map To Routes
                                        </a>
                                        <a class="dropdown-item" href="{{ url('access/routes/'.$item->id) }}">
                                            <i class="fa fa-fw fa-envelope"></i>View Routes
                                        </a>
                                        <a class="dropdown-item" onclick="return confirm('Are you sure?');" href="{{ url('delete/access/'.$item->id) }}">
                                            <i class="fa fa-fw fa-trash"></i>Delete
                                        </a>
                                    </ul>
                                </span>
                            </td>
                        </tr>
                        <?php $i++; ?>
                @endforeach

                {{ $routes->links() }}

                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection

