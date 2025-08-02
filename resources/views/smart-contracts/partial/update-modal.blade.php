{{--    Modal   --}}
<div class="modal fade modal-black" id="updateSmartContractModal" tabindex="-1" role="dialog"
     aria-labelledby="updateSmartContractModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="updateSmartContractModalLabel">Update smart contract</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                    <i class="tim-icons icon-simple-remove"></i>
                </button>
            </div>
            <form method="POST" id="form-update">
                @method('put')
                @csrf
                <div class="modal-body" id="update-modal">
                    <div class="form-group">
                        <label>Title:</label>
                        <input class="form-control" id="title-update" required type="text" name="title">
                    </div>
                    <div class="form-group">
                        <label>Label:</label>
                        <input class="form-control datetimepicker" id="label-update" name="label" type="text">
                    </div>
                    <div class="form-group">
                        <label>Contract code:</label>
                        <input class="form-control" id="contract-code-update" name="contract_code" type="text">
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
        $('.show-smart-contracts').on('click', async function () {
            let id = $(this).attr('smart-contract-id');
            await $.ajax({
                type: 'GET',
                url: `/content/smart-contracts/${id}`,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
            }).then((res) => {
                console.log(res);
                $('#form-update').attr('action', '{{ url('/') }}' + '/content/smart-contracts/' + res.id);
                $('#title-update').val(`${res.title}`)
                $('#label-update').val(`${res.label}`)
                $('#contract-code-update').val(`${res.contract_code}`)
            });
        })
    </script>
@endpush
