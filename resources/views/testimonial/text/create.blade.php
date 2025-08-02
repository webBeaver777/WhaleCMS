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
                    <div class="card ">
                        <div class="card-header">
                            <h4 class="card-title">{{ __('Testimonial') }}</h4>
                        </div>
                        <div class="card-body">
                            <a href="{{ route('testimonials-text.index') }}">
                                <button class="btn btn-primary btn-sm">{{ __('Back') }}</button>
                            </a>
                            <div class="card">
                                <div class="card-body">
                                    <form>
                                        <fieldset>
                                            <div class="form-group">
                                                <label>User ID</label>
                                                <input
                                                    type="text" class="form-control"
                                                    placeholder="User ID"
                                                    value=""
                                                    id="user_id"
                                                >
                                            </div>
                                            <div class="form-group">
                                                <label>Force ID</label>
                                                <input
                                                    type="text" class="form-control"
                                                    placeholder="Force ID"
                                                    value=""
                                                    id="name"
                                                >
                                            </div>
                                            <div class="form-group">
                                                <label>Wallet address</label>
                                                <input
                                                    type="text" class="form-control"
                                                    placeholder="Wallet address"
                                                    value=""
                                                    id="wallet_address"
                                                >
                                            </div>
                                            <div class="form-group">
                                                <label>Estimation</label>
                                                <input
                                                    type="text" class="form-control"
                                                    placeholder="Estimation"
                                                    value=""
                                                    id="estimation"
                                                >
                                            </div>
                                            <div class="form-group">
                                                <div class="form-group">
                                                    <div class="form-check">
                                                        <label class="form-check-label">
                                                            <input
                                                                class="form-check-input" type="checkbox"
                                                                id="accepted"
                                                            >
                                                            <span class="form-check-sign"></span>
                                                            Accepted
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="form-check">
                                                    <label class="form-check-label">
                                                        <input
                                                            class="form-check-input" type="checkbox"
                                                            id="favorite"
                                                        >
                                                        <span class="form-check-sign"></span>
                                                        Favorite
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="description"><b>Preview</b></label>
                                                <textarea
                                                    class="form-control" id="description" rows="3"
                                                ></textarea>
                                            </div>
                                        </fieldset>
                                        <button class="btn btn-success animation-on-hover" type="button" onclick="sendForm()">
                                            Create
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
    async function sendForm () {
        let accepted = $('#accepted').prop('checked');
        let favorite = $('#favorite').prop('checked');
        await $.ajax({
            type: 'POST',
            url: '{{ route('testimonials-text.store') }}',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            },
            data: {
                user_id: $('#user_id').val(),
                name: $('#name').val(),
                wallet_address: $('#wallet_address').val(),
                status: accepted ? 'accepted' : 'in_review',
                favorite: favorite ? 1 : null,
                estimation: $('#estimation').val(),
                description: $('#description').val(),
            },
        })

        await window.location.replace('/testimonials-text')
    }
    </script>
@endpush
