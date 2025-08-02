$(document).ready(function () {
    imageControl('#feature_image', '#img_upload');
    imageControl('#feature_image_ru', '#img_upload_ru');

    function imageControl(src, dst) {
        $(src).on('change', function () {
            const src = DO_HOST + '/' + $(this).val().replace('do/', '');
            $(dst).attr('src', src);
        });
    }
})
