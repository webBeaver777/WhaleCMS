@extends('layouts.app', [
  'class' => 'category-page',
  'classPage' => 'category-page',
  'activePage' => 'category.create',
  'title' => __('Создать категорию'),
  'menuParent' => 'category',
  'breadcrumbs' => 'category / create'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('Создать категорию') }}</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <a href="{{ route('category.index') }}"
                                       class="btn btn-sm btn-primary">{{ __('Вернутся к списку') }}</a>
                                </div>
                            </div>
                            <form class="form-horizontal" method="POST"
                                  action="{{ route('category.store')}}">
                                @csrf
                                @method('POST')
                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Название RU') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <input class="form-control" type="text" name="name_ru"
                                                   value="" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Название EN') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <input class="form-control" type="text" name="name"
                                                   value="" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Статус в API') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <select id="category" class="selectpicker" data-size="7" data-style="btn btn-primary"
                                                    title="{{ __('Показать') }}" name="is_hidden">

                                                    <option value="0">{{ __('Показать') }}</option>
                                                    <option value="1">{{ __('Скрыть') }}</option>        

                                            </select>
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
@endsection

@push('js')
    <script>
        $(document).ready(function () {
            demo.checkFullPageBackgroundImage();
        });
    </script>
@endpush
