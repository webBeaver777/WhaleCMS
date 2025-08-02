<div class="row">
    <div class="col-12">
        <h3 class="d-flex justify-content-center text-primary mt-4">Service info</h3>
        <table class="table">
            <thead>
            <tr>
                <th style="width: 15%">Name</th>
                <th class="text-right" style="width: 20%">Add language</th>
            </tr>
            </thead>
            <tbody>
            @foreach($footer as $item)
                @if($item->type === 'service-info')
                    <tr>
                        <td>
                            <p class="text-success text-uppercase">{{ $item->name }}</p>
                        </td>
                        <td class="td-actions text-right">
                            <a href="{{ route('content.footer.showLanguages', $item->id) }}">
                                <button type="button" class="btn btn-info btn-sm btn-icon social-update-button">
                                    <i class="tim-icons icon-settings"></i>
                                </button>
                            </a>
                        </td>
                    </tr>
                @endif
            @endforeach
            </tbody>
        </table>
    </div>
</div>
