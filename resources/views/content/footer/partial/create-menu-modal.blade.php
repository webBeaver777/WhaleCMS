{{--  Modal  --}}
<div class="modal modal-black fade" id="menuFieldFooterCreateModal" tabindex="-1" role="dialog"
     aria-labelledby="menuFieldFooterCreateModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="menuFieldFooterCreateModalLabel">Create item menu</h3>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                    <i class="tim-icons icon-simple-remove"></i>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="{{ route('content.footer.store') }}" enctype="multipart/form-data">
                    @method('POST')
                    @csrf
                    <input class="d-none" name="type" value="menu">
                    <input class="d-none" id="menu-parent-id" name="parent_id">
                    <div class="form-group">
                        <label class="text-primary" for="name">Enter item menu</label>
                        <input class="form-control" name="name">
                    </div>
                    <div class="form-group">
                        <label class="text-primary" for="name">Enter EN link</label>
                        <input class="form-control" name="link" required>
                    </div>
                    <div class="form-group" id="showIcon" style="display: none">
                        <label class="text-primary" for="icon">Select icon</label>
                        <input class="form-control" type="file" name="icon">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" id="menuFieldFooterCreateSubmit" class="btn btn-info">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        $('.menu-create-button').each(async function () {
            $(this).on('click', async function () {
                let parentId = $(this).attr('menu-item-id');
                let showIcon = $(this).attr('show-icon');
                if (showIcon == 1) {
                    $('#showIcon').show();
                }
                $('#menu-parent-id').val(parentId)
            });
        });
    </script>
@endpush
