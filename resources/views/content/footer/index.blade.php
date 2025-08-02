@extends('layouts.app', [
  'activePage' => 'content.footer.index',
  'menuParent' => 'footer',
  'breadcrumbs' => 'footer'
])

@section('content')
    <div class="content mb-5">
        <h1>Footer content</h1>
        <div id="footer-alert">
            @if(Session::has('success'))
                <div class="alert alert-success" role="alert">
                    {{ Session::get('success') }}
                </div>
            @endif
        </div>
        @include('content.footer.partial.menu', ['footer' => $footer])
        @include('content.footer.partial.social', ['footer' => $footer])
        @include('content.footer.partial.service-info', ['footer' => $footer])
        @include('content.footer.partial.all-rights', ['footer' => $footer])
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
