@php use App\Models\Roadmap; @endphp
{{--    Modal   --}}
<div class="modal fade modal-black" id="updateRoadmapModal" tabindex="-1" role="dialog"
     aria-labelledby="updateRoadmapModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="updateRoadmapModalLabel">Update roadmap</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                    <i class="tim-icons icon-simple-remove"></i>
                </button>
            </div>
            <form method="POST" id="form-update">
                @csrf
                <div class="modal-body" id="update-modal">
                    <div class="form-group">
                        <label>Title:</label>
                        <input class="form-control" id="title-update" required type="text" name="title">
                    </div>
                    <div class="form-group">
                        <label>Date:</label>
                        <input class="form-control datetimepicker" id="date-update" name="date" type="text">
                    </div>
                    <div class="form-group">
                        <label>Date quarterly:</label>
                        <input class="form-control" id="quarterly-date-update" name="quarterly_date" type="text">
                    </div>
                    <div class="form-group">
                        <label>Done:</label>
                        <select class="form-control" style="background-color: #212941" id="done-update" name="done">
                            <option value="0">False</option>
                            <option value="1">True</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Sort id:</label>
                        <select class="form-control" style="background-color: #212941" id="sort-id-update" name="sort_id">
                            @for($i = 1; $i <= Roadmap::count(); $i++)
                                <option selected value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('js')
    <script>
        $('.show-roadmap').on('click', async function () {
            let id = $(this).attr('roadmap-id');
            await $.ajax({
                type: 'GET',
                url: `/content/roadmap/${id}`,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
            }).then((res) => {
                $('#form-update').attr('action', '{{ url('/') }}' + '/content/roadmap/update/' + res.id);
                $('#title-update').val(`${res.title}`)
                $('#date-update').val(`${res.date}`)
                $('#quarterly-date-update').val(`${res.quarterly_date}`)
                $('#done-update').val(`${res.done}`)
                $('#sort-id-update').val(`${res.sort_id}`)
            });
        })
    </script>
@endpush
