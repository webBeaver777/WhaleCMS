@extends('layouts.app', [
  'activePage' => 'content.roadmap.index',
  'menuParent' => 'roadmap',
  'breadcrumbs' => 'roadmap'
])

@section('content')
    <div class="content">
        <h1>Roadmap</h1>
        @if(Session::has('success'))
            <div class="alert alert-success" role="alert">
                {{ Session::get('success') }}
            </div>
        @endif
        @include('content.roadmap.partial.create-modal')
        @include('content.roadmap.partial.update-modal')
        @if($roadmap->count() > 0)
        <table class="table">
            <thead>
            <tr>
                <th class="text-center">#</th>
                <th>Title</th>
                <th>Date</th>
                <th>Quarterly date</th>
                <th>Sort id</th>
                <th class="text-right">Done</th>
                <th class="text-right">Edit\Delete</th>
            </tr>
            </thead>
            <tbody>
            @foreach($roadmap as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td><span class="text-success">{{ $item->title }}</span></td>
                    <td>{{ $item->date ?? 'No date'}}</td>
                    <td>{{ $item->quarterly_date ?? 'No quarterly date' }}</td>
                    <td>{{ $item->sort_id }}</td>
                    <td class="text-right">{{ $item->done ? 'True' : 'False' }}</td>
                    <td class="td-actions text-right d-flex justify-content-end">
                        <button type="button" rel="tooltip"
                                class="btn btn-success btn-sm btn-icon mr-1 show-roadmap"
                                data-toggle="modal"
                                data-target="#updateRoadmapModal"
                                roadmap-id="{{ $item->id }}"
                        >
                            <i class="tim-icons icon-settings"></i>
                        </button>
                        <form method="POST" action="{{ route('content.roadmap.destroy', $item->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" rel="tooltip" class="btn btn-danger btn-sm btn-icon">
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
        <div class="d-flex justify-content-center">{{ $roadmap->links() }}</div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function () {
            setTimeout(function () {
                $(".alert").remove();
            }, 2500);

            $('.datetimepicker').datepicker({
                dateFormat: 'yy-mm-dd',
                autoclose: true,
            })

            $('form').submit(function () {
                $(this).find('button[type="submit"]').prop('disabled', true);
            });
        });
    </script>
@endpush
