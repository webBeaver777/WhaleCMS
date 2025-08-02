@extends('layouts.app', [
  'class' => 'category-page',
  'classPage' => 'category-page',
  'activePage' => 'category.index',
  'title' => __('Категории'),
  'menuParent' => 'category',
  'breadcrumbs' => 'category / edit'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('Редактирование категорий') }}</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <a href="{{ route('category.index') }}"
                                       class="btn btn-sm btn-primary">{{ __('Вернутся к списку') }}</a>
                                </div>
                            </div>
                            <form class="form-horizontal" method="POST"
                                  action="{{ route('category.update', $category->id) }}">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Название RU') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <input class="form-control" type="text" name="name_ru"
                                                   value="{{ $category->name_ru }}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Название EN') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <input class="form-control" type="text" name="name"
                                                   value="{{ $category->name }}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Статус в API') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <select id="category" class="selectpicker" data-size="7" data-style="btn btn-primary"
                                                    title="{{ __('Статус в API') }}" name="is_hidden">

                                                    <option value="0"
                                                            @if(!$category->is_hidden) selected @endif>{{ __('Показать') }}</option>

                                                    <option value="1"
                                                            @if($category->is_hidden) selected @endif>{{ __('Скрыть') }}</option>        

                                            </select>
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
@endsection

@push('js')
    <script>
        $(document).ready(function () {
            demo.checkFullPageBackgroundImage();
        });
    </script>
@endpush
