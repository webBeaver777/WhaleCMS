@extends('layouts.app', [
    'activePage' => 'user.statistic.index',
    'menuParent' => 'laravel',
    'titlePage' => __('User statistic'),
    'breadcrumbs' => 'user'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">{{ __('Новые пользователи') }}</h4>
                            <button class="btn btn-sm btn-secondary float-right" onclick="location.reload()"><i class="tim-icons icon-refresh-02"></i></button>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label class="fs-3">за <b>месяц</b></label>
                                <input class="form-control text-secondary" value="{{ $monthCount }}" disabled />
                            </div>
                            <div class="form-group">
                                <label class="fs-3">за <b>неделю</b></label>
                                <input class="form-control text-secondary" value="{{ $weekCount }}" disabled />
                            </div>
                            <div class="form-group">
                                <label class="fs-3">за <b>сутки</b></label>
                                <input class="form-control text-secondary" value="{{ $dayCount }}" disabled />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
