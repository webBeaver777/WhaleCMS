@extends('layouts.app', [
  'class' => 'variable-page',
  'classPage' => 'variable-page',
  'activePage' => 'variable.index',
  'title' => __('Статистика'),
  'menuParent' => 'variable',
  'breadcrumbs' => 'variable'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 mb-5">
                    <div class="card ">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('Статистика') }}</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 text-right mb-3">
                                    <a href="{{ route('variable.create') }}"
                                       class="btn btn-sm btn-primary">{{ __('Добавить статистику') }}</a>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table tablesorter">
                                    <thead class=" text-primary">
                                    <tr>
                                        <th style="width: 5%">ID</th>
                                        <th>{{ __('Ключ') }}</th>
                                        <th>{{ __('Данные') }}</th>
                                        <th style="width: 20%"></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($variables as $variable)
                                        <tr>
                                            <td>{{$variable->getId()}}</td>
                                            <td>{{$variable->getKey()}}</td>
                                            <td>{{$variable->getValue()}}</td>
                                            <td class="d-flex justify-content-end">
                                                <a href="{{ route('variable.edit', $variable->getId()) }}" {{$variable->isToggle() ? '' : 'disabled'}}
                                                   class="btn btn-info btn-sm"><i class="fas fa-pencil-alt"></i>
                                                    {{$variable->isToggle() ? 'Редактировать' : 'Редактирование недоступно'}}</a>
                                                <form action="{{ route('variable.destroy', $variable->getId()) }}" method="post">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="button" class="btn btn-danger btn-sm ml-2 delete-btn" {{$variable->isToggle() ? '' : 'disabled'}}
                                                            data-original-title="" title=""
                                                            onclick="confirm('{{ __("Are you sure you want to delete this variable?") }}') ? this.parentElement.submit() : ''">
                                                        <i class="fas fa-trash"></i> {{ __('Удалить') }}
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

