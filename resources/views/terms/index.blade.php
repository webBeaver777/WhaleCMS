@extends('layouts.app', [
  'activePage' => 'terms.index',
  'menuParent' => 'terms',
  'breadcrumbs' => 'terms'
])

@section('content')
    <div class="content">
        @if(Session::has('success'))
            <div class="alert alert-success" role="alert">
                {{ Session::get('success') }}
            </div>
        @endif
        <div class="row">
            @foreach($terms as $term)
                <div class="col-12">
                    <div class="card" style="width: 30rem;">
                        <div class="card-body">
                            <a href="{{ route('content.terms.show', ['term' => $term['id']]) }}" type="button" rel="tooltip"
                               class="btn btn-success btn-sm d-flex justify-content-center">Edit languages
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
