@extends('layouts.app', [
  'activePage' => 'forcecoin.about.index',
  'menuParent' => 'forcecoin-about',
  'breadcrumbs' => 'forcecoin-about'
])

@section('content')
    <div class="content">
        <h1>Fields about</h1>
        @if(Session::has('success'))
            <div class="alert alert-success" role="alert">
                {{ Session::get('success') }}
            </div>
        @endif
        @include('forcecoin.about.partial.create-translations-fields')
        @include('forcecoin.about.partial.edit-translations-fields')

        @include('forcecoin.about.partial.table-translations', [
            'translations' => $translations,
            'attribute' => 'content'
        ])

        @if(count($translations) > 1)
            <hr class="badge-danger">
        @endif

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
