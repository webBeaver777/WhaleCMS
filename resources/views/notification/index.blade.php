@extends('layouts.app', [
  'class' => 'notification-page',
  'classPage' => 'notification-page',
  'activePage' => 'notification.index',
  'title' => __('Уведомления'),
  'menuParent' => 'notification',
  'breadcrumbs' => 'notification'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 mb-5">
                    <div class="card ">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('Cписок уведомлений') }}</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 text-right mb-3">
                                    <a href="{{ route('notification.create') }}"
                                       class="btn btn-sm btn-primary">{{ __('Добавить уведомление') }}</a>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table tablesorter">
                                    <thead class=" text-primary">
                                    <tr>
                                        <th style="width: 5%">ID</th>
                                        <th>{{ __('Название') }}</th>
                                        <th style="width: 20%"></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($notifications as $notification)
                                        @if($notification->type !== 'help')
                                            <tr>
                                                <td>{{$notification->id}}</td>
                                                <td>{{$notification?->getTitleByLanguage('en')?->text}}</td>
                                                <td class="d-flex justify-content-end">
                                                    <a href="{{ route('notification.edit', $notification) }}"
                                                       class="btn btn-info btn-sm"><i class="fas fa-pencil-alt"></i>
                                                        {{ __('Редактировать') }}</a>
                                                    <form action="{{ route('notification.destroy', $notification) }}" method="post">
                                                        @csrf
                                                        @method('delete')
                                                        <button type="button" class="btn btn-danger btn-sm ml-2 delete-btn"
                                                                data-original-title="" title=""
                                                                onclick="confirm('{{ __("Are you sure you want to delete this notification?") }}') ? this.parentElement.submit() : ''">
                                                            <i class="fas fa-trash"></i> {{ __('Удалить') }}
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-center">
            {{$notifications->appends(request()->input())->links()}}
        </div>
    </div>
@endsection
