{{--  Button trigger modal  --}}
<div class="d-flex mb-5">
    <a type="button" class="btn btn-info btn-sm mr-3" href="{{ route('content.footer.index') }}">Back</a>
    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#footerFieldCreateModal">
        Add translation
    </button>
</div>

{{--  Modal  --}}
<div class="modal modal-black fade" id="footerFieldCreateModal" tabindex="-1" role="dialog"
     aria-labelledby="footerFieldCreateModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="footerFieldCreateModalLabel">Create translation</h3>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                    <i class="tim-icons icon-simple-remove"></i>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="{{ route('content.footer.storeLanguage') }}">
                    @method('POST')
                    @csrf
                    <input class="d-none" name="translatable_type" value="footer">
                    <input class="d-none" name="translatable_id" value="{{ $id }}">
                    <input class="d-none" name="field" value="title">
                    <input class="d-none" name="id">
                    <div class="form-group">
                        <label class="text-primary" for="field-language">Language field</label>
                        <select class="selectpicker" id="field-language" name="language"
                                data-style="select-with-transition" title="Select language" required>
                            <option disabled>Choose language</option>
                            <option value="en">EN</option>
                            <option value="ru">RU</option>
                            <option value="cn">CN</option>
                            <option value="hi">HI</option>
                            <option value="vi">VI</option>
                            <option value="es">ES</option>
                            <option value="id">ID</option>
                            <option value="fr">FR</option>
                            <option value="ko">KO</option>
                            <option value="ar">AR</option>
                            <option value="ur">UR</option>
                        </select>
                    </div>
                    @if(isset($footer->parent_id))
                        <div class="form-group">
                            <label class="text-primary" for="link">Enter link</label>
                            <input class="form-control" id="link" name="link">
                        </div>
                    @endif
                    <div class="form-group">
                        <label class="text-primary" for="field-text">Enter text field</label>
                        <textarea class="form-control" id="field-text" name="text" rows="3" required></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" id="footerFieldCreateSubmit" class="btn btn-info">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
