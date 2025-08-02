@extends('layouts.app', [
    'class' => 'faq-page',
    'activePage' => 'faq.sections.create',
    'title' => __('Create Section'),
    'menuParent' => 'faq'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">New Section</h4>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('faq.sections.store') }}">
                                @csrf
                                <div class="form-group">
                                    <label>Section Name</label>
                                    <input type="text" name="section" class="form-control" required>
                                </div>
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary mr-2">Save</button>
                                    <a href="{{ route('faq.sections.index') }}" class="btn btn-secondary">Back</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection