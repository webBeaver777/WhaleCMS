@extends('layouts.app', [
  'class' => 'notification-page',
  'classPage' => 'notification-page',
  'activePage' => 'notification.create',
  'title' => __('Создать уведомление'),
  'menuParent' => 'notification',
  'breadcrumbs' => 'notification / create'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('Создать уведомление') }}</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <a href="{{ route('notification.index') }}"
                                       class="btn btn-sm btn-primary">{{ __('Вернутся к списку') }}</a>
                                </div>
                            </div>
                            <form class="form-horizontal" method="POST"
                                  action="{{ route('notification.store')}}"
                                  enctype="multipart/form-data">
                                @method('POST')
                                @csrf
                                <div class="row">
                                    <div class="col-md-12 ml-auto mr-auto">
                                        <ul class="nav nav-pills nav-pills-primary mt-4">
                                            <li class="nav-item form-group text-center ">
                                                <a class="nav-link active" data-toggle="tab" href="#link5">
                                                    {{ __('Английский язык EN') }}
                                                </a>
                                            </li>
                                            <li class="nav-item form-group text-center">
                                                <a class="nav-link" data-toggle="tab" href="#link6">
                                                    {{ __('Русский язык RU') }}
                                                </a>
                                            </li>
                                            <li class="nav-item form-group text-center">
                                                <a class="nav-link" data-toggle="tab" href="#link7">
                                                    {{ __('Китайский язык CN') }}
                                                </a>
                                            </li>
                                            <li class="nav-item form-group text-center">
                                                <a class="nav-link" data-toggle="tab" href="#link8">
                                                    {{ __('Хинди язык HI') }}
                                                </a>
                                            </li>
                                            <li class="nav-item form-group text-center">
                                                <a class="nav-link" data-toggle="tab" href="#link9">
                                                    {{ __('Вьетнамский язык VI') }}
                                                </a>
                                            </li>
                                            <li class="nav-item form-group text-center">
                                                <a class="nav-link" data-toggle="tab" href="#link10">
                                                    {{ __('Испанский язык ES') }}
                                                </a>
                                            </li>
                                            <li class="nav-item form-group text-center">
                                                <a class="nav-link" data-toggle="tab" href="#link11">
                                                    {{ __('Индонезийский язык ID') }}
                                                </a>
                                            </li>
                                            <li class="nav-item form-group text-center">
                                                <a class="nav-link" data-toggle="tab" href="#link12">
                                                    {{ __('Французкий язык FR') }}
                                                </a>
                                            </li>
                                            <li class="nav-item form-group text-center">
                                                <a class="nav-link" data-toggle="tab" href="#link13">
                                                    {{ __('Корейский язык KO') }}
                                                </a>
                                            </li>
                                            <li class="nav-item form-group text-center">
                                                <a class="nav-link" data-toggle="tab" href="#link14">
                                                    {{ __('Арабский язык AR') }}
                                                </a>
                                            </li>
                                            <li class="nav-item form-group text-center">
                                                <a class="nav-link" data-toggle="tab" href="#link15">
                                                    {{ __('Урду язык UR') }}
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="row pt-3">
                                    <label class="col-sm-2 col-form-label">{{ __('Тип уведомления') }}</label>
                                    <div class="form-group col-lg-3 col-md-6 col-sm-3">
                                        <select class="selectpicker" data-size="7" data-style="btn btn-primary"
                                                title="{{ __('Выбрать') }}" name="type" required>
                                            <option value="academy">Academy</option>
                                            <option value="news">News</option>
                                            <option value="auth">Auth</option>
                                            <option value="general">General</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="tab-content tab-space pt-0">
                                    <div class="tab-pane active" id="link5">
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Заголовок уведомления EN') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input type="hidden" value="title" name="title[0][field]">
                                                    <input type="hidden" value="en" name="title[0][language]">
                                                    <input class="form-control" type="text" name="title[0][text]"
                                                           placeholder="Введите название"
                                                           value="" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Описание уведомления EN') }}</label>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <input type="hidden" value="content" name="content[0][field]">
                                                    <input type="hidden" value="en" name="content[0][language]">
                                                    <textarea cols="30" rows="10" class="form-control" name="content[0][text]"
                                                              id="input-content" type="text"
                                                              placeholder="{{ __('Описание...') }}" value=""
                                                              required></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="link6">
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Заголовок уведомления RU') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input type="hidden" value="title" name="title[1][field]">
                                                    <input type="hidden" value="ru" name="title[1][language]">
                                                    <input class="form-control" type="text" name="title[1][text]"
                                                           placeholder="Введите название"
                                                           value="" >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Описание уведомления RU') }}</label>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <input type="hidden" value="content" name="content[1][field]">
                                                    <input type="hidden" value="ru" name="content[1][language]">
                                                    <textarea cols="30" rows="10" class="form-control" name="content[1][text]"
                                                              id="input-content" type="text"
                                                              placeholder="{{ __('Описание...') }}" value=""
                                                              ></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="link7">
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Заголовок уведомления CN') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input type="hidden" value="title" name="title[2][field]">
                                                    <input type="hidden" value="cn" name="title[2][language]">
                                                    <input class="form-control" type="text" name="title[2][text]"
                                                           placeholder="Введите название"
                                                           value="" >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Описание уведомления CN') }}</label>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <input type="hidden" value="content" name="content[2][field]">
                                                    <input type="hidden" value="cn" name="content[2][language]">
                                                    <textarea cols="30" rows="10" class="form-control" name="content[2][text]"
                                                              id="input-content" type="text"
                                                              placeholder="{{ __('Описание...') }}" value=""
                                                              ></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="link8">
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Заголовок уведомления HI') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input type="hidden" value="title" name="title[3][field]">
                                                    <input type="hidden" value="hi" name="title[3][language]">
                                                    <input class="form-control" type="text" name="title[3][text]"
                                                           placeholder="Введите название"
                                                           value="" >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Описание уведомления HI') }}</label>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <input type="hidden" value="content" name="content[3][field]">
                                                    <input type="hidden" value="hi" name="content[3][language]">
                                                    <textarea cols="30" rows="10" class="form-control" name="content[3][text]"
                                                              id="input-content" type="text"
                                                              placeholder="{{ __('Описание...') }}" value=""
                                                              ></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="link9">
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Заголовок уведомления VI') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input type="hidden" value="title" name="title[4][field]">
                                                    <input type="hidden" value="vi" name="title[4][language]">
                                                    <input class="form-control" type="text" name="title[4][text]"
                                                           placeholder="Введите название"
                                                           value="" >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Описание уведомления VI') }}</label>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <input type="hidden" value="content" name="content[4][field]">
                                                    <input type="hidden" value="vi" name="content[4][language]">
                                                    <textarea cols="30" rows="10" class="form-control" name="content[4][text]"
                                                              id="input-content" type="text"
                                                              placeholder="{{ __('Описание...') }}" value=""
                                                              ></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="link10">
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Заголовок уведомления ES') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input type="hidden" value="title" name="title[5][field]">
                                                    <input type="hidden" value="es" name="title[5][language]">
                                                    <input class="form-control" type="text" name="title[5][text]"
                                                           placeholder="Введите название"
                                                           value="" >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Описание уведомления ES') }}</label>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <input type="hidden" value="content" name="content[5][field]">
                                                    <input type="hidden" value="es" name="content[5][language]">
                                                    <textarea cols="30" rows="10" class="form-control" name="content[5][text]"
                                                              id="input-content" type="text"
                                                              placeholder="{{ __('Описание...') }}" value=""
                                                              ></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="link11">
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Заголовок уведомления ID') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input type="hidden" value="title" name="title[6][field]">
                                                    <input type="hidden" value="id" name="title[6][language]">
                                                    <input class="form-control" type="text" name="title[6][text]"
                                                           placeholder="Введите название"
                                                           value="" >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Описание уведомления ID') }}</label>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <input type="hidden" value="content" name="content[6][field]">
                                                    <input type="hidden" value="id" name="content[6][language]">
                                                    <textarea cols="30" rows="10" class="form-control" name="content[6][text]"
                                                              id="input-content" type="text"
                                                              placeholder="{{ __('Описание...') }}" value=""
                                                              ></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="link12">
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Заголовок уведомления FR') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input type="hidden" value="title" name="title[7][field]">
                                                    <input type="hidden" value="fr" name="title[7][language]">
                                                    <input class="form-control" type="text" name="title[7][text]"
                                                           placeholder="Введите название"
                                                           value="" >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Описание уведомления FR') }}</label>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <input type="hidden" value="content" name="content[7][field]">
                                                    <input type="hidden" value="fr" name="content[7][language]">
                                                    <textarea cols="30" rows="10" class="form-control" name="content[7][text]"
                                                              id="input-content" type="text"
                                                              placeholder="{{ __('Описание...') }}" value=""
                                                              ></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="link13">
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Заголовок уведомления KO') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input type="hidden" value="title" name="title[8][field]">
                                                    <input type="hidden" value="ko" name="title[8][language]">
                                                    <input class="form-control" type="text" name="title[8][text]"
                                                           placeholder="Введите название"
                                                           value="" >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Описание уведомления KO') }}</label>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <input type="hidden" value="content" name="content[8][field]">
                                                    <input type="hidden" value="ko" name="content[8][language]">
                                                    <textarea cols="30" rows="10" class="form-control" name="content[8][text]"
                                                              id="input-content" type="text"
                                                              placeholder="{{ __('Описание...') }}" value=""
                                                              ></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="link14">
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Заголовок уведомления AR') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input type="hidden" value="title" name="title[9][field]">
                                                    <input type="hidden" value="ar" name="title[9][language]">
                                                    <input class="form-control" type="text" name="title[9][text]"
                                                           placeholder="Введите название"
                                                           value="" >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Описание уведомления AR') }}</label>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <input type="hidden" value="content" name="content[9][field]">
                                                    <input type="hidden" value="ar" name="content[9][language]">
                                                    <textarea cols="30" rows="10" class="form-control" name="content[9][text]"
                                                              id="input-content" type="text"
                                                              placeholder="{{ __('Описание...') }}" value=""></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="link15">
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Заголовок уведомления UR') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input type="hidden" value="title" name="title[10][field]">
                                                    <input type="hidden" value="ur" name="title[10][language]">
                                                    <input class="form-control" type="text" name="title[10][text]"
                                                           placeholder="Введите название"
                                                           value="" >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Описание уведомления UR') }}</label>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <input type="hidden" value="content" name="content[10][field]">
                                                    <input type="hidden" value="ur" name="content[10][language]">
                                                    <textarea cols="30" rows="10" class="form-control" name="content[10][text]"
                                                              id="input-content" type="text"
                                                              placeholder="{{ __('Описание...') }}" value=""
                                                              ></textarea>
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
@endsection
