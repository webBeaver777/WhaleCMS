@extends('layouts.error')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Недостаточно прав') }}</div>

                    <div class="card-body">
                        <div class="alert alert-warning" role="alert">
                            <h4 class="alert-heading">{{ __('Доступ ограничен!') }}</h4>
                            <p>{{ __('Вашей учетной записи не предоставлены необходимые права доступа для работы с системой.') }}</p>
                            <hr>
                            <p class="mb-0">{{ __('Пожалуйста, обратитесь к администратору системы для получения соответствующих прав доступа.') }}</p>
                        </div>

                        <div class="text-center mt-4">
                            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn btn-secondary">
                                {{ __('Выйти из системы') }}
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection