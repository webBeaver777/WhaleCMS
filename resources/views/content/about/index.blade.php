@extends('layouts.app', [
  'activePage' => 'content.about.index',
  'menuParent' => 'about',
  'breadcrumbs' => 'about'
])

@section('content')
    <div class="content">
        @if(Session::has('success'))
            <div class="alert alert-success" role="alert">
                {{ Session::get('success') }}
            </div>
        @endif
        <div class="row">
            @foreach($blocks as $about)
                <div class="col-12">
                    <div class="card" style="width: 30rem;">
                        <div class="card-body">
                            <h4 class="card-title text-uppercase text-primary">{{ $about }}</h4>
                            @foreach($translations as $translation)
                                @if(substr($about, -1) == $translation->translatable_id)
                                    <p class="card-text mb-3">{{ $translation->text }}</p>
                                @endif
                            @endforeach
                            <a href="{{ route('content.about.show', $about) }}" type="button" rel="tooltip"
                               class="btn btn-success btn-sm d-flex justify-content-center">Edit languages
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
