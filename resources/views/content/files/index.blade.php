@extends('layouts.app', [
  'activePage' => 'content.files.index',
  'menuParent' => 'roadmap',
  'breadcrumbs' => 'roadmap'
])

@section('content')
    <div class="content">
        <h1>Files</h1>
        @if(Session::has('success'))
            <div class="alert alert-success" role="alert">
                {{ Session::get('success') }}
            </div>
        @endif

        <div class="row">
            <div class="col-8 col-xs-12">
                <div id="content-files">
                    @include('content.files.list')
                </div>
            </div>
            <div class="col-4 col-xs-12">
                @include('content.files.form')
            </div>
        </div>
    </div>
@endsection

@push('css')
    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />

    <style>
        .dropzone {
            overflow-y: auto;
            border: 0;
            background: transparent;
        }
        .dz-preview {
            width: 100%;
            margin: 0 !important;
            height: 100%;
            padding: 15px;
            position: absolute !important;
            top: 0;
        }
        .dz-photo {
            height: 100%;
            width: 100%;
            overflow: hidden;
            border-radius: 12px;
            background: #eae7e2;
        }
        .dz-thumbnail {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .dz-image {
            width: 90px !important;
            height: 90px !important;
            border-radius: 6px !important;
        }
        .dz-remove {
            display: none !important;
        }
        .dz-delete {
            width: 24px;
            height: 24px;
            background: rgba(0, 0, 0, 0.57);
            position: absolute;
            opacity: 1;
            transition: all 0.2s ease;
            top: 30px;
            right: 30px;
            border-radius: 100px;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .dz-delete > svg {
            transform: scale(0.75);
            cursor: pointer;
        }
        .dz-preview:hover .dz-delete,
        .dz-preview:hover .dz-remove-image {
            opacity: 1;
        }
        .dropzone .dz-preview.dz-image-preview {
            background: none;
        }
        .dropzone .dz-preview .dz-details {
            opacity: 1;
            background-color: #3d2f58;
            border-radius: 10px;
            height: 100%;
        }
        .dz-message {
            height: 100%;
            margin: 0 !important;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .dz-size {
            color: #fff;
            padding: 12px 0;
        }
        .dropzone-drag-area {
            height: 150px;
            position: relative;
            padding: 0 !important;
            border-radius: 10px;
            border: 2px dashed #2f3d58;
        }
        .was-validated .form-control:valid {
            border-color: #dee2e6 !important;
            background-image: none;
        }
        .file-delete {
            width: 24px;
            background: #cd52e1;
            border-radius: 50%;
            cursor: pointer;
            outline: none !important;
        }
        .file-lock {
            background: none;
            width: 24px;
            font-size: 18px;
            border-radius: 50%;
            cursor: pointer;
            padding: 0 10px 0 10px !important;
            outline: none !important;
        }
        .file-lock.unlocked i {
            color: #707070;
        }
        .file-lock.locked i {
            color: #cd52e1;
        }
    </style>
@endpush

@push('js')
    <script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
    <script>

        Dropzone.autoDiscover = false;

        /**
         * Setup dropzone
         */
        $('#formDropzone').dropzone({
            previewTemplate: $('#dzPreviewContainer').html(),
            url: 'files/upload',
            addRemoveLinks: true,
            autoProcessQueue: false,
            uploadMultiple: false,
            parallelUploads: 1,
            maxFiles: 1,
            acceptedFiles: '.jpeg, .jpg, .png, .gif, .pdf',
            thumbnailWidth: 900,
            thumbnailHeight: 600,
            previewsContainer: "#previews",
            timeout: 0,
            init: function()
            {
                myDropzone = this;

                this.on('addedfile', function(file) {
                    $('.dropzone-drag-area').removeClass('is-invalid').next('.invalid-feedback').hide();
                });
            },
            success: function(file, response)
            {
                // hide form and show success message
                // $('#formDropzone').fadeOut(600);
                setTimeout(function() {
                    $('#successMessage').removeClass('d-none');
                }, 600);
            }
        });

        /**
         * Form on submit
         */
        $('#formSubmit').on('click', function(event) {
            event.preventDefault();
            var $this = $(this);

            // show submit button spinner
            $this.children('.spinner-border').removeClass('d-none');

            // validate form & submit if valid

            if ($('#formDropzone')[0].checkValidity() === false) {
                event.stopPropagation();

                // show error messages & hide button spinner
                $('#formDropzone').addClass('was-validated');

                $this.children('.spinner-border').addClass('d-none');

                // if dropzone is empty show error message
                if (!myDropzone.getQueuedFiles().length > 0) {
                    $('.dropzone-drag-area').addClass('is-invalid').next('.invalid-feedback').show();
                }

            } else {

                // if everything is ok, submit the form
                if(myDropzone.files.length) {
                    if (window.confirm("Do you really want to add or update this file?")) {
                        myDropzone.processQueue();
                    }
                }

                myDropzone.on("queuecomplete", function(a,b,c){
                    $.ajax({
                        type: 'GET',
                        url: `/content/files/ajax`,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        },
                        success: function (res) {
                            $('#content-files').html(res).promise().done( function() {
                                $('.dz-delete').delay(5000).trigger('click');
                                init()
                            });
                        }
                    });
                });
            }
        });

        function init(){
            $('.file-delete').on('click', function() {

                if (window.confirm("Do you really want to delete this file?")) {
                    $.ajax({
                        type: 'POST',
                        url: `/content/files/delete/${this.id}`,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        },
                        error: function (data) {
                            if( data.status === 422 ) {
                                let message = $.parseJSON(data.responseText)['message'];
                                alert(message);
                            }
                        },
                        success: function (res) {
                            $('#content-files').html(res).promise().done( function() {
                                // success
                                init()
                            });
                        }
                    });
                }

            });

            $('.file-lock').on('click', function() {

                if (window.confirm("Do you really want to lock/unlock this file?")) {
                    $.ajax({
                        type: 'POST',
                        url: `/content/files/lock/${this.id}`,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        },
                        success: function (res) {
                            $('#content-files').html(res).promise().done( function() {
                                // success
                                init()
                            });
                        }
                    });
                }

            });
        }

        $( document ).ready(function() {
            init();
        });
    </script>
@endpush
