@extends('layouts.app', [
  'class' => 'testimonial-video-page',
  'classPage' => 'testimonial-video-page',
  'activePage' => 'testimonial-video',
  'title' => __('Testimonial Video'),
  'menuParent' => 'testimonial',
  'breadcrumbs' => 'testimonial'
])

@section('content')
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('Создать Видео-отзыв') }}</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 text-right">
                                <a href="{{ route('testimonial-video.index') }}"
                                   class="btn btn-sm btn-primary">{{ __('Вернутся к списку') }}</a>
                            </div>
                        </div>
                        <form class="form-horizontal" method="POST" id="contest-form"
                              action="{{ route('testimonial-video.update', $testimonial_video->id)}}"
                              enctype="multipart/form-data"
                        >
                            @method('PUT')
                            @csrf
                            <div class="row">
                                <div class="col-md-4 ml-auto mr-auto">
                                    <ul class="nav nav-pills nav-pills-primary ">
                                        <li class="nav-item form-group text-center ">
                                            <a class="nav-link active" data-toggle="tab" href="#link3">
                                                {{ __('Английский язык') }}
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div id="dateFields" style="display: none;">
                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Дата ивента') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <input class="form-control" id="dateEvent" type="text" name="date_event"
                                                   placeholder="yyyy-mm-dd" data-provide="datepicker"
                                                   value="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <label class="col-sm-2 col-form-label">{{ __('Приоритет') }}</label>
                                <div class="col-sm-7">
                                    <div class="form-group">
                                        <select id="priority" class="selectpicker" data-size="7" data-style="btn btn-primary"
                                                name="priority">
                                            <option value="0" @if(!$testimonial_video->priority) selected @endif>{{ __('Нет') }}</option>
                                            <option value="1" @if($testimonial_video->priority) selected @endif>{{ __('Да') }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-content tab-space pt-0">
                                <div class="tab-pane active" id="link3">
                                    <div class="row">
                                        <label class="col-sm-2 col-form-label">{{ __('Название') }}</label>
                                        <div class="col-sm-7">
                                            <div class="form-group">
                                                <input class="form-control" type="text" name="title"
                                                       placeholder="Введите название"
                                                       value="{{$testimonial_video->title}}" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-sm-2 col-form-label">{{ __('Описание') }}</label>
                                        <div class="col-sm-7">
                                            <div class="form-group">
                                                <textarea name="description" class="form-control" id="description">{{$testimonial_video->description}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-sm-2 col-form-label">{{ __('Имя') }}</label>
                                        <div class="col-sm-7">
                                            <div class="form-group">
                                                <input class="form-control" type="text" name="person_name"
                                                       placeholder="Введите название"
                                                       value="{{$testimonial_video->person_name}}" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-sm-2 col-form-label">{{ __('Ссылка на видео') }}</label>
                                        <div class="col-sm-7">
                                            <div class="form-group">
                                                <input class="form-control" type="text" name="video_link"
                                                       placeholder="Введите название"
                                                       value="{{$testimonial_video->video_link}}" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-sm-2 col-form-label">{{ __('Рейтинг') }}</label>
                                        <div class="col-sm-7">
                                            <div class="form-group">
                                                <input class="form-control" type="number" name="rating"
                                                       placeholder="Введите название"
                                                       value="{{$testimonial_video->rating}}" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label for="feature_image"
                                               class="col-sm-2 col-form-label">{{ __('Изображение Видео-отзыв EN') }}</label>
                                        <div class="col-sm-7">
                                            <div class="fileinput fileinput-new text-center"
                                                 data-provides="fileinput">
                                                <div class="fileinput-new thumbnail">
                                                    @if($testimonial_video->image_desktop)
                                                        <img
                                                            src="{{ $testimonial_video->image_desktop }}"
                                                            alt="..." id="img_upload">
                                                    @else
                                                    <img src="{{ asset('black') }}/img/image_placeholder.jpg"
                                                         alt="..." id="img_upload">
                                                    @endif
                                                </div>
                                                <div class="fileinput-preview fileinput-exists thumbnail"></div>
                                                <div>
                                                    <div>
                                                        <input class="form-control" type="file" name="image"
                                                           value="">
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="card-footer ml-auto mr-auto">
                                    <button type="submit" class="btn">{{ __('Save') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
