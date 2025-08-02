@php use App\Helpers\NotificationHelper; @endphp

@extends('layouts.app', [
  'class' => 'notification-page',
  'classPage' => 'notification-page',
  'activePage' => 'notification.edit',
  'title' => __('Редактировать уведомление'),
  'menuParent' => 'notification',
  'breadcrumbs' => 'notification / edit'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('Редактирование уведомления') }}</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <a href="{{ route('notification.index') }}"
                                       class="btn btn-sm btn-primary">{{ __('Вернутся к списку') }}</a>
                                </div>
                            </div>
                            <form class="form-horizontal" method="POST"
                                  action="{{ route('notification.update', $notification->id) }}">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-md-12 ml-auto mr-auto">
                                        <ul class="nav nav-pills nav-pills-primary mt-4">
                                            <li class="nav-item form-group text-center ">
                                                <a class="nav-link active" data-toggle="tab" href="#link7">
                                                    {{ __('Английский язык EN') }}
                                                </a>
                                            </li>
                                            <li class="nav-item form-group text-center">
                                                <a class="nav-link" data-toggle="tab" href="#link8">
                                                    {{ __('Русский язык EN') }}
                                                </a>
                                            </li>
                                            <li class="nav-item form-group text-center">
                                                <a class="nav-link" data-toggle="tab" href="#link9">
                                                    {{ __('Китайский язык CN') }}
                                                </a>
                                            </li>
                                            <li class="nav-item form-group text-center">
                                                <a class="nav-link" data-toggle="tab" href="#link10">
                                                    {{ __('Хинди язык HI') }}
                                                </a>
                                            </li>
                                            <li class="nav-item form-group text-center">
                                                <a class="nav-link" data-toggle="tab" href="#link11">
                                                    {{ __('Вьетнамский язык VI') }}
                                                </a>
                                            </li>
                                            <li class="nav-item form-group text-center">
                                                <a class="nav-link" data-toggle="tab" href="#link12">
                                                    {{ __('Испанский язык ES') }}
                                                </a>
                                            </li>
                                            <li class="nav-item form-group text-center">
                                                <a class="nav-link" data-toggle="tab" href="#link13">
                                                    {{ __('Индонезийский язык ID') }}
                                                </a>
                                            </li>
                                            <li class="nav-item form-group text-center">
                                                <a class="nav-link" data-toggle="tab" href="#link14">
                                                    {{ __('Французкий язык FR') }}
                                                </a>
                                            </li>
                                            <li class="nav-item form-group text-center">
                                                <a class="nav-link" data-toggle="tab" href="#link15">
                                                    {{ __('Корейский язык KO') }}
                                                </a>
                                            </li>
                                            <li class="nav-item form-group text-center">
                                                <a class="nav-link" data-toggle="tab" href="#link16">
                                                    {{ __('Арабский язык AR') }}
                                                </a>
                                            </li>
                                            <li class="nav-item form-group text-center">
                                                <a class="nav-link" data-toggle="tab" href="#link17">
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
                                            <option
                                                value="academy" {{ $notification->type === 'academy' ? 'selected' : '' }}>
                                                Academy
                                            </option>
                                            <option
                                                value="news" {{ $notification->type === 'news' ? 'selected' : '' }}>
                                                News
                                            </option>
                                            <option
                                                value="auth" {{ $notification->type === 'auth' ? 'selected' : '' }}>
                                                Auth
                                            </option>
                                            <option
                                                value="general" {{ $notification->type === 'general' ? 'selected' : '' }}>
                                                General
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="tab-content tab-space pt-0">
                                    <div class="tab-pane active" id="link7">
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Заголовок уведомления EN') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input class="form-control" type="text"
                                                           name="templates[en][title][text]"
                                                           value="{{ NotificationHelper::getLanguage($notification->title, 'en') }}"
                                                           required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Описание уведомления EN') }}</label>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <textarea cols="30" rows="10" class="form-control"
                                                              name="templates[en][content][text]"
                                                              id="input-content" type="text"
                                                              required>{{ NotificationHelper::getLanguage($notification->content, 'en') }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="link8">
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Заголовок уведомления RU') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input class="form-control" type="text"
                                                           name="templates[ru][title][text]"
                                                           value="{{ NotificationHelper::getLanguage($notification->title, 'ru') }}"
                                                           >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Описание уведомления RU') }}</label>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <textarea cols="30" rows="10" class="form-control"
                                                              name="templates[ru][content][text]"
                                                              id="input-content" type="text"
                                                              >{{ NotificationHelper::getLanguage($notification->content, 'ru') }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="link9">
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Заголовок уведомления CN') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input class="form-control" type="text"
                                                           name="templates[cn][title][text]"
                                                           value="{{ NotificationHelper::getLanguage($notification->title, 'cn') }}"
                                                           >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Описание уведомления CN') }}</label>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <textarea cols="30" rows="10" class="form-control"
                                                              name="templates[cn][content][text]"
                                                              id="input-content" type="text"
                                                              >{{ NotificationHelper::getLanguage($notification->content, 'cn') }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="link10">
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Заголовок уведомления HI') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input class="form-control" type="text"
                                                           name="templates[hi][title][text]"
                                                           value="{{ NotificationHelper::getLanguage($notification->title, 'hi') }}"
                                                           >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Описание уведомления HI') }}</label>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <textarea cols="30" rows="10" class="form-control"
                                                              name="templates[hi][content][text]"
                                                              id="input-content" type="text"
                                                              >{{ NotificationHelper::getLanguage($notification->content, 'hi') }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="link11">
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Заголовок уведомления VI') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input class="form-control" type="text"
                                                           name="templates[vi][title][text]"
                                                           value="{{ NotificationHelper::getLanguage($notification->title, 'vi') }}"
                                                           >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Описание уведомления VI') }}</label>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <textarea cols="30" rows="10" class="form-control"
                                                              name="templates[vi][content][text]"
                                                              id="input-content" type="text"
                                                              >{{ NotificationHelper::getLanguage($notification->content, 'vi') }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="link12">
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Заголовок уведомления ES') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input class="form-control" type="text"
                                                           name="templates[es][title][text]"
                                                           value="{{ NotificationHelper::getLanguage($notification->title, 'es') }}"
                                                           >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Описание уведомления ES') }}</label>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <textarea cols="30" rows="10" class="form-control"
                                                              name="templates[es][content][text]"
                                                              id="input-content" type="text"
                                                              >{{ NotificationHelper::getLanguage($notification->content, 'es') }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="link13">
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Заголовок уведомления ID') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input class="form-control" type="text"
                                                           name="templates[id][title][text]"
                                                           value="{{ NotificationHelper::getLanguage($notification->title, 'id') }}"
                                                           >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Описание уведомления ID') }}</label>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <textarea cols="30" rows="10" class="form-control"
                                                              name="templates[id][content][text]"
                                                              id="input-content" type="text"
                                                              >{{ NotificationHelper::getLanguage($notification->content, 'id') }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="link14">
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Заголовок уведомления FR') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input class="form-control" type="text"
                                                           name="templates[fr][title][text]"
                                                           value="{{ NotificationHelper::getLanguage($notification->title, 'fr') }}"
                                                           >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Описание уведомления FR') }}</label>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <textarea cols="30" rows="10" class="form-control"
                                                              name="templates[fr][content][text]"
                                                              id="input-content" type="text"
                                                              >{{ NotificationHelper::getLanguage($notification->content, 'fr') }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="link15">
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Заголовок уведомления KO') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input class="form-control" type="text"
                                                           name="templates[ko][title][text]"
                                                           value="{{ NotificationHelper::getLanguage($notification->title, 'ko') }}"
                                                           >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Описание уведомления KO') }}</label>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <textarea cols="30" rows="10" class="form-control"
                                                              name="templates[ko][content][text]"
                                                              id="input-content" type="text"
                                                              >{{ NotificationHelper::getLanguage($notification->content, 'ko') }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="link16">
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Заголовок уведомления AR') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input class="form-control" type="text"
                                                           name="templates[ar][title][text]"
                                                           value="{{ NotificationHelper::getLanguage($notification->title, 'ar') }}"
                                                           >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Описание уведомления AR') }}</label>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <textarea cols="30" rows="10" class="form-control"
                                                              name="templates[ar][content][text]"
                                                              id="input-content" type="text"
                                                              >{{ NotificationHelper::getLanguage($notification->content, 'ar') }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="link17">
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Заголовок уведомления UR') }}</label>
                                            <div class="col-sm-7">
                                                <div class="form-group">
                                                    <input class="form-control" type="text"
                                                           name="templates[ur][title][text]"
                                                           value="{{ NotificationHelper::getLanguage($notification->title, 'ur') }}"
                                                           >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label
                                                class="col-sm-2 col-form-label">{{ __('Описание уведомления UR') }}</label>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <textarea cols="30" rows="10" class="form-control"
                                                              name="templates[ur][content][text]"
                                                              id="input-content" type="text"
                                                              >{{ NotificationHelper::getLanguage($notification->content, 'ur') }}</textarea>
                                                </div>
                                            </div>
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
