<div class="modal fade" id="confirmDeleteModalMenu" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteModalMenuLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmDeleteModalMenuLabel">Confirming deletion</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Закрыть">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this item?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form method="post" id="menu-form-delete">
                    @csrf
                    @method('DELETE')
                    <button type="submit" rel="tooltip"
                            class="btn btn-danger"
                            data-toggle="modal" data-target="#confirmDeleteModalMenu"
                    >Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
