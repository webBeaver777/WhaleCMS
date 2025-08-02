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
                                        <fieldset disabled>
                                            <div class="form-group">
                                                <label for="disabledTextInput">Force ID</label>
                                                <input
                                                    type="text" id="disabledTextInput" class="form-control"
                                                    placeholder="Disabled input"
                                                    value="{{ $testimonial->name }}"
                                                >
                                            </div>
                                            <div class="form-group">
                                                <label for="disabledTextInput">Wallet address</label>
                                                <input
                                                    type="text" id="disabledTextInput" class="form-control"
                                                    placeholder="Disabled input"
                                                    value="{{ $testimonial->wallet_address }}"
                                                >
                                            </div>
                                            <div class="form-group">
                                                <label for="disabledTextInput">Estimation</label>
                                                <input
                                                    type="text" id="disabledTextInput" class="form-control"
                                                    placeholder="Disabled input"
                                                    value="{{ $testimonial->estimation }}"
                                                >
                                            </div>
                                            <div class="form-group">
                                                <label for="disabledTextInput">Status</label>
                                                <input
                                                    type="text" id="disabledTextInput" class="form-control"
                                                    placeholder="Disabled input"
                                                    value="{{ $testimonial->status }}"
                                                >
                                            </div>
                                            <div class="form-group">
                                                <label for="disabledTextInput">Favorite</label>
                                                <input
                                                    type="text" id="disabledTextInput" class="form-control"
                                                    placeholder="Disabled input"
                                                    value="{{ $testimonial->favorite ? 'Yes' : 'No' }}"
                                                >
                                            </div>
                                            <div class="form-group">
                                                <label for="Textarea">Preview</label>
                                                <textarea
                                                    class="form-control" id="Textarea" rows="3"
                                                >{{ $testimonial->description }}</textarea>
                                            </div>
                                        </fieldset>
                                    </form>
                                    @if($testimonial->status === 'in_review')
                                        <button class="btn btn-success" onclick="testimonialAccept()">
                                            <i class="tim-icons icon-check-2"></i> Accept
                                        </button>
                                        <button class="btn btn-danger" onclick="testimonialDecline()">
                                            <i class="tim-icons icon-simple-remove"></i> Decline
                                        </button>

                                    @elseif($testimonial->status === 'declined')
                                        <button class="btn btn-success" onclick="testimonialAccept()">
                                            <i class="tim-icons icon-check-2"></i> Accept
                                        </button>

                                    @elseif($testimonial->status === 'accepted')
                                        <button class="btn btn-danger" onclick="testimonialDecline()">
                                            <i class="tim-icons icon-simple-remove"></i> Decline
                                        </button>

                                    @endif
                                    <a href="{{ route('testimonials-text.edit', $testimonial->id) }}">
                                        <button class="btn btn-warning">
                                            <i class="tim-icons icon-pencil"></i> Edit
                                        </button>
                                    </a>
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
    async function testimonialAccept () {
        await $.ajax({
            type: 'POST',
            url: '{{route('testimonials-text.accepted', $testimonial->id)}}',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            },
        })

        await window.location.replace('/testimonials-text')

    }

    async function testimonialDecline () {
        await $.ajax({
            type: 'POST',
            url: '{{route('testimonials-text.declined', $testimonial->id)}}',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            },
        })

        await window.location.replace('/testimonials-text')

    }
    </script>
@endpush
