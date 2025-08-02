{{-- Button trigger modal --}}
<button type="button" class="btn btn-primary btn-sm my-2" data-toggle="modal" data-target="#createSmartContractModal">
    Create
</button>

{{--    Modal   --}}
<div class="modal fade modal-black" id="createSmartContractModal" tabindex="-1" role="dialog"
     aria-labelledby="createSmartContractModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="createSmartContractModalLabel">Create smart contract</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                    <i class="tim-icons icon-simple-remove"></i>
                </button>
            </div>
            <form method="POST" action="{{ route('content.smart-contracts.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Title:</label>
                        <input class="form-control" required type="text" name="title">
                    </div>
                    <div class="form-group">
                        <label>Label:</label>
                        <input class="form-control datetimepicker" name="label" type="text">
                    </div>
                    <div class="form-group">
                        <label>Contract code:</label>
                        <input class="form-control" name="contract_code" type="text">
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
