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
                        <th>Old Values</th>
                        <th>New Values</th>
                    </tr>
                </thead>
                <tbody>
                        @for($i=0; $i < $count; $i++)
                        <tr>
                            <td class="font-w600">
                                @if(is_array($old_values))
                                    {{ key($old_values) }}
                                @endif
                            </td>
                            <td class="font-w600">
                                @if(is_array($new_values))
                                    {{ key($new_values).':: '.$new_values[key($new_values)] }}
                                @endif
                            </td>
                        </tr>
                            <?php next($old_values); next($new_values); ?>
                        @endfor
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection

