<!-- Update Roadmap Modal -->
<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#updateRoadmapModal">
    Update Roadmap Item
</button>

<div class="modal modal modal-black fade" id="updateRoadmapModal" tabindex="-1" aria-labelledby="updateRoadmapModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateRoadmapModalLabel">Update Roadmap Item</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="updateRoadmapForm" method="post" action="{{route('forcecoin.roadmap.updateStaticData', [ 'roadmap' => $roadmap ])}}">
                @csrf
                @method('POST')
                <div class="modal-body">
                    <div class="form-group">
                        <label for="quarterlyDate">New Quarterly Date</label>
                        <input type="text" class="form-control" id="quarterlyDate" value="{{$roadmap->quarterly_date}}" name="quarterly_date">
                    </div>

                    <div class="form-group">
                        <label for="progress">New Progress (%)</label>
                        <input type="number" class="form-control"  value="{{$roadmap->progress}}" id="progress" name="progress" min="0" max="100">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
