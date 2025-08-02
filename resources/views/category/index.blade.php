@extends('layouts.app', [
  'class' => 'category-page',
  'classPage' => 'category-page',
  'activePage' => 'category.index',
  'title' => __('Категории'),
  'menuParent' => 'category',
  'breadcrumbs' => 'category'
])

@section('content')
    @if($canSee)
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 mb-5">
                        <div class="card ">
                            <div class="card-header">
                                <h3 class="card-title">{{ __('Категории') }}</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12 text-right mb-3">
                                        <a href="{{ route('category.create') }}"
                                           class="btn btn-sm btn-primary">{{ __('Добавить категорию') }}</a>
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
                                        @foreach ($categories as $category)
                                            <tr>
                                                <td>{{$category->id}}</td>
                                                <td>{{$category->name}}</td>
                                                <td class="d-flex justify-content-end">
                                                    <a href="{{ route('category.edit', $category) }}"
                                                       class="btn btn-info btn-sm"><i class="fas fa-pencil-alt"></i>
                                                        {{ __('Редактировать') }}</a>
                                                    <form action="{{ route('category.destroy', $category) }}" method="post">
                                                        @csrf
                                                        @method('delete')
                                                        <button type="button" class="btn btn-danger btn-sm ml-2 delete-btn"
                                                                data-original-title="" title=""
                                                                onclick="confirm('{{ __("Are you sure you want to delete this category?") }}') ? this.parentElement.submit() : ''">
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
    @endif
@endsection

@push('js')
    <script>
        $(document).ready(function () {
            demo.checkFullPageBackgroundImage();
        });
    </script>
@endpush
