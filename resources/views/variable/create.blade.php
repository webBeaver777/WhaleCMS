@extends('layouts.app', [
  'class' => 'variable-page',
  'classPage' => 'variable-page',
  'activePage' => 'variable.create',
  'title' => __('Создать статистику'),
  'menuParent' => 'variable',
  'breadcrumbs' => 'stats / create'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('Создать статистику') }}</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <a href="{{ route('variable.index') }}"
                                       class="btn btn-sm btn-primary">{{ __('Вернутся к списку') }}</a>
                                </div>
                            </div>
                            <form class="form-horizontal" method="POST"
                                  action="{{ route('variable.store')}}">
                                @csrf
                                @method('POST')
                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Ключ') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <input class="form-control" type="text" name="key"
                                                   value="" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label">{{ __('Данные статистики') }}</label>
                                    <div class="col-sm-7">
                                        <div class="form-group">
                                            <input class="form-control" type="text" name="value"
                                                   value="" required>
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

