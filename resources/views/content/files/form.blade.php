<form class="dropzone overflow-visible p-0" id="formDropzone" method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    <div class="form-group">
        <label for="section-field">Product</label>
        <select id="section-field" name="section" class="form-control">
            @foreach($sections as $section)
                <option value="{{ $section }}">{{ $section }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label for="locale-field">Locale</label>
        <select id="locale-field" name="locale" class="form-control">
            @foreach($locales as $local)
                <option value="{{ $local->value }}">{{ $local->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label for="dropzone-field">File upload</label>
        <div class="dropzone-drag-area form-control" id="previews">
            <div class="dz-message text-muted opacity-50" data-dz-message>
                <span>Drag file here to upload</span>
            </div>

            <div class="d-none" id="dzPreviewContainer">
                <div class="dz-preview dz-file-preview">
                    <div class="dz-details">
                        <div class="dz-filename"><span data-dz-name></span></div>
                        <div class="dz-size" data-dz-size></div>
                        <div class="progress">
                            <div class="progress-bar progress-bar-primary" role="progressbar" data-dz-uploadprogress></div>
                        </div>
                    </div>
                    <button class="dz-delete border-0 p-0" type="button" data-dz-remove>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" id="times"><path fill="#FFFFFF" d="M13.41,12l4.3-4.29a1,1,0,1,0-1.42-1.42L12,10.59,7.71,6.29A1,1,0,0,0,6.29,7.71L10.59,12l-4.3,4.29a1,1,0,0,0,0,1.42,1,1,0,0,0,1.42,0L12,13.41l4.29,4.3a1,1,0,0,0,1.42,0,1,1,0,0,0,0-1.42Z"></path></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<button class="btn btn-primary fw-medium py-3 px-4 mt-3" id="formSubmit" type="submit">
    <span class="spinner-border spinner-border-sm d-none me-2" aria-hidden="true"></span>
    Submit file
</button>
