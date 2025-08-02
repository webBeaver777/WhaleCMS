<div class="row">
    <div class="col-12">
        <div id="body-table">
            <table class="table">
                <thead>
                <tr>
                    <th class="text-center" style="width: 5rem">#</th>
                    <th style="width: 5rem">Fields</th>
                    <th style="width: 5rem">Language</th>
                    <th style="width: auto">Text</th>
                    <th class="text-right">Actions</th>
                </tr>
                </thead>
                <tbody>
                @php $count = 1 @endphp
                @foreach($translations as $item)
                    @if($item->field === $attribute)
                        <tr>
                            <td class="text-center">{{ $count++  }}</td>
                            <td><p class="text-success text-uppercase">{{ $item->field }}</p></td>
                            <td><p class="text-center text-danger text-uppercase">{{ $item->language }}</p></td>
                            <td>
                                @if($item->field == 'content')
                                    <textarea type="text" class="form-control" name="description" rows="3">{{ $item->text }}</textarea>
                                @else
                                    {{ $item->text }}
                                @endif
                            </td>
                            <td class="d-flex justify-content-end">
                                <a href="{{route('content.terms.show.language', $item->id)}}">
                                    <button type="button" rel="tooltip"
                                            class="btn btn-success btn-sm btn-icon mr-1"
                                            id="edit-about-language"
                                    >
                                        <i class="tim-icons icon-settings"></i>
                                    </button>
                                </a>
                                <form method="POST"
                                      action="{{ route('content.terms.destroy.language', $item->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" rel="tooltip"
                                            class="btn btn-danger btn-sm btn-icon"
                                            onclick="return confirm('{{ __("Are you sure you want to delete this terms?") }}');">
                                    >
                                        <i class="tim-icons icon-simple-remove"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endif
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('js')
    <script>
        $(document).ready(function () {
            $('.table').each(async function () {
                if ($(this).find('tr').length < 2) {
                    $(this).hide();
                }
            });
        });
    </script>
@endpush
