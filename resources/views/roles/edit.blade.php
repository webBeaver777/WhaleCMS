@extends('layouts.app', [
  'class' => 'roles-page',
  'classPage' => 'roles-page',
  'activePage' => 'roles.edit',
  'title' => __('Редактировать роли'),
  'menuParent' => 'roles',
  'breadcrumbs' => 'roles / edit'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">{{ __('Roles') }}</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 text-right mb-3">
                                    <a href="{{route('user.role.index')}}"
                                       class="btn btn-sm btn-primary">{{ __('Вернутся к списку') }}</a>
                                </div>
                            </div>
                            <form class="form-horizontal" method="post"
                                  action="{{route('user.role.update', $userRole->id)}}"
                                  enctype="multipart/form-data">
                                @method('post')
                                @csrf
                                <div class="table-responsive m-0 h-100" id="users-table">
                                    <table id="datatables" class="table table-striped table-no-bordered table-hover"
                                           style="display:none">
                                        <thead class="text-primary">
                                        <th>
                                            {{ __('Name') }}
                                        </th>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td>
                                                <input class="form-control" type="text" name="name"
                                                       placeholder=""
                                                       value="{{$userRole->name}}" required>
                                            </td>

                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="row">
                                    <div class="card-footer ml-auto mr-auto">
                                        <button type="submit" class="btn">{{ __('Сохранить') }}</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function () {
            $('#datatables').fadeIn(1100);
            $('#datatables').DataTable({
                "pagingType": "full_numbers",
                "lengthMenu": [
                    [10, 25, 50, -1],
                    [10, 25, 50, "All"]
                ],
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search users",
                },
                "columnDefs": [
                    {"orderable": false, "targets": 6},
                ],
            });
        });
    </script>
@endpush
