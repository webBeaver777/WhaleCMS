@extends('layouts.app', [
  'activePage' => 'terms.index',
  'menuParent' => 'terms',
  'breadcrumbs' => 'terms'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <a href="{{ route('content.terms.index') }}"
                                       class="btn btn-sm btn-primary">{{ __('Вернутся к списку') }}</a>
                                </div>
                            </div>
                            <form class="form-horizontal" id="contest-form"
                                  action="{{route('content.terms.update.language', $language->id)}}" method="post"
                                  enctype="multipart/form-data">
                                @csrf

                                {{-- Title --}}
                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Field') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <input name="field" type="text" value="{{ $language->field }}" readonly/>
                                        </div>
                                    </div>
                                </div>

                                {{-- Description --}}
                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Content') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            @if($language->field =='content')
                                                <textarea name="text" class="terms-content"
                                                          id="terms-content">{{$language->text}}</textarea>
                                            @else
                                                <input name="text" type="text" value="{{ $language->text }}"/>
                                            @endif
                                        </div>
                                    </div>
                                </div>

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
            .create(document.querySelector('#terms-content'))
            .catch(error => {
                console.error(error);
            });
    </script>

@endsection
