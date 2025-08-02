{{-- Button trigger modal --}}
<button type="button" class="btn btn-primary btn-sm my-2" data-toggle="modal" data-target="#createFAQModal">
    Create
</button>

{{--    Modal   --}}
<div class="modal fade modal-black" id="createFAQModal" tabindex="-1" role="dialog"
     aria-labelledby="createFAQModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="createFAQModalLabel">Create faq</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                    <i class="tim-icons icon-simple-remove"></i>
                </button>
            </div>
            <form method="POST" action="{{ route('forcecoin.faq.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Question:</label>
                        <input class="form-control" name="question" type="text">
                    </div>
                    <div class="form-group">
                        <label>Answer:</label>
                        <input class="form-control" name="answer" type="text">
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
