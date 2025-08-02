@extends('layouts.app', [
  'class' => 'testimonials-page',
  'classPage' => 'testimonials-page',
  'activePage' => 'testimonials-text.index',
  'title' => __('Отзывы'),
  'menuParent' => 'testimonials',
  'breadcrumbs' => 'Отзывы'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 mb-5">
                    @if (Session::has('flash_message'))
                        <div class="alert alert-danger">
                            <button
                                type="button" aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close"
                            >
                                <i class="tim-icons icon-simple-remove"></i>
                            </button>
                            <span>{{Session::get('flash_message')}}</span>
                        </div>
                    @endif
                    <div class="card ">
                        <div class="card-header">
                            <h4 class="card-title">{{ __('Testimonial') }}</h4>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <a href="{{ route('testimonials-text.create') }}">
                                        <button class="btn btn-info btn-sm">{{ __('Create') }}</button>
                                    </a>
                                </div>
                                <div>
                                    <form action="{{ route('testimonials-text.index') }}" method="GET">
                                        @csrf
                                        <label>
                                            <input
                                                type="text" name="search" class="form-control" placeholder="Search"
                                            >
                                        </label>
                                        <button type="submit" class="btn btn-link"><i class="tim-icons icon-zoom-split"></i>
                                            <span class="d-lg-none d-md-block">{{ __('Search') }}</span>
                                        </button>
                                    </form>
                                </div>
                                <div>
                                    <a href="{{ route('testimonials-text.index') }}">
                                        <button class="btn btn-pinterest btn-sm">{{ __('All testimonial') }}</button>
                                    </a>
                                    <a href="{{ route('testimonials-text.index', ['sort' => 'accepted']) }}">
                                        <button class="btn btn-twitter btn-sm">{{ __('Accepted') }}</button>
                                    </a>
                                    <a href="{{ route('testimonials-text.index', ['sort' => 'declined']) }}">
                                        <button class="btn btn-github btn-sm">{{ __('Declined') }}</button>
                                    </a>
                                    <a href="{{ route('testimonials-text.index', ['sort' => 'in_review']) }}">
                                        <button class="btn btn-sm">{{ __('In review') }}</button>
                                    </a>
                                    <a href="{{ route('testimonials-text.index', ['sort' => 'favorite_no']) }}">
                                        <button class="btn btn-info btn-sm">{{ __('Favorite NO') }}</button>
                                    </a>
                                    <a href="{{ route('testimonials-text.index', ['sort' => 'favorite_yes']) }}">
                                        <button class="btn btn-primary btn-sm">{{ __('Favorite YES') }}</button>
                                    </a>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table tablesorter" id="testimonialsTable">
                                    <thead class=" text-primary">
                                    <tr>
                                        <th class="text-center headerSortDown">
                                            {{ __('Creation Date') }}
                                        </th>
                                        <th class="text-center header">
                                            {{ __('User Force ID') }}
                                        </th>
                                        <th class="text-center header">
                                            {{ __('Wallet address') }}
                                        </th>
                                        <th class="text-center header">
                                            {{ __('Estimation') }}
                                        </th>
                                        <th class="text-center header">
                                            {{ __('Preview') }}
                                        </th>
                                        <th class="text-center header">
                                            {{ __('Status') }}
                                        </th>
                                        <th class="text-center header">
                                            {{ __('Favorite') }}
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @foreach($testimonials as $testimonial)
                                        <tr>
                                            <td class="text-center">
                                                <a
                                                    class="text-success"
                                                    href="{{ route('testimonials-text.show', $testimonial->id) }}"
                                                >
                                                    {{ $testimonial->created_at }}
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                <a
                                                    class="text-white"
                                                    href="{{ route('testimonials-text.show', $testimonial->id) }}"
                                                >
                                                    {{ $testimonial->name }}
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                <a
                                                    class="text-white"
                                                    href="{{ route('testimonials-text.show', $testimonial->id) }}"
                                                >
                                                    {{ $testimonial->wallet_address }}
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                <a
                                                    class="text-danger"
                                                    href="{{ route('testimonials-text.show', $testimonial->id) }}"
                                                >
                                                    {{ $testimonial->estimation }}
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                <a
                                                    class="text-white"
                                                    href="{{ route('testimonials-text.show', $testimonial->id) }}"
                                                >
                                                    {{ $testimonial->description }}
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                <a
                                                    class="{{ $testimonial->status === 'accepted' ? 'text-success' : 'text-warning' }}"
                                                    href="{{ route('testimonials-text.show', $testimonial->id) }}"
                                                >
                                                    {{ $testimonial->status }}
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                <div class="dropdown">
                                                    <button
                                                        class="btn btn-secondary dropdown-toggle" type="button"
                                                        id="favorite" data-toggle="dropdown" aria-haspopup="true"
                                                        aria-expanded="false"
                                                    >
                                                        {{ $testimonial->favorite ? 'Yes' : 'No' }}
                                                    </button>
                                                    <div class="dropdown-menu" aria-labelledby="favorite">
                                                        @if(!empty($testimonial->favorite))
                                                            <button
                                                                class="dropdown-item" type="button"
                                                                onclick="favorite({{ $testimonial->id }}, 0)"
                                                            >No
                                                            </button>
                                                        @else
                                                            <button
                                                                class="dropdown-item" type="button"
                                                                onclick="favorite({{ $testimonial->id }}, 1)"
                                                            >Yes
                                                            </button>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center">{{ $testimonials->links() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
    $(function () {
        $('#testimonialsTable').tablesorter({ sortList: [[6, 1]] });
    });

    async function favorite (id, favorite) {
        await $.ajax({
            type: 'POST',
            url: 'testimonials-text/favorite/' + id,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            },
            data: {
                favorite: favorite
            },
        })

        await window.location.replace('/testimonials-text')
    }

    </script>
@endpush
