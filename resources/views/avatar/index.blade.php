@extends('layouts.app', [
  'class' => 'avatar-page',
  'classPage' => 'avatar-page',
  'activePage' => 'avatar.index',
  'title' => __('Аватары'),
  'menuParent' => 'avatar',
  'breadcrumbs' => 'avatar'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col search-col">
                    <form method="get" action="{{route('avatar.index')}}">
                        <input type="text" class="form-control" id="#" placeholder="Поиск по имени" name="name"
                               value="">
                        <input type="submit" name="#" value="Поиск" class="btn">
                    </form>
                    <a style="margin-left: 15px" href='{{URL::route('avatar.index')}}' class="btn btn-white"><i
                        ></i>Вернуться к списку</a>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Edit Avatar</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach($users as $user)
                                    <div class="col-lg-3 col-md-4 col-sm-6 col mb-5 remove__avatar-item">
                                        <form action="{{route('avatar.update', $user->id)}}" method="post">
                                            @method('POST')
                                            @csrf
                                            <div class="img">
                                                <a href="{{ $user->avatar_url }}" class="gallery">
                                                    <img src="{{ $user->avatar_url }}" alt="User avatar">
                                                </a>
                                                <input id="user-1" value="{{'avatars_dashboard/409test.jpg'}}" hidden
                                                       name="avatar">
                                            </div>
                                            <div class="name">
                                                {{$user->name}}
                                            </div>
                                            <button type="submit" class="btn btn-danger mt-0 w-100 reset-avatar">
                                                Reset avatar
                                            </button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-center">
            <nav class="d-flex justify-items-center justify-content-between">
                <div class="d-flex justify-content-between flex-fill d-sm-none">
                    <ul class="pagination">
                        <li class="page-item disabled" aria-disabled="true">
                            <span class="page-link">« Previous</span>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#" rel="next">Next »</a>
                        </li>
                    </ul>
                </div>
                <div>
                    {{$users->appends(request()->input())->links()}}
                </div>
            </nav>
        </div>
    </div>
@endsection

