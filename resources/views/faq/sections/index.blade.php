@extends('layouts.app', [
    'class' => 'faq-page',
    'activePage' => 'faq.sections.index',
    'title' => __('FAQ Sections'),
    'menuParent' => 'faq'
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
                                    <h4 class="card-title">FAQ Sections</h4>
                                </div>
                                <div class="col-4 text-right">
                                    <a href="{{ route('faq.sections.create') }}" class="btn btn-primary">Add Section</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            @include('alerts.faq-success')
                            @include('alerts.faq-error')

                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th>Section Name</th>
                                        <th>Questions</th>
                                        <th class="text-right">Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($sections as $section)
                                        <tr>
                                            <td>{{ $section->getSection('en') }}</td>
                                            <td>{{ $section->items_count }}</td>
                                            <td class="td-actions text-right">
                                                <a href="{{ route('faq.sections.items.index', $section) }}"
                                                   class="btn btn-link" title="View Questions">
                                                    <i class="tim-icons icon-bullet-list-67"></i>
                                                </a>
                                                <a href="{{ route('faq.sections.translations', $section) }}"
                                                   class="btn btn-info btn-link"
                                                   title="Edit Translations">
                                                    <i class="tim-icons icon-globe-2"></i>
                                                </a>
                                                <form action="{{ route('faq.sections.destroy', $section) }}"
                                                      method="POST"
                                                      class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="btn btn-link"
                                                            onclick="return confirm('Are you sure?')"
                                                            title="Delete">
                                                        <i class="tim-icons icon-simple-remove"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center">No sections found</td>
                                        </tr>
                                    @endforelse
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
