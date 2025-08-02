<div class="row">
    <div class="col-md-12">
        @if($files->count())
            @foreach($files as $section => $list)
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title">{{ $section }}</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped fit-content" id="{{ $section }}">
                                <thead class="text-primary">
                                <tr>
                                    <th style="width:50%">
                                        filename
                                    </th>
                                    <th style="width:20%">
                                        locale
                                    </th>
                                    <th style="width:20%">
                                        filesize
                                    </th>
                                    <th>
                                        Delete / Lock
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($list as $file)
                                    <tr>
                                        <td>
                                            <a target="_blank" href="{{ $file->link }}">{{ $file->filename }}</a>
                                            {!! $file->is_default ? '<span class="badge badge-primary">locked</span>' : '' !!}
                                        </td>
                                        <td>
                                            {{ $file->locale }}
                                        </td>
                                        <td>
                                            {{ $file->human_filesize }}
                                        </td>
                                        <td>
                                            <button id="{{ $file->id }}" class="file-delete border-0 p-0" type="button">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" id="times"><path fill="#FFFFFF" d="M13.41,12l4.3-4.29a1,1,0,1,0-1.42-1.42L12,10.59,7.71,6.29A1,1,0,0,0,6.29,7.71L10.59,12l-4.3,4.29a1,1,0,0,0,0,1.42,1,1,0,0,0,1.42,0L12,13.41l4.29,4.3a1,1,0,0,0,1.42,0,1,1,0,0,0,0-1.42Z"></path></svg>
                                            </button>
                                            <button id="{{ $file->id }}" class="file-lock{{ $file->is_default ? ' locked' : ' unlocked' }} border-0 p-0" type="button">
                                                <i class="tim-icons icon-lock-circle"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="card">
                <div class="card-body">
                    No items
                </div>
            </div>
        @endif
    </div>
</div>
