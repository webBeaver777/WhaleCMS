@extends('layouts.app', [
    'class' => 'admin-management-page',
    'activePage' => 'admin.management.create',
    'title' => __('Create Administrator'),
    'menuParent' => 'admin'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Create Administrator</h4>
                        </div>
                        <div class="card-body">
                            <form method="post" action="{{ route('admin.management.store') }}">
                                @csrf

                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text"
                                           class="bg-dark form-control @error('name') is-invalid @enderror"
                                           name="name"
                                           value="{{ old('name') }}"
                                           placeholder="Enter name">
                                    @error('name')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email"
                                           class="bg-dark form-control @error('email') is-invalid @enderror"
                                           name="email"
                                           value="{{ old('email') }}"
                                           placeholder="Enter email">
                                    @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Account</label>
                                    <input type="text"
                                           class="bg-dark form-control @error('account') is-invalid @enderror"
                                           name="account"
                                           value="{{ old('account') }}"
                                           placeholder="Enter account">
                                    @error('account')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Role</label>
                                    <select name="role_id"
                                            class="bg-dark form-control @error('role_id') is-invalid @enderror"
                                            style="color: white;">
                                        <option value="">Select Role</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->id }}"
                                                    {{ old('role_id') == $role->id ? 'selected' : '' }}
                                                    class="bg-dark">
                                                {{ $role->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('role_id')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password"
                                           class="bg-dark form-control @error('password') is-invalid @enderror"
                                           name="password"
                                           placeholder="Enter password">
                                    @error('password')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Confirm Password</label>
                                    <input type="password"
                                           class="bg-dark form-control"
                                           name="password_confirmation"
                                           placeholder="Confirm password">
                                </div>

                                <div class="form-group mt-4">
                                    <button type="submit" class="btn btn-primary mr-2">Create</button>
                                    <a href="{{ route('admin.management.index') }}" class="btn btn-secondary">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <style>
        .form-control {
            color: white !important;
        }
        .form-control:focus {
            color: white !important;
        }
        select option {
            background-color: #27293D !important;
            color: white !important;
        }
    </style>
@endpush