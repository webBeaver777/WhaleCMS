@extends('layouts.app', [
  'class' => 'contest-page',
  'classPage' => 'contest-page',
  'activePage' => 'contest.index',
  'title' => __('Конкурсы'),
  'menuParent' => 'contest',
  'breadcrumbs' => 'contest'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 mb-5">
                    <div class="card ">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('Конкурсы') }}</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 text-right mb-3">
                                    <a href="{{ route('contest.create') }}"
                                       class="btn btn-sm btn-primary">{{ __('Добавить конкурс') }}</a>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table tablesorter">
                                    <thead class=" text-primary">
                                    <tr>
                                        <th style="width: 5%">ID</th>
                                        <th>{{ __('Название') }}</th>
                                        <th>{{ __('Статус') }}</th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($contests as $contest)
                                        <tr>
                                            <td>{{$contest->id}}</td>
                                            <td>{{$contest->getTitleByLanguage('en')?->text}}</td>
                                            <td>{{$contest->getStatus()}}</td>
                                            <td class="d-flex justify-content-end">
                                                <a href="{{ route('contest.edit', $contest->id) }}"
                                                   class="btn btn-info btn-sm"><i class="fas fa-pencil-alt"></i>
                                                    {{ __('Редактировать') }}</a>
                                                <form action="{{ route('contest.destroy', $contest->id) }}" method="post">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="button" class="btn btn-danger btn-sm ml-2 delete-btn"
                                                            data-original-title="" title=""
                                                            onclick="confirm('{{ __("Are you sure you want to delete this contest?") }}') ? this.parentElement.submit() : ''">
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
                    <div class="d-flex justify-content-center">
                        {{$contests->appends(request()->input())->links()}}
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
