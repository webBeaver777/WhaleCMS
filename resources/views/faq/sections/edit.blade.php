@extends('layouts.app', [
    'class' => 'faq-page',
    'activePage' => 'faq.sections.index',
    'title' => __('Edit Section'),
    'menuParent' => 'faq'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Edit Section</h4>
                        </div>
                        <div class="card-body">
                            @include('alerts.faq-success')
                            @include('alerts.faq-error')

                            <form method="POST" action="{{ route('faq.sections.update', ['section' => $faqSection]) }}">
                                @csrf
                                @method('PUT')

                                <div class="form-group">
                                    <label>Section Name</label>
                                    <input type="text" name="section" class="form-control" value="{{ old('section', $faqSection->getSection('en')) }}"

                                           required>
                                    @error('section')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary">Update</button>
                                <a href="{{ route('faq.sections.index') }}" class="btn btn-secondary">Back</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
