@php use App\Models\Roadmap; @endphp
{{-- Button trigger modal --}}
<button type="button" class="btn btn-primary btn-sm my-2" data-toggle="modal" data-target="#createRoadmapModal">
    Create
</button>

{{--    Modal   --}}
<div class="modal fade modal-black" id="createRoadmapModal" tabindex="-1" role="dialog"
     aria-labelledby="createRoadmapModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="createRoadmapModalLabel">Create roadmap</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                    <i class="tim-icons icon-simple-remove"></i>
                </button>
            </div>
            <form method="POST" action="{{ route('content.roadmap.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Title:</label>
                        <input class="form-control" required type="text" name="title">
                    </div>
                    <div class="form-group">
                        <label>Date:</label>
                        <input class="form-control datetimepicker" name="date" type="text">
                    </div>
                    <div class="form-group">
                        <label>Date quarterly:</label>
                        <input class="form-control" name="quarterly_date" type="text">
                    </div>
                    <div class="form-group">
                        <label>Done:</label>
                        <select class="form-control" style="background-color: #212941" name="done">
                            <option value="0">False</option>
                            <option value="1">True</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Sort id:</label>
                        <select class="form-control" style="background-color: #212941" name="sort_id">
                            @for($i = 1; $i <= Roadmap::count() + 1; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>
