@extends('layouts.app', [
  'class' => 'variable-page',
  'classPage' => 'variable-page',
  'activePage' => 'variable.edit',
  'title' => __('Статистика'),
  'menuParent' => 'variable',
  'breadcrumbs' => 'stats / edit'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('Редактирование статистики') }}</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <a href="{{ route('variable.index') }}"
                                       class="btn btn-sm btn-primary">{{ __('Вернутся к списку') }}</a>
                                </div>
                            </div>
                            <form class="form-horizontal" method="POST"
                                  action="{{ route('variable.update', $variable->id) }}">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Ключ') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <input class="form-control" type="text" name="key"
                                                   value="{{ $variable->key }}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Данные статистики') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <input class="form-control" type="text" name="value"
                                                   value="{{ $variable->value }}" required>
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

