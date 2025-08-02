@extends('layouts.app', [
  'class' => 'forcecoin-about-page',
  'classPage' => 'forcecoin-about-page',
  'activePage' => 'forcecoin.about-page.index',
  'title' => __('Force coin About'),
  'menuParent' => 'forcecoin-about',
  'breadcrumbs' => 'forcecoin-about'
])

@section('content')
    <div class="content">
        @if(Session::has('success'))
            <div class="alert alert-success" role="alert">
                {{ Session::get('success') }}
            </div>
        @endif
        <div class="container-fluid">
            <h1>About</h1>
            @include('forcecoin.about.partials.create-modal')
            @if($about->count() > 0)
                <table class="table">
                    <thead>
                    <tr>
                        <th class="text-center">#</th>
                        <th>Content</th>
                        <th class="text-right">Edit\Delete</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($about as $item)
                        <tr>
                            <td class="text-center">{{$item->id}}</td>
                            <td>{{$item->content}}</td>
                            <td class="td-actions text-right d-flex justify-content-end">
                                <a href="{{ route('forcecoin.about.show', ['about' =>$item]) }}" type="button" rel="tooltip"
                                   class="btn btn-success btn-sm d-flex justify-content-center">Edit languages
                                </a>
                                <form method="POST" action="{{ route('forcecoin.about.destroy', $item->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" rel="tooltip" class="btn btn-danger btn-sm btn-icon"
                                            onclick="return confirm('{{ __("Are you sure you want to delete this about?") }}');">
                                        <i class="tim-icons icon-simple-remove"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @else
                <h4 class="d-flex justify-content-center">Записи отсутствуют</h4>
            @endif
            <div class="d-flex justify-content-center">{{ $about->links() }}</div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function () {
            setTimeout(function () {
                $(".alert").remove();
            }, 2500);

            $('form').submit(function () {
                $(this).find('button[type="submit"]').prop('disabled', true);
            });
        });
    </script>
@endpush
