@extends('layouts.Access')

@section('content')
<div class="panel-header panel-header-sm panel-header-custom"></div>
<!-- DataTable -->
<div class="content content-custom">
    <div class="card">
        <div class="card-header">
          <h5 class="">Manage <b>{{ $access->name }}</b> Routes</h5>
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
                            <th >S/no</th>
                            <th>Name</th>
                            <th>Route</th>
                            <th>Description</th>
                        <th class="disabled-sorting">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($routes as $item)
                        <tr>
                            <td>{{ $i }}</td>
                            <td class="font-w600">
                                @if(is_object($item->route))
                                    {{ $item->route->name }}
                                @endif
                            </td>
                            <td class="font-w600">
                                @if(is_object($item->route))
                                    {{ $item->route->controller.'@'.$item->route->method }}
                                @endif
                            </td>
                            <td class="d-none d-sm-table-cell">
                                @if(is_object($item->route))
                                    {!! $item->route->description !!}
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
                </tbody>
                  {{ $routes->links() }}
            </table>

        </div>
    </div>
</div>
@endsection

