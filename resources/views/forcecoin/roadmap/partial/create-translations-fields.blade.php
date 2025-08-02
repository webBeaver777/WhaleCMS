{{--  Button trigger modal  --}}
<div class="d-flex mb-5">
    @if(!Session::has('redirect_url'))
        {{ Session::put('redirect_url', URL::previous()) }}
    @endif
    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#roadmapFieldCreateModal">
        Add field
    </button>
</div>

{{--  Modal  --}}
<div class="modal modal-black fade" id="roadmapFieldCreateModal" tabindex="-1" role="dialog"
     aria-labelledby="roadmapFieldCreateModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="roadmapFieldCreateModalLabel">Create field</h3>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                    <i class="tim-icons icon-simple-remove"></i>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="{{ route('forcecoin.roadmap.store.language') }}">
                    @csrf
                    <input class="d-none" name="translatable_type" value="forcecoin_roadmap">
                    <input class="d-none" name="translatable_id" value="{{$roadmap->id}}">

                    <div class="form-group">
                        <label class="text-primary" for="field-title">Enter title field</label>
                        <select class="selectpicker" id="field-title" name="field" data-style="select-with-transition"
                                title="Select title" required>
                            <option value="name">Name</option>
                            <option value="point_text">Point Text</option>
                            <option value="items">Items</option>
                        </select>
                    </div>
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
                    <div class="form-group">
                        <label class="text-primary" for="field-text">Enter text field</label>
                        <textarea class="form-control" id="field-text" name="text" rows="3" required></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" id="roadmapFieldCreateSubmit" class="btn btn-info">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
