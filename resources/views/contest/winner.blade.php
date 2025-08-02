@php
    $has_winners = false;
    if (isset($contest) && $contest->getWinner()) {
        $has_winners = true;
    }
@endphp

<div class="row">
    <div class="col-sm-8">
        <div class="p-4 mt-auto" id="repeater" style="display:{{ $has_winners ? 'block' : 'none' }}">
            <div data-repeater-list="winners">
                @if(isset($contest) && $contest->getWinner() && count($contest->getWinner()) > 0)
                    @foreach($contest->getWinner() as $winner)
                        <div data-repeater-item class="d-flex align-items-start mb-2">
                            <label
                                class="col-4 col-form-label">{{ __('Добавить winner-a:') }}</label>
                            <input class="form-control" type="text" name="acc" value="{{ $winner->acc }}">
                            <div class="d-flex align-items-start ml-2">
                                <label class="ml-3" for="ratingSelect">Оценка</label>
                                <select name="id" class="form-control ml-3"
                                        style="width: 5em; background-color: #27293d"
                                        id="ratingSelect">
                                    @for($i = 1; $i < 11; $i++)
                                        @if($winner->id == $i)
                                            <option selected value="{{ $i }}">{{ $i }}</option>
                                        @else
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endif
                                    @endfor
                                </select>
                            </div>
                            <button class="btn btn-danger btn-sm col-2 ml-3"
                                    data-repeater-delete
                                    type="button">Delete
                            </button>
                        </div>
                    @endforeach
                @endif
                <div data-repeater-item class="d-flex align-items-start mb-2">
                    <label
                        class="col-4 col-form-label">{{ __('Добавить winner-a:') }}</label>
                    <input class="form-control" type="text" name="acc" id="acc">
                    <div class="d-flex align-items-start ml-2">
                        <label class="ml-3" for="ratingSelect">Оценка</label>
                        <select name="id" class="form-control ml-3"
                                style="width: 5em; background-color: #27293d"
                                id="ratingSelect">
                            @for($i = 1; $i < 11; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <button class="btn btn-danger btn-sm col-2 ml-3"
                            data-repeater-delete
                            type="button">Delete
                    </button>
                </div>
            </div>
            <input data-repeater-create type="button"
                   class="btn btn-info btn-sm ml-3"
                   value="add winner">
        </div>
        @if(!$has_winners)
            <input class="btn btn-primary btn-sm" type="button" value="Add winners" id="winnersButton">
        @endif
    </div>
</div>
