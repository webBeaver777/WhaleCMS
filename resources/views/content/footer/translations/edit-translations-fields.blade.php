{{--  Modal  --}}
<div class="modal modal-black fade" id="footerFieldEditModal" tabindex="-1" role="dialog"
     aria-labelledby="footerFieldEditModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="footerFieldEditModalLabel">Edit translations</h3>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                    <i class="tim-icons icon-simple-remove"></i>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" id="language-form-update">
                    @csrf
                    @method('POST')
                    <input class="d-none" name="id" id="field-id">
                    <input class="d-none" name="translatable_id" value="{{ $footer->id }}">
                    <input class="d-none" name="field" value="title">
                    <input class="d-none" name="translatable_type" value="footer">
                    <div class="form-group">
                        <label class="text-primary" for="field-language">Language title</label>
                        <select class="selectpicker" id="field-language-update" name="language"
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
                            <input class="form-control" id="field-link-update" name="link" required>
                        </div>
                    @endif
                    <div class="form-group">
                        <label class="text-primary" for="field-text">Enter text field</label>
                        <textarea class="form-control" id="field-text-update" name="text" rows="3" required></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" id="footerFieldEditSubmit" class="btn btn-info">Edit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        async function showLanguage(id) {
            await $.ajax({
                type: 'GET',
                url: `/content/footer/show-language/${id}`,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
            }).then((response) => {
                console.log(response)
                $('#language-form-update').attr('action', '{{ url('/') }}' + `/content/footer/store-languages`);
                $('#field-id').val(response.id);
                $('#field-title-update').val(response.field).change();
                $('#field-language-update').val(response.language).change();
                $('#field-link-update').val(response.link);
                $('#field-text-update').val(response.text);
            });
        }
    </script>
@endpush
