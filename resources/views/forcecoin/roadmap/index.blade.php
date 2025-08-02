@extends('layouts.app', [
  'class' => 'forcecoin-roadmap-page',
  'classPage' => 'forcecoin-roadmap-page',
  'activePage' => 'forcecoin.froadmapaq-page.index',
  'title' => __('Force coin Roadmap'),
  'menuParent' => 'forcecoin-roadmap',
  'breadcrumbs' => 'forcecoin-roadmap'
])

@section('content')
    <div class="content">
        @if(Session::has('success'))
            <div class="alert alert-success" role="alert">
                {{ Session::get('success') }}
            </div>
        @endif
        <div class="container-fluid">
            <h1>Roadmap</h1>
{{--            @include('forcecoin.roadmap.partials.create-modal')--}}
            @if($roadmaps->count() > 0)
                <table class="table">
                    <thead>
                    <tr>
                        <th class="text-center">#</th>
                        <th>Name</th>
                        <th>Progress</th>
                        <th>Color</th>
                        <th>Quarterly Date</th>
                        <th>Sort id</th>
                        <th>Point text</th>
                        <th>Items</th>
                        <th class="text-right">Edit\Delete</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($roadmaps as $roadmap)
                        <tr>
                            <td class="text-center">{{$roadmap->id}}</td>
                            <td>{{$roadmap->name}}</td>
                            <td>{{$roadmap->progress}}</td>
                            <td>{{$roadmap->color}}</td>
                            <td>{{$roadmap->quarterly_date}}</td>
                            <td>{{$roadmap->sort_id}}</td>
                            <td>{{$roadmap->point_text}}</td>
                            <td>
                                {{ $roadmap->items }}
                            </td>
                            <td class="td-actions text-right d-flex justify-content-end">
                                <a href="{{ route('forcecoin.roadmap.show', ['roadmap' =>$roadmap]) }}" type="button" rel="tooltip"
                                   class="btn btn-success btn-sm d-flex justify-content-center">Edit languages
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @else
                <h4 class="d-flex justify-content-center">Записи отсутствуют</h4>
            @endif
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
