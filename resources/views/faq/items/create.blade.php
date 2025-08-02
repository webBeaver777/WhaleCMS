@extends('layouts.app', [
    'class' => 'faq-page',
    'activePage' => 'faq.sections.items.index',
    'title' => __('Create Question'),
    'menuParent' => 'faq'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">New Question for {{ $section->getSection('en') }}</h4>
                        </div>
                        <div class="card-body">
                            @include('alerts.faq-success')
                            @include('alerts.faq-error')

                            <form method="POST" action="{{ route('faq.sections.items.store',
                            $section) }}">
                                @csrf

                                <div class="form-group">
                                    <label>Question (English)</label>
                                    <input type="text"
                                           name="question"
                                           class="form-control @error('question') is-invalid @enderror"
                                           value="{{ old('question') }}"
                                           required>
                                    @error('question')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Answer (English)</label>
                                    <textarea name="answer"
                                              class="form-control @error('answer') is-invalid @enderror"
                                              rows="4"
                                              required>{{ old('answer') }}</textarea>
                                    @error('answer')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Sort Order</label>
                                    <input type="number"
                                           name="sort_order"
                                           class="form-control @error('sort_order') is-invalid @enderror"
                                           value="{{ old('sort_order', 1) }}">
                                </div>

                                <button type="submit" class="btn btn-primary mr-2">Save</button>
                                <a href="{{ route('faq.sections.items.index', $section) }}"
                                   class="btn btn-secondary">Back</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
