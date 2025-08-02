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
                                                <label>Force ID</label>
                                                <input
                                                    type="text" class="form-control"
                                                    placeholder="Disabled input"
                                                    value="{{ $testimonial->name }}"
                                                    disabled
                                                >
                                            </div>
                                            <div class="form-group">
                                                <label>Wallet address</label>
                                                <input
                                                    type="text" class="form-control"
                                                    placeholder="Disabled input"
                                                    value="{{ $testimonial->wallet_address }}"
                                                    disabled
                                                >
                                            </div>
                                            <div class="form-group">
                                                <label>Estimation</label>
                                                <input
                                                    type="text" class="form-control"
                                                    value="{{ $testimonial->estimation }}"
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
                                                                {{ $testimonial->status === 'accepted' ? 'checked' : '' }}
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
                                                            {{ $testimonial->favorite === 1 ? 'checked' : '' }}
                                                        >
                                                        <span class="form-check-sign"></span>
                                                        Favorite
                                                    </label>
                                                </div>
                                            </div>
                                            <br>
                                            <div class="form-group">
                                                <label><b>Preview</b></label>
                                                <label for="description"></label><textarea
                                                    class="form-control" id="description" rows="3"

                                                >{{ $testimonial->description }}</textarea>
                                            </div>
                                        </fieldset>
                                    </form>
                                    <button
                                        onclick="sendForm()"
                                        class="btn btn-success animation-on-hover" type="button"
                                    >Update
                                    </button>
                                    <form
                                        action="/testimonials-text/{{$testimonial->id}}" class="d-inline" method="POST"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-warning">
                                            <i class="tim-icons icon-trash-simple"></i> Delete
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
            url: '{{route('testimonials-text.update', $testimonial->id)}}',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            },
            data: {
                estimation: $('#estimation').val(),
                status: accepted ? 'accepted' : 'in_review',
                favorite: favorite ? 1 : null,
                description: $('#description').val(),
            },
        })

        await window.location.replace('/testimonials-text')

    }
    </script>
@endpush
