@extends('layouts.app', [
  'class' => 'testimonial-video-page',
  'classPage' => 'testimonial-video-page',
  'activePage' => 'testimonial-video.index',
  'title' => __('Testimonial Video'),
  'menuParent' => 'testimonial',
  'breadcrumbs' => 'testimonial'
])

@section('content')
<div class="content">
    <div class="container-fluid">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 mb-5">
                    <div class="card ">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('Видео-отзывы') }}</h3>
                        </div>
                        <div class="row">
                            <div class="col-12 text-right mb-3 d-flex">

                                <a href="{{ route('testimonial-video.index') }}" class="btn btn-sm{{ url()->current() === route('testimonial-video.index') ? ' btn-primary' : '' }}">Все</a>

                                <a href="{{ route('testimonial-video.priority') }}" class="btn btn-sm ml-2{{ url()->current() === route('testimonial-video.priority') ? ' btn-primary' : '' }}">Приоритетные</a>

                                <a href="{{ route('testimonial-video.create') }}"
                                   class="btn btn-sm btn-primary ml-auto">{{ __('Добавить Видео-отзыв') }}</a>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col search-col" style="max-width: 304px">
                                <form>
                                    <input type="text" class="form-control" id="inlineFormInputGroup-Search"
                                           placeholder="{{ __('Поиск') }}" name="search" value="{{$search ?? ''}}" required/>
                                    <button id="inlineFormInputGroup-SearchButton" class="btn" style="display: flex; margin-top: -0.1px">
                                        <span class="info-box-text" style="margin-left: -20px">Поиск</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table tablesorter">
                                    <thead class=" text-primary">
                                    <tr>
                                        <th style="width: 5%">
                                            <form action="{{ route('testimonial-video.index') }}" method="get">
                                                @csrf
                                                @method('GET')
                                                <input type='hidden' name="sortBy" value="asc">
                                                <input type='hidden' name="sortColumn" value="id">
                                                <button type="submit" class="hidden-button">ID <b class="caret"></b></button>
                                            </form>
                                        </th>
                                        <th>
                                            <form action="{{ route('testimonial-video.index') }}" method="get">
                                                @csrf
                                                @method('GET')
                                                <input type='hidden' name="sortBy" value="asc">
                                                <input type='hidden' name="sortColumn" value="title">
                                                <button type="submit" class="hidden-button">{{ __('Название') }} <b class="caret"></b></button>
                                            </form>
                                        </th>
                                        <th>
                                            <form action="{{ route('testimonial-video.index') }}" method="get">
                                                @csrf
                                                @method('GET')
                                                <input type='hidden' name="sortBy" value="asc">
                                                <input type='hidden' name="sortColumn" value="person_name">
                                                <button type="submit" class="hidden-button">{{ __('Имя') }}  <b class="caret"></b></button>
                                            </form>
                                        </th>
                                        <th>
                                            <form action="{{ route('testimonial-video.index') }}" method="get">
                                                @csrf
                                                @method('GET')
                                                <input type='hidden' name="sortBy" value="asc">
                                                <input type='hidden' name="sortColumn" value="creator_name">
                                                <button type="submit" class="hidden-button">{{ __('Имя создателя') }}  <b class="caret"></b></button>
                                            </form>
                                        </th>
                                        <th>
                                            <form action="{{ route('testimonial-video.index') }}" method="get">
                                                @csrf
                                                @method('GET')
                                                <input type='hidden' name="sortBy" value="asc">
                                                <input type='hidden' name="sortColumn" value="created_at">
                                                <button type="submit" class="hidden-button">{{ __('Дата создания') }}  <b class="caret"></b></button>
                                            </form>
                                        </th>
                                        <th>
                                            <form action="{{ route('testimonial-video.index') }}" method="get">
                                                @csrf
                                                @method('GET')
                                                <input type='hidden' name="sortBy" value="asc">
                                                <input type='hidden' name="sortColumn" value="priority">
                                                <button type="submit" class="hidden-button">{{ __('Приоритет') }}  <b class="caret"></b></button>
                                            </form>
                                        </th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($videoTestimonials as $videoTestimonial)
                                        <tr>
                                            <td>{{$videoTestimonial->id}}</td>
                                            <td>{{substr($videoTestimonial->title, 0, 15)}}</td>
                                            <td>{{$videoTestimonial->person_name}}</td>
                                            <td>{{$videoTestimonial->creator->name}}</td>
                                            <td>{{$videoTestimonial->created_at->format('d-m-Y H:i')}}</td>
                                            <td>
                                                <form  class="form-horizontal" method="POST" id="contest-form-{{$videoTestimonial->id}}"
                                                       action="{{ route('testimonial-video.update-priority', $videoTestimonial->id)}}"
                                                       enctype="multipart/form-data">
                                                    @method('PUT')
                                                    @csrf
                                                    <select id="priority" class="selectpicker" data-size="7" data-style="btn btn-primary"
                                                            name="priority" onchange="updatePriority({{$videoTestimonial->id}})" data-formId="contest-form-{{$videoTestimonial->id}}">
                                                        <option value="0" @if(!$videoTestimonial->priority) selected @endif>{{ __('Нет') }}</option>
                                                        <option value="1" @if($videoTestimonial->priority) selected @endif>{{ __('Да') }}</option>
                                                    </select>
                                                </form>
                                            </td>
                                            <td class="d-flex justify-content-end">
                                                <a href="{{ route('testimonial-video.edit', $videoTestimonial->id) }}"
                                                   class="btn btn-info btn-sm"><i class="fas fa-pencil-alt"></i>
                                                    {{ __('Редактировать') }}</a>
                                                <form action="{{ route('testimonial-video.destroy', $videoTestimonial->id) }}" method="post">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="button" class="btn btn-danger btn-sm ml-2 delete-btn"
                                                            data-original-title="" title=""
                                                            onclick="confirm('{{ __("Are you sure you want to delete this video testimonial?") }}') ? this.parentElement.submit() : ''">
                                                        <i class="fas fa-trash"></i> {{ __('Удалить') }}
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
    <script>
        function updatePriority(id) {
            document.getElementById("contest-form-" + id).submit()
        }

        document.addEventListener("DOMContentLoaded", function() {
            var sortButtons = document.querySelectorAll(".hidden-button");
            sortButtons.forEach(function(button) {
                button.addEventListener("click", function(e) {
                    e.preventDefault();
                    var url = new URL(window.location.href);
                    var searchParams = url.searchParams;

                    var currentSortBy = searchParams.get("sortBy");
                    var currentSortColumn = searchParams.get("sortColumn");
                    var btnColumn = this.previousElementSibling;
                    var inputId = btnColumn.value;
                    var newSortBy = "asc";

                    if (currentSortBy === "asc" && currentSortColumn === inputId) {
                        newSortBy = "desc";
                    }

                    searchParams.set("sortBy", newSortBy);
                    searchParams.set("sortColumn", inputId);
                    let search = $('#inlineFormInputGroup-Search').val()
                    if (search) {
                        searchParams.set("search", search);
                    }
                    var newUrl = url.origin + url.pathname + "?";
                    searchParams.forEach(function(value, key) {
                        newUrl += encodeURIComponent(key) + "=" + encodeURIComponent(value) + "&";
                    });
                    newUrl = newUrl.slice(0, -1);
                    // console.log(inputId);
                    history.replaceState(null, null, newUrl);
                    document.location.href = newUrl;
                });
            });


        });
        $(document).ready(function () {

            $('#inlineFormInputGroup-SearchButton').click(function() {
                let search = $('#inlineFormInputGroup-Search').val()

                var url = new URL(window.location.href);
                var searchParams = url.searchParams;

                var currentSortBy = searchParams.get("sortBy");
                var currentSortColumn = searchParams.get("sortColumn");

                searchParams.set("search", search);
                if (currentSortBy) {
                    searchParams.set("sortBy", currentSortBy);
                    searchParams.set("sortColumn", currentSortColumn);
                }

                var newUrl = url.origin + url.pathname + "?";
                searchParams.forEach(function(value, key) {
                    newUrl += encodeURIComponent(key) + "=" + encodeURIComponent(value) + "&";
                });
                newUrl = newUrl.slice(0, -1);
                // console.log(inputId);
                history.replaceState(null, null, newUrl);
                document.location.href = newUrl;
            })

        })
    </script>
@endpush
