@extends('layouts.app', [
  'activePage' => 'about.index',
  'menuParent' => 'about',
  'breadcrumbs' => 'about'
])

@section('content')
    <div class="content">
        <h1>Fields about</h1>
        @if(Session::has('success'))
            <div class="alert alert-success" role="alert">
                {{ Session::get('success') }}
            </div>
        @endif
        @include('content.about.partial.create-translations-fields')
        @include('content.about.partial.edit-translations-fields')

        @include('content.about.partial.table-translations', [
            'translations' => $translations,
            'attribute' => 'title'
        ])

        @if(count($translations) > 1)
            <hr class="badge-danger">
        @endif

        @include('content.about.partial.table-translations', [
            'translations' => $translations,
            'attribute' => 'content'
        ])
    </div>
@endsection

@push('js')
    <script>
        $('form').submit(function () {
            $(this).find('button[type="submit"]').prop('disabled', true);
        });

        setTimeout(function () {
            $(".alert").remove();
        }, 2500);
    </script>
@endpush
