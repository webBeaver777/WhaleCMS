<div class="row">
    <div class="col-12">
        <h3 class="d-flex justify-content-center text-primary">All Rights reserved</h3>
        <div class="d-flex align-items-center">
            @foreach($footer as $item)
                @if($item->type === 'all-right')
                    <input type="text" class="form-control"
                           old_value="{{ $item->name }}"
                           value="{{ $item->name }}"
                           id="all-right-input"
                           all-right-update-id="{{ $item->id }}"
                    >
                @endif
            @endforeach
            <button class="btn btn-primary ml-5"
                    id="all-right-button"
            >Edit
            </button>
        </div>
    </div>
</div>

@push('js')
    <script>
        $('#all-right-button').on('click', async function () {
            let allRight = $('#all-right-input');
            let name = allRight.val();
            let id = allRight.attr('all-right-update-id');

            if (! name) {
                allRight.val(allRight.attr('old_value'));

                $('#footer-alert').prepend(`
                        <div class="alert alert-danger" role="alert">
                            Footer block no update, field empty !
                        </div>
                    `)

                $("html, body").animate({scrollTop: 0}, "slow");
                setTimeout(function () {
                    $(".alert").remove();
                }, 2500);

                return
            }

            await $.ajax({
                url: `footer/update/${id}`,
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data: {
                    name: name,
                    type: 'all-right',
                    parent_id: null
                }
            }).then((response) => {
                name = response.name

                $('#footer-alert').prepend(`
                        <div class="alert alert-success" role="alert">
                            Footer block update successfully!
                        </div>
                    `)

                $("html, body").animate({scrollTop: 0}, "slow");
                setTimeout(function () {
                    $(".alert").remove();
                }, 2500);
            })
        });
    </script>
@endpush
