@extends('layouts.app', [
  'activePage' => 'forcecoin.faq.index',
  'menuParent' => 'forcecoin-faq',
  'breadcrumbs' => 'forcecoin-faq'
])

@section('content')
    <div class="content">
        <h1>Fields faq</h1>
        @if(Session::has('success'))
            <div class="alert alert-success" role="alert">
                {{ Session::get('success') }}
            </div>
        @endif
        @include('forcecoin.faq.partial.create-translations-fields')
        @include('forcecoin.faq.partial.edit-translations-fields')

        @include('forcecoin.faq.partial.table-translations', [
            'translations' => $translations,
            'attribute' => 'question'
        ])

        @if(count($translations) > 1)
            <hr class="badge-danger">
        @endif

        @include('forcecoin.faq.partial.table-translations', [
            'translations' => $translations,
            'attribute' => 'answer'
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
