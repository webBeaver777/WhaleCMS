@extends('layouts.app', [
  'class' => 'post-page',
  'classPage' => 'post-page',
  'activePage' => 'post.create',
  'title' => __('Создать пост'),
  'menuParent' => 'post',
  'breadcrumbs' => 'post / create'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('Создать пост') }}</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <a href="{{ route('post.index') }}"
                                       class="btn btn-sm btn-primary">{{ __('Вернутся к списку') }}</a>
                                </div>
                            </div>
                            <form class="form-horizontal" method="POST" id="contest-form"
                                  action="{{ route('post.store')}}"
                                  enctype="multipart/form-data"
                            >
                                @method('POST')
                                @csrf
                                <div class="row">
                                    <div class="col-md-4 ml-auto mr-auto">
                                        <ul class="nav nav-pills nav-pills-primary ">
                                            <li class="nav-item form-group text-center ">
                                                <a class="nav-link active" data-toggle="tab" href="#link3">
                                                    {{ __('Английский язык') }}
                                                </a>
                                            </li>
                                            <li class="nav-item form-group text-center">
                                                <a class="nav-link" data-toggle="tab" href="#link4">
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
                                            <input class="form-control" name="title" type="text" required>
                                        </div>
                                    </div>
                                </div>

                                {{-- Description --}}
                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Description') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <input class="form-control" name="description" type="text" required>
                                        </div>
                                    </div>
                                </div>

                                {{-- Keywords --}}
                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Keywords') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <input class="form-control" name="keywords" type="text" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <label class="col-sm-2 col-form-label" for="flexCheckDefault">
                                        Archive
                                    </label>
                                    <input class="form-group col-lg-3 col-md-6 col-sm-3" style="margin-top: 0.7rem" name="is_archive" type="checkbox" value="true" id="flexCheckDefault">
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label" for="publication">
                                        Сделать отложенной
                                    </label>
                                    <input id="publication" type="checkbox" class="form-group col-lg-3 col-md-6 col-sm-3" style="margin-top: 0.7rem">
                                </div>
                                <div class="row" id="publicationDatepicker" style="display: none">
                                    <label class="col-sm-2 col-form-label" for="publicationAt">
                                        Выберите дату
                                    </label>
                                    <input
                                        class="form-control col-lg-3 col-md-6 col-sm-3 ml-3"
                                        id="publicationAt"
                                        placeholder="yyyy-mm-dd"
                                        name="publication_at"
                                        type="text"
                                        value=""
                                    >
                                    <small class="text-sm-center ml-3 text-danger">Время публикации привязано к зоне GMT3</small>
                                </div>

                                <div id="alertPublication"></div>

                                <div class="row pt-3">
                                    <label class="col-sm-2 col-form-label">{{ __('Тип') }}</label>
                                    <div class="form-group col-lg-3 col-md-6 col-sm-3">
                                        <select id="type" class="selectpicker" data-size="7" data-style="btn btn-primary"
                                                title="{{ __('Выбрать') }}" name="type" required>
                                            <option value="{{\App\Models\Post::EVENTS_TYPE}}">{{\App\Models\Post::EVENTS_TYPE}}</option>
                                            <option value="{{\App\Models\Post::NEWS_TYPE}}">{{\App\Models\Post::NEWS_TYPE}}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row pt-3">
                                    <label class="col-sm-2 col-form-label">{{ __('Категория') }}</label>
                                    <div class="form-group col-lg-3 col-md-6 col-sm-3">
                                        <select class="selectpicker" data-size="7" data-style="btn btn-primary"
                                                title="{{ __('Выбрать') }}" name="categories[]" id="categories" multiple="multiple" required>
                                            @foreach($categories as $category)
                                                <option value="{{$category->id}}">{{$category->name}} / {{$category->name_ru}}</option>
                                            @endforeach
                                        </select>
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
                                    <label class="col-sm-2 col-form-label">{{ __('Избранное') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <select id="is_favorite" class="selectpicker" data-size="7" data-style="btn btn-primary"
                                                     name="is_favorite">
                                                    <option value="0">{{ __('Нет') }}</option>
                                                    <option value="1">{{ __('Да') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Просмотры') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <input class="form-control" name="views_add" id="views" type="number" value="0">
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-content tab-space pt-0">
                                    <div class="tab-pane active" id="link3">
                                        <div class="row">
                                            <label class="col-sm-2 col-form-label">{{ __('Название EN') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="name"
                                                           placeholder="Введите название"
                                                           value="" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label class="col-sm-2 col-form-label">{{ __('Описание EN') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <textarea name="body" class="post-body" id="post-body"></textarea>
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
                                                        <img src="{{ asset('black') }}/img/image_placeholder.jpg"
                                                             alt="..." id="img_upload">
                                                    </div>
                                                    <div class="fileinput-preview fileinput-exists thumbnail"></div>
                                                    <div>
                    <span data-inputid="feature_image" class="popup_selector btn btn-rose btn-round btn-file">
                      {{ __('Выбрать изображение') }}
                      <input type="text" name="img" id="feature_image" value="" readonly/>
                    </span>
                                                        <a href="#pablo"
                                                           class="btn btn-danger btn-round fileinput-exists"
                                                           data-dismiss="fileinput"><i
                                                                class="fa fa-times"></i> {{ __('Удалить') }}</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="link4">
                                        <div class="row">
                                            <label class="col-sm-2 col-form-label">{{ __('Название RU') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="name_ru"
                                                           placeholder="Введите название"
                                                           value="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label class="col-sm-2 col-form-label">{{ __('Описание RU') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                            <textarea name="body_ru" class="post-body"
                                                      id="post-body-ru"></textarea>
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
                                                        <img src="{{ asset('black') }}/img/image_placeholder.jpg"
                                                             alt="..." id="img_upload_ru">
                                                    </div>
                                                    <div class="fileinput-preview fileinput-exists thumbnail"></div>
                                                    <div>
                    <span data-inputid="feature_image_ru" class="popup_selector btn btn-rose btn-round btn-file">
                        {{ __('Выбрать изображение') }}
                      <input type="text" name="img_ru" id="feature_image_ru" value="" readonly/>
                    </span>
                                                        <a href="#pablo"
                                                           class="btn btn-danger btn-round fileinput-exists"
                                                           data-dismiss="fileinput"><i
                                                                class="fa fa-times"></i> {{ __('Удалить') }}</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="card-footer ml-auto mr-auto">
                                        <button type="submit" class="btn">{{ __('Создать') }}</button>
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
{{--        tinymce.init({--}}
{{--            selector: '.post-body',--}}
{{--            plugins: 'fullscreen a11ychecker advcode casechange export formatpainter image editimage linkchecker autolink lists checklist media mediaembed pageembed permanentpen powerpaste table advtable tableofcontents tinycomments tinymcespellchecker',--}}
{{--            toolbar: 'fullscreen a11ycheck addcomment showcomments casechange checklist code export formatpainter image editimage pageembed permanentpen table tableofcontents',--}}
{{--            toolbar_mode: 'floating',--}}
{{--            tinycomments_mode: 'embedded',--}}
{{--            tinycomments_author: 'Author name',--}}
{{--            language: 'ru',--}}
{{--            height: 500,--}}
{{--            skin: "oxide-dark",--}}
{{--            content_css: "dark",--}}
{{--            file_picker_callback: elFinderBrowser--}}
{{--        });--}}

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
@endsection

@push('js')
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.full.min.js"></script>
    <script>

        let publicationAt = $('#publicationAt');
        publicationAt.datetimepicker({
            minDate: new Date()
        })

        $("#publication").click(function() {
            $('#publicationDatepicker').toggle()
            if (!$( "#publication" ).prop('checked')) {
                $('#publicationAt').val('')
            }
        });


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

