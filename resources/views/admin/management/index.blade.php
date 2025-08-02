@extends('layouts.app', [
    'class' => 'admin-management-page',
    'activePage' => 'admin.management.index',
    'title' => __('Administrator Management'),
    'menuParent' => 'admin'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-8">
                                    <h4 class="card-title">Administrators</h4>
                                </div>
                                <div class="col-4 text-right">
                                    <a href="{{ route('admin.management.create') }}" class="btn btn-primary">Add Administrator</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
{{--                            @include('alerts.success')--}}
{{--                            @include('alerts.error')--}}

                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Account</th>
                                        <th>Role</th>
                                        <th class="text-right">Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($admins as $admin)
                                        <tr>
                                            <td>{{ $admin->name }}</td>
                                            <td>{{ $admin->email }}</td>
                                            <td>{{ $admin->account }}</td>
                                            <td>{{ $admin->userRole?->name ?? 'Role deleted' }}</td>
                                            <td class="td-actions text-right">
                                                <a href="{{ route('admin.management.edit', $admin) }}"
                                                   class="btn btn-info btn-link"
                                                   title="Edit">
                                                    <i class="tim-icons icon-pencil"></i>
                                                </a>
                                                @if($admin->userRole?->name !== 'SuperAdmin')
                                                    <form action="{{ route('admin.management.destroy', $admin) }}"
                                                          method="POST"
                                                          class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="btn btn-link"
                                                                onclick="return confirm('Are you sure you want to delete this administrator?')"
                                                                title="Delete">
                                                            <i class="tim-icons icon-simple-remove"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">No administrators found</td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-center">
                                {{ $admins->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection