@extends('layouts.app', [
  'class' => 'post-page',
  'classPage' => 'post-page',
  'activePage' => 'post.index',
  'title' => __('Посты'),
  'menuParent' => 'post',
  'breadcrumbs' => 'post'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 mb-5">
                    <div class="card ">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('Посты') }}</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 text-right mb-3 d-flex">

                                    <a href="{{ route('post.index') }}" class="btn btn-sm{{ url()->current() === route('post.index') ? ' btn-primary' : '' }}">Все</a>

                                    <a href="{{ route('posts.favorite') }}" class="btn btn-sm ml-2{{ url()->current() === route('posts.favorite') ? ' btn-primary' : '' }}">Избранное</a>

                                    <a href="{{ route('posts.archive') }}" class="btn btn-sm ml-2{{ url()->current() === route('posts.archive') ? ' btn-primary' : '' }}">Архив</a>

                                    <a href="{{ route('posts.news') }}" class="btn btn-sm ml-2{{ url()->current() === route('posts.news') ? ' btn-primary' : '' }}">Новости</a>

                                    <a href="{{ route('posts.events') }}" class="btn btn-sm ml-2{{ url()->current() === route('posts.events') ? ' btn-primary' : '' }}">События</a>

                                    <a href="{{ route('post.create') }}"
                                       class="btn btn-sm btn-primary ml-auto">{{ __('Добавить пост') }}</a>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table tablesorter">
                                    <thead class=" text-primary">
                                    <tr>
                                        <th style="width: 5%">ID</th>
                                        <th>{{ __('Название') }}</th>
                                        <th>{{ __('Тип') }}</th>
                                        <th>{{ __('Избранное') }}</th>
                                        <th>{{ __('Просмотры') }}</th>
                                        <th>{{ __('Комментарии') }}</th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($posts as $post)
                                        <tr>
                                            <td>{{$post->id}}</td>
                                            <td>{{$post->name}}</td>
                                            <td>{{ucfirst($post->type)}}</td>
                                            <td>{{$post->is_favorite ? 'Да' : 'Нет'}}</td>
                                            <td>{{$post->views}}</td>
                                            <td>{{$post->comments_count + $post->answers_count}}</td>
                                            <td class="d-flex justify-content-end">
                                                <a href="{{ route('post.edit', $post->id) }}"
                                                   class="btn btn-info btn-sm"><i class="fas fa-pencil-alt"></i>
                                                    {{ __('Редактировать') }}</a>
                                                <form action="{{ route('post.destroy', $post->id) }}" method="post">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="button" class="btn btn-danger btn-sm ml-2 delete-btn"
                                                            data-original-title="" title=""
                                                            onclick="confirm('{{ __("Are you sure you want to delete this post?") }}') ? this.parentElement.submit() : ''">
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
{{--                        {{$posts->appends(request()->input())->links()}}--}}
{{--                        request-ов не должно быть в Blade--}}
                        {{ $posts->links() }}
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
