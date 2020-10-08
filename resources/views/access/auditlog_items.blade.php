@extends('admin.layout.Site')

@section('content')
<div class="panel-header panel-header-sm panel-header-custom"></div>
<!-- DataTable -->
<div class="content content-custom">
    <div class="card">
        <div class="card-header">
          <h5 class="">Models Audit List</h5>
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
                            <th>S/No</th>
                            <th>User</th>
                            <th>Role</th>
                            <th>Event</th>
                            <th>Url</th>
                            <th>Datetime</th>
                        <th class="disabled-sorting">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php $i=setRow($page_count); ?>
                    @foreach($records as $item)
                        <tr>
                            <td class="font-w600">{{ $i }}</td>
                            <td class="font-w600">
                                @if(is_object($item->user))
                                    {{ $item->user->firstname.' '.$item->user->lastname }}
                                @endif
                            </td>
                            <td class="font-w600">
                                @if(is_object($item->user))
                                    @if(is_object($item->user->role))
                                        {{ $item->user->role->name }}
                                    @endif
                                @endif
                            </td>
                            <td class="font-w600">{{ $item->event }}</td>
                            <td class="font-w600">{{ $item->url }}</td>
                            <td class="font-w600">{{ date('jS M, Y g:ia', strtotime($item->created_at)) }}</td>
                            <td class="text-center">
                                <span class="dropdown">
                                      <button type="button" class="btn btn-secondary dropdown-toggle" id="btnGroupVerticalDrop3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Manage</button>
                                    <ul class="dropdown-menu  dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink1">
                                        <a class="dropdown-item" href="{{ url('auditlog/details/'.$item->id) }}">
                                            <i class="fa fa-fw fa-bell"></i>View Details
                                        </a>
                                    </ul>
                                </span>
                            </td>
                        </tr>
                        <?php $i++; ?>
                @endforeach
                </tbody>
            </table>
            {{ $records->links() }}

        </div>
    </div>
</div>
@endsection

