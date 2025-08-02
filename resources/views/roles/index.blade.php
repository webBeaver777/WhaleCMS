@extends('layouts.app', ['activePage' => 'roles.index', 'menuParent' => 'laravel', 'titlePage' => __('User Management'), 'breadcrumbs' => 'roles / create'])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">{{ __('Users') }}</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 text-right mb-3">
                                    <a href="{{ route('user.role.create') }}"
                                       class="btn btn-sm btn-primary">{{ __('Add role') }}</a>
                                </div>
                            </div>
                            <div class="table-responsive m-0 h-100" id="users-table">
                                <table id="datatables" class="table table-striped table-no-bordered table-hover"
                                       style="display:none">
                                    <thead class="text-primary">
                                    <th>
                                        {{ __('ID') }}
                                    </th>
                                    <th>
                                        {{ __('Name') }}
                                    </th>
                                    <th class="text-right">
                                        {{ __('Actions') }}
                                    </th>
                                    </thead>
                                    <tbody>
                                    @foreach($userRoles as $user)
                                        <tr>
                                            <td>
                                                {{ $user->id }}
                                            </td>
                                            <td>
                                                {{ $user->name }}
                                            </td>
                                            <td class="td-actions text-right">
                                                @if($user->name !== \App\Models\UserRole::ROLE_SUPER_ADMIN)
                                                <form action="{{ route('user.role.delete', $user) }}" method="post">
                                                    @csrf
                                                    @method('delete')
                                                    <a href="{{ route('acl.edit', $user) }}"
                                                       class="btn btn-link btn-warning btn-icon btn-sm edit"><i
                                                            class="tim-icons icon-settings"></i></a>
                                                        <a href="{{ route('user.role.edit', $user) }}"
                                                           class="btn btn-link btn-warning btn-icon btn-sm edit"><i
                                                                    class="tim-icons icon-pencil"></i></a>
                                                        <button type="button"
                                                                class="btn btn-link btn-danger btn-icon btn-sm remove"
                                                                data-original-title="" title=""
                                                                onclick="confirm('{{ __("Are you sure you want to delete this user?") }}') ? this.parentElement.submit() : ''">
                                                            <i class="tim-icons icon-simple-remove"></i>
                                                        </button>
                                                </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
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
