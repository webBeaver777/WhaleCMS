<div class="row">
    <div class="col-12">
        @include('content.footer.partial.social-confirm-modal-delete')
        <h3 class="d-flex justify-content-center text-primary">Social links</h3>
        <table class="table">
            <thead>
            <tr>
                <th style="width: 10%">Social network</th>
                <th class="text-center" style="width: 80%">link</th>
                <th class="text-right" style="width: 10%">Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($footer as $link)
                @if($link->type === 'social')
                    <tr>
                        <td>
                            <p class="text-success text-uppercase">{{ $link->name }}</p>
                        </td>
                        <td>
                            <input
                                type="text"
                                value="{{ $link->link }}"
                                class="form-control input-footer-link"
                                id="input-social-{{ $link->id }}"
                                name="{{ $link->name }}"
                                placeholder="https://example.com/"
                                old-data-link="{{ $link->link }}"
                            >
                        </td>
                        <td class="td-actions text-right">
                            <button type="button" class="btn btn-info btn-sm btn-icon social-update-button"
                                    social-update-id="{{ $link->id }}">
                                <i class="tim-icons icon-check-2"></i>
                            </button>
                            <button type="button" class="btn btn-success btn-sm btn-icon social-back-button"
                                    social-back-id="{{ $link->id }}">
                                <i class="tim-icons icon-simple-remove"></i>
                            </button>
                            <button type="button" class="btn btn-danger btn-sm btn-icon social-delete-button"
                                    social-delete-button="{{ $link->id }}"
                                    data-toggle="modal" data-target="#confirmDeleteModalSocial"
                            >
                                <i class="tim-icons icon-trash-simple"></i>
                            </button>
                        </td>
                    </tr>
                @endif
            @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('js')
    <script>
        $('.social-update-button').each(async function () {
            $(this).on('click', async function () {
                let id = $(this).attr('social-update-id');
                let link = $(`#input-social-${id}`);

                await $.ajax({
                    url: `footer/update/${id}`,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    data: {
                        name: link.attr('name'),
                        link: link.val()
                    }
                }).then((response) => {
                    link.val(response.link)
                    link.attr('old-data-link', response.link)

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
        });

        $('.social-delete-button').each(async function () {
            $(this).on('click', async function () {
                let id = $(this).attr('social-delete-button')
                let name = $(`#input-social-${id}`).val();
                let buttonAttr = $('#social-confirm-delete-button');
                buttonAttr.attr('name-social', `${name}`)
                buttonAttr.attr('id-social', `${id}`)
            });
        });

        $('#social-confirm-delete-button').on('click', async function () {
            let id = $(this).attr('id-social');
            let name = $(this).attr('name-social');

            await $.ajax({
                url: `footer/update/${id}`,
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data: {
                    name: name,
                    link: ''
                }
            }).then(() => {
                $(`#input-social-${id}`).val('');
            });
        });

        $('.social-back-button').each(async function () {
            $(this).on('click', async function () {
                let id = $(this).attr('social-back-id');
                let link = $(`#input-social-${id}`);
                link.val(link.attr('old-data-link'));
            });
        });
    </script>
@endpush
