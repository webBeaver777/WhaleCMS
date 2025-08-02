@extends('layouts.app', [
  'class' => 'contest-page',
  'classPage' => 'contest-page',
  'activePage' => 'contest.edit',
  'title' => __('Редактировать конкурс'),
  'menuParent' => 'contest',
  'breadcrumbs' => 'contest / edit'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('Редактировать конкурс') }}</h3>
                        </div>

                        <div class="card-body">

                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <a href="{{ route('contest.index') }}"
                                       class="btn btn-sm btn-primary">{{ __('Вернутся к списку') }}</a>
                                </div>
                            </div>

                            @include('contest.tabs')

                            <form id="contest-form" class="form-horizontal"
                                  action="{{ route('contest.update', $contest->id) }}" method="post"
                                  enctype="multipart/form-data">
                                @method('PUT')
                                @csrf

                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Дата конкурса') }}</label>
                                    <div class="col-sm-7">
                                        <div class="row">
                                            <label for="dateOf" class="col-form-label text-left">C:</label>
                                            <div class="form-group col-md-3 col-sm-6 col-12 mr-2">
                                                <input type="text" id="dateOf" class="form-control"
                                                       name="dateOf"
                                                       data-provide="datepicker" autocomplete="off"
                                                       value="{{$contest->date_of}}">
                                            </div>
                                            <label for="dateTo" class="col-form-label text-left">По:</label>
                                            <div class="form-group col-md-3 col-sm-6 col-12">
                                                <input type="text" id="dateTo" class="form-control" name="dateTo"
                                                       data-provide="datepicker" autocomplete="off"
                                                       value="{{$contest->date_to}}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="langEN">
                                    <div class="tab-content tab-space pt-0">
                                        <div class="row">
                                            <label class="col-sm-2 col-form-label">{{ __('Название_EN') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input class="form-control" type="text"
                                                           name="templates[en][title][text]"
                                                           placeholder="Введите название"
                                                           value="{{ $contest->getTitleByLanguage('en')?->text }}"
                                                           required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <label
                                                    class="col-sm-2 col-form-label">{{ __('Описание_EN') }}</label>
                                                <div class="col-sm-7">
                                                    <div class="form-group">
                                                        <input class="form-control" type="text"
                                                               name="templates[en][content][text]"
                                                               placeholder="Введите название"
                                                               value="{{ $contest->getContentByLanguage('en')?->text }}">
                                                    </div>
                                                </div>
                                        </div>

                                        <div class="row">
                                            <label class="col-sm-2 col-form-label">{{ __('Description_EN') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                            <textarea name="templates[en][desc][text]" class="contest-body"
                                                      id="contest-body">{{ $contest->getDescByLanguage('en')?->text }}</textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <label for="feature_image"
                                                   class="col-sm-2 col-form-label">{{ __('Изображение поста_EN') }}</label>
                                            <div class="col-sm-7">
                                                <div class="fileinput fileinput-new text-center"
                                                     data-provides="fileinput">
                                                    <div class="fileinput-new thumbnail">
                                                        @if($contest->getContentByLanguage('en')?->img)
                                                            <img
                                                                src="{{ $contest->getContentByLanguage('en')?->img }}"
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
                                                          <input type="text" name="img_en" id="feature_image"
                                                                 value="{{$contest->getContentByLanguage('en')?->img}}" readonly/>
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

                                <div style="display: none" id="langRU">
                                    <div class="tab-content tab-space pt-0">
                                        <div class="row">
                                            <label class="col-sm-2 col-form-label">{{ __('Название_RU') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input class="form-control" type="text"
                                                           name="templates[ru][title][text]"
                                                           placeholder="Введите название"
                                                           value="{{ $contest->getTitleByLanguage('ru')?->text }}"
                                                           required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                                <label
                                                    class="col-sm-2 col-form-label">{{ __('Описание_RU') }}</label>
                                                <div class="col-sm-7">
                                                    <div class="form-group">
                                                        <input class="form-control" type="text"
                                                               name="templates[ru][content][text]"
                                                               placeholder="Введите название"
                                                               value="{{ $contest->getContentByLanguage('ru')?->text }}">
                                                    </div>
                                                </div>
                                        </div>

                                        <div class="row">
                                            <label class="col-sm-2 col-form-label">{{ __('Description_RU') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                            <textarea name="templates[ru][desc][text]" class="contest-body"
                                                      id="contest-body">{{ $contest->getDescByLanguage('ru')?->text }}</textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <label for="feature_image_ru"
                                                   class="col-sm-2 col-form-label">{{ __('Изображение поста_RU') }}</label>
                                            <div class="col-sm-7">
                                                <div class="fileinput fileinput-new text-center"
                                                     data-provides="fileinput">
                                                    <div class="fileinput-new thumbnail">
                                                        @if($contest->getContentByLanguage('ru')?->img)
                                                            <img
                                                                src="{{ $contest->getContentByLanguage('ru')?->img }}"
                                                                alt="..." id="img_upload">
                                                        @else
                                                            <img src="{{ asset('black') }}/img/image_placeholder.jpg"
                                                                 alt="..." id="img_upload_ru">
                                                        @endif
                                                    </div>
                                                    <div class="fileinput-preview fileinput-exists thumbnail"></div>
                                                    <div>
                                                        <span data-inputid="feature_image_ru" class="popup_selector btn btn-rose btn-round btn-file">
                                                          {{ __('Выбрать изображение') }}
                                                          <input type="text" name="img_ru" id="feature_image_ru"
                                                                 value="{{$contest->getContentByLanguage('ru')?->img}}" readonly/>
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

                                @include('contest.winner')

                                <div class="row">
                                    <div class="card-footer ml-auto mr-auto">
                                        <button type="submit" class="btn">{{ __('Сохранить') }}</button>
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
        tinymce.init({
            selector: '.contest-body',
            plugins: 'fullscreen a11ychecker advcode casechange export formatpainter image editimage linkchecker autolink lists checklist media mediaembed pageembed permanentpen powerpaste table advtable tableofcontents tinycomments tinymcespellchecker',
            toolbar: 'fullscreen a11ycheck addcomment showcomments casechange checklist code export formatpainter image editimage pageembed permanentpen table tableofcontents',
            toolbar_mode: 'floating',
            tinycomments_mode: 'embedded',
            tinycomments_author: 'Author name',
            language: 'ru',
            height: 500,
            skin: "oxide-dark",
            content_css: "dark",
            file_picker_callback: elFinderBrowser
        });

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
    <script src="https://cdn.jsdelivr.net/npm/jquery.repeater/jquery.repeater.min.js"></script>
    <script>
        $(document).ready(function () {
            var startDate = $('#dateOf');
            var endDate = $('#dateTo');
            startDate.datepicker({
                dateFormat: 'yy-mm-dd', // Формат даты
                autoclose: true, // Автоматическое закрытие календаря после выбора даты
                clearBtn: true, // Кнопка очистки выбранной даты
                maxViewMode: 3, // Максимальный режим представления календаря (до месяца)
                startDate: '-3m', // Максимальная дата - 3 месяца назад
                endDate: '+3y', // Максимальная дата - 3 года вперед
            }).on('change', function (e) {
                var startVal = startDate.val().replace(/\//g, '-');
                var form = $('#contest-form');
                form.find(startDate).val(startVal);
            });
            endDate.datepicker({
                dateFormat: 'yy-mm-dd', // Формат даты
                autoclose: true, // Автоматическое закрытие календаря после выбора даты
                clearBtn: true, // Кнопка очистки выбранной даты
                maxViewMode: 3, // Максимальный режим представления календаря (до месяца)
                startDate: '-3m', // Максимальная дата - 3 месяца назад
                endDate: '+3y', // Максимальная дата - 3 года вперед
            }).on('change', function (e) {
                var form = $('#contest-form');
                var endVal = endDate.val().replace(/\//g, '-');
                form.find(endDate).val(endVal);
            });

            if($('[data-repeater-item]').length === 1) {
                $('#repeater').css('display', 'none')
                $("#ratingSelect").prop('disabled', true);
                $("#acc").prop('disabled', true);
                $('#winnersButton').css('display', 'block')
            } else if ($('[data-repeater-item]').length > 1 ) {
                $('[data-repeater-item]:last').remove();
            }

            $('#winnersButton').click(function (){
                $('#repeater').css('display', 'block')
                $("#ratingSelect").removeAttr('disabled');
                $("#acc").removeAttr('disabled');
                $('#winnersButton').remove();
            })

            $('#repeater').repeater({
                show: function () {
                    $(this).slideDown();
                    $("select").removeAttr("disabled");
                    $("input").removeAttr("disabled");
                },

                hide: function (deleteElement) {
                    $(this).slideUp(deleteElement);
                }
            });

            $("#showEN").click(function () {
                $("#langEN").show();
                $("#langRU").hide();
                $("#showEN").removeClass("btn-primary").addClass("btn-danger");
                $("#showRU").removeClass("btn-danger").addClass("btn-primary");
            });

            $("#showRU").click(function () {
                $("#langEN").hide();
                $("#langRU").show();
                $("#showRU").removeClass("btn-primary").addClass("btn-danger");
                $("#showEN").removeClass("btn-danger").addClass("btn-primary");
            });
        });
    </script>
@endpush
