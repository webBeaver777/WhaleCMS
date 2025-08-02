@extends('layouts.app', [
  'activePage' => 'forcecoin.roadmap.index',
  'menuParent' => 'forcecoin-roadmap',
  'breadcrumbs' => 'forcecoin-roadmap'
])

@section('content')
    <div class="content">
        <h1>Fields roadmap</h1>
        @if(Session::has('success'))
            <div class="alert alert-success" role="alert">
                {{ Session::get('success') }}
            </div>
        @endif

        @include('forcecoin.roadmap.partial.edit-static-data')

        @include('forcecoin.roadmap.partial.create-translations-fields')
        @include('forcecoin.roadmap.partial.edit-translations-fields')


        @include('forcecoin.roadmap.partial.table-translations', [
            'translations' => $translations,
            'attribute' => 'name'
        ])

        @if(count($translations) > 1)
            <hr class="badge-danger">
        @endif

        @include('forcecoin.roadmap.partial.table-translations', [
            'translations' => $translations,
            'attribute' => 'point_text'
        ])
        @include('forcecoin.roadmap.partial.table-translations', [
            'translations' => $translations,
            'attribute' => 'items'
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
