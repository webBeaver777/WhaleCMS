@extends('layouts.app', [
  'class' => 'post-page',
  'classPage' => 'post-page',
  'activePage' => 'post.edit',
  'title' => __('Редактировать пост'),
  'menuParent' => 'post',
  'breadcrumbs' => 'post / edit'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('Редактировать пост') }}</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <a href="{{ route('post.index') }}"
                                       class="btn btn-sm btn-primary">{{ __('Вернутся к списку') }}</a>
                                </div>
                            </div>
                            <form class="form-horizontal" id="contest-form"
                                  action="{{ route('post.update', $post->id)}}" method="post"
                                  enctype="multipart/form-data">
                                @method('PUT')
                                @csrf
                                <div class="row">
                                    <div class="col-md-4 ml-auto mr-auto">
                                        <ul class="nav nav-pills nav-pills-primary ">
                                            <li class="nav-item form-group text-center ">
                                                <a class="nav-link active" data-toggle="tab" href="#link1">
                                                    {{ __('Английский язык') }}
                                                </a>
                                            </li>
                                            <li class="nav-item form-group text-center">
                                                <a class="nav-link" data-toggle="tab" href="#link2">
                                                    {{ __('Русский язык') }}
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                {{-- Title --}}
                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Title') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <input class="form-control" name="title" type="text" value="{{ $post->title }}" required>
                                        </div>
                                    </div>
                                </div>

                                {{-- Description --}}
                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Description') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <input class="form-control" name="description" type="text" value="{{ $post->description }}" required>
                                        </div>
                                    </div>
                                </div>

                                {{-- Keywords --}}
                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Keywords') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <input class="form-control" name="keywords" type="text" value="{{ $post->keywords }}" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <label class="col-sm-2 col-form-label" for="flexCheckDefault">
                                        Archive
                                    </label>
                                    <div class="form-group col-lg-3 col-md-6 col-sm-3" style="margin-top: 0.5rem">
                                        <input name="is_archive" type="checkbox" value="true" id="flexCheckDefault" {{ $post->is_archive ? 'checked' : '' }}>
                                    </div>
                                </div>
                                @if($post->publication_at)
                                <div class="row" id="publicationDatepicker">
                                    <label class="col-sm-2 col-form-label" for="publicationAt">
                                        Выберите дату
                                    </label>
                                    <input
                                        class="form-control col-lg-3 col-md-6 col-sm-3 ml-3"
                                        id="publicationAt"
                                        placeholder="yyyy-mm-dd"
                                        name="publication_at"
                                        type="text"
                                        value="{{ $post->publication_at }}"
                                    >
                                    <small class="text-sm-center ml-3 text-danger">Время публикации привязано к зоне GMT3</small>
                                </div>
                                @endif
                                <div class="row pt-3">
                                    <label class="col-sm-2 col-form-label">{{ __('Тип') }}</label>
                                    <div class="form-group col-lg-3 col-md-6 col-sm-3">
                                        <select id="type" class="selectpicker" data-size="7" data-style="btn btn-primary"
                                                title="{{ __('Выбрать') }}" name="type" required>
                                            <option value="{{\App\Models\Post::EVENTS_TYPE}}"
                                                    @if(\App\Models\Post::EVENTS_TYPE == $post->type) selected @endif>{{\App\Models\Post::EVENTS_TYPE}}</option>
                                            <option value="{{\App\Models\Post::NEWS_TYPE}}"
                                                    @if(\App\Models\Post::NEWS_TYPE == $post->type) selected @endif>{{\App\Models\Post::NEWS_TYPE}}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row pt-3">
                                    <label class="col-sm-2 col-form-label">{{ __('Категория') }}</label>
                                    <div class="form-group col-lg-3 col-md-6 col-sm-3">
                                        <select id="category" class="selectpicker" data-size="7" data-style="btn btn-primary"
                                                title="{{ __('Выбрать') }}" name="categories[]"  multiple="multiple"  required>
                                            {{-- @foreach($categories as $category)
                                                <option value="{{$category->id}}"
                                                        @if(in_array($category->id, $post->categories)) selected @endif>{{$category->name}}
                                                    / {{$category->name_ru}}</option>
                                            @endforeach --}}
                                            @foreach($categories as $category)
                                                <option value="{{$category->id}}"
                                                        @if($post->categories()->where('categories.id', '=', $category->id)->first()) selected @endif>{{$category->name}}
                                                    / {{$category->name_ru}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Дата создания') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <input class="form-control" type="date" name="date" value="{{$post->created_at->format('Y-m-d')}}">
                                        </div>
                                    </div>
                                </div>
                                @if(\App\Models\Post::EVENTS_TYPE == $post->type)
                                    <div id="dateFields" style="display: block;">
                                @else
                                    <div id="dateFields" style="display: none;">
                                @endif
                                        <div class="row">
                                            <label class="col-sm-2 col-form-label">{{ __('Дата ивента') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input class="form-control" id="dateEvent" type="text" name="date_event"
                                                            placeholder="yyyy-mm-dd" data-provide="datepicker"
                                                            value="{{$post->date_event}}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Избранное') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <select id="is_favorite" class="selectpicker" data-size="7" data-style="btn btn-primary"
                                                    title="{{ __('Избранное') }}" name="is_favorite">

                                                    <option value="0"
                                                            @if(!$post->is_favorite) selected @endif>{{ __('Нет') }}</option>

                                                    <option value="1"
                                                            @if($post->is_favorite) selected @endif>{{ __('Да') }}</option>

                                            </select>
                                        </div>
                                    </div>
                                </div>
                                            @if($post->comments_count + $post->answers_count)
                                            <hr>
                                            <div class="row">
                                                <div class="col-sm-2">
                                                    <h4 class="text-right">
                                                        Комментарии
                                                    </h4>
                                                </div>
                                                <div class="col-sm-7">
                                                    <a href="{{ route('posts.comments', $post) }}">
                                                        {{$post->comments_count + $post->answers_count}}
                                                    </a>
                                                </div>
                                            </div>
                                            @endif
                                <hr>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Просмотры') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <input class="form-control" disabled="disabled" id="views" type="number" value="{{$post->views}}">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Добавить') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <input class="form-control" name="views_add" id="views_add" type="number">
                                        </div>
                                    </div>
                                </div>
                                <hr>

                                <div class="tab-content tab-space pt-0">
                                    <div class="tab-pane active" id="link1">
                                        <div class="row">
                                            <label class="col-sm-2 col-form-label">{{ __('Название EN') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="name"
                                                           placeholder="Введите название"
                                                           value="{{$post->name}}" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label class="col-sm-2 col-form-label">{{ __('Описание EN') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                            <textarea name="body" class="post-body"
                                                      id="post-body">{{$post->body}}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label for="feature_image"
                                                   class="col-sm-2 col-form-label">{{ __('Изображение поста EN') }}</label>
                                            <div class="col-sm-7">
                                                <div class="fileinput fileinput-new text-center"
                                                     data-provides="fileinput">
                                                    <div class="fileinput-new thumbnail">
                                                        @if($post->img)
                                                            <img
                                                                src="{{ $post->img }}"
                                                                alt="..." id="img_upload">
                                                        @else
                                                            <img src="{{ asset('black') }}/img/image_placeholder.jpg"
                                                                 alt="..." id="img_upload">
                                                        @endif
                                                    </div>
                                                    <div class="fileinput-preview fileinput-exists thumbnail"></div>
                                                    <div>
                    <span data-inputid="feature_image" class="popup_selector btn btn-rose btn-round btn-file">
                      {{ __('Выбрать изображение') }}
                      <input type="text" name="img" id="feature_image" value="{{$post->img}}" readonly/>
                    </span>
                                                        <a href="#pablo"
                                                           class="btn btn-danger btn-round fileinput-exists"
                                                           data-dismiss="fileinput"><i
                                                                class="fa fa-times"></i> {{ __('Удалить') }}</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="card-footer ml-auto mr-auto">
                                                <button type="submit" class="btn">{{ __('Сохранить') }}</button>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="tab-pane" id="link2">
                                        <div class="row">
                                            <label class="col-sm-2 col-form-label">{{ __('Название RU') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="name_ru"
                                                           placeholder="Введите название"
                                                           value="{{$post->name_ru}}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label class="col-sm-2 col-form-label">{{ __('Описание RU') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                            <textarea name="body_ru" class="post-body"
                                                      id="post-body-ru">{{$post->body_ru}}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label for="feature_image_ru"
                                                   class="col-sm-2 col-form-label">{{ __('Изображение поста RU') }}</label>
                                            <div class="col-sm-7">
                                                <div class="fileinput fileinput-new text-center"
                                                     data-provides="fileinput">
                                                    <div class="fileinput-new thumbnail">
                                                        @if($post->img_ru)
                                                            <img
                                                                src="{{ $post->img_ru }}"
                                                                alt="..." id="img_upload_ru">
                                                        @else
                                                            <img src="{{ asset('black') }}/img/image_placeholder.jpg"
                                                                 alt="..." id="img_upload_ru">
                                                        @endif
                                                    </div>
                                                    <div class="fileinput-preview fileinput-exists thumbnail"></div>
                                                    <div>
                    <span data-inputid="feature_image_ru" class="popup_selector btn btn-rose btn-round btn-file">
                      {{ __('Выбрать изображение') }}
                      <input type="text" name="img_ru" id="feature_image_ru" value="{{$post->img_ru}}" readonly/>
                    </span>
                                                        <a href="#pablo"
                                                           class="btn btn-danger btn-round fileinput-exists"
                                                           data-dismiss="fileinput"><i
                                                                class="fa fa-times"></i> {{ __('Удалить') }}</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="card-footer ml-auto mr-auto">
                                                <button type="submit" class="btn">{{ __('Сохранить') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function elFinderBrowser(callback, value, meta) {
            tinymce.activeEditor.windowManager.openUrl({
                title: 'File Manager',
                url: "{{route('elfinder.tinymce5')}}",
                /**
                 * On message will be triggered by the child window
                 *
                 * @param dialogApi
                 * @param details
                 * @see https://www.tiny.cloud/docs/ui-components/urldialog/#configurationoptions
                 */
                onMessage: function (dialogApi, details) {
                    if (details.mceAction === 'fileSelected') {
                        const file = details.data.file;

                        // Make file info
                        const info = file.name;

                        // Provide file and text for the link dialog
                        if (meta.filetype === 'file') {
                            callback(file.url, {text: info, title: info});
                        }

                        // Provide image and alt text for the image dialog
                        if (meta.filetype === 'image') {
                            callback(file.url, {alt: info});
                        }

                        // Provide alternative source and posted for the media dialog
                        if (meta.filetype === 'media') {
                            callback(file.url);
                        }

                        dialogApi.close();
                    }
                }
            });
        }
    </script>
    <script>
        ClassicEditor
            .create(document.querySelector('#post-body'))
            .catch(error => {
                console.error(error);
            });
        ClassicEditor
            .create(document.querySelector('#post-body-ru'))
            .catch(error => {
                console.error(error);
            });
    </script>
@endsection

@push('js')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.full.min.js"></script>
        <script>

        let publicationAt = $('#publicationAt');
        publicationAt.datetimepicker({
            minDate: new Date()
        })

        document.getElementById('type').addEventListener('change', function() {
            var categorySelect = document.getElementById('type');
            var dateFields = document.getElementById('dateFields');
            var dateEvent = document.getElementById('dateEvent');
            console.log(categorySelect.value);
            if (categorySelect.value === 'events') {
                dateFields.style.display = 'block';
                dateEvent.required = true;
            } else {
                dateFields.style.display = 'none';
                dateEvent.required = false;
            }

            var dateEvent = $('#dateEvent');
            dateEvent.datepicker({
                dateFormat: 'yy-mm-dd', // Формат даты
                autoclose: true, // Автоматическое закрытие календаря после выбора даты
                clearBtn: true, // Кнопка очистки выбранной даты
                maxViewMode: 3, // Максимальный режим представления календаря (до месяца)
            }).on('change', function (e) {
                var startVal = dateEvent.val().replace(/\//g, '-');
                var form = $('#contest-form');
                form.find(dateEvent).val(startVal);
            });
        });
    </script>
@endpush
