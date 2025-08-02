<h3 class="d-flex justify-content-center text-primary mt-4">Menu</h3>
@include('content.footer.partial.menu-confirm-modal-delete')
<div class="row">
    @foreach($footer as $item)
        @if($item->type === 'menu' && empty($item->parent_id))
            <div class="col-4">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="text-success">{{ $item->name }}</p>
                            <a href="{{ route('content.footer.showLanguages', $item->id) }}">
                                <button type="button"
                                        class="btn btn-info btn-sm btn-icon social-update-button">
                                    <i class="tim-icons icon-settings"></i>
                                </button>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @php $count = 0 @endphp
                        <ul>
                            @foreach($item->children as $val)
                                @php $count ++ @endphp
                                <li class="list-unstyled d-flex justify-content-between align-items-center mb-2">
                                    <input class="form-control" id="input-menu-{{ $val->id }}"
                                           old_value="{{ $val->name }}" value="{{ $val->name }}">
                                    <div class="d-flex ml-2">
                                        <button type="button" class="btn btn-info btn-sm btn-icon menu-update-button"
                                                menu-update-id="{{ $val->id }}">
                                            <i class="tim-icons icon-check-2"></i>
                                        </button>
                                        <a href="{{ route('content.footer.showLanguages', $val->id) }}">
                                            <button type="button"
                                                    class="btn btn-info btn-sm btn-icon">
                                                <i class="tim-icons icon-settings"></i>
                                            </button>
                                        </a>
                                        @if($loop->count > 1)
                                            <button type="submit" rel="tooltip"
                                                    class="btn btn-danger btn-sm btn-icon menu-delete-button"
                                                    menu-delete-button="{{ $val->id }}"
                                                    data-toggle="modal" data-target="#confirmDeleteModalMenu"
                                            >
                                                <i class="tim-icons icon-simple-remove"></i>
                                            </button>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                        @if($count <= 7)
                            <div class="d-flex justify-content-center">
                                <button class="btn btn-primary btn-sm menu-create-button"
                                        data-toggle="modal"
                                        data-target="#menuFieldFooterCreateModal"
                                        menu-item-id="{{ $item->id }}"
                                        show-icon="{{$item->name == 'Partners'}}"
                                >add item
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    @endforeach
</div>
@include('content.footer.partial.create-menu-modal')

@push('js')
    <script>
        $('.menu-update-button').each(async function () {
            $(this).on('click', async function () {
                let id = $(this).attr('menu-update-id');
                let menuInput = $(`#input-menu-${id}`);

                if (!menuInput.val()) {
                    menuInput.val(menuInput.attr('old_value'));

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
                        name: menuInput.val()
                    }
                }).then((response) => {
                    menuInput.val(response.name)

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

        $('.menu-delete-button').each(async function () {
            $(this).on('click', async function () {
                let id = $(this).attr('menu-delete-button')
                $('#menu-form-delete').attr('action', '{{ url('/') }}' + `/content/footer/${id}`);
            });
        });
    </script>
@endpush
