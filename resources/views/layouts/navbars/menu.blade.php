<ul class="nav">
@foreach ($menu as $key => $value)
    <li class="{{ $value['active'] ? ' active' : '' }}">
        @if($value['items'])
        <a data-toggle="collapse" href="#{{ $key }}">
            <i class="{{ $value['icon'] }}"></i>
            <p>
                {{ $value['name'] }}
                <b class="caret"></b>
            </p>
        </a>
        <div class="collapse {{ $value['active'] ? ' show' : '' }}" id="{{ $key }}">
            <ul class="nav">
                @foreach ($value['items'] as $item)
                    <li class="{{ $item['active'] ? ' active' : '' }}">
                        <a href="{{ $item['link'] }}">
                            <span class="sidebar-mini-icon">List</span>
                            <span class="sidebar-normal">{{ $item['name'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>            
        @else
        <li class="{{ $value['active'] ? ' active' : '' }}">
            <a href="{{ $value['link'] }}">
                <i class="{{ $value['icon'] }}"></i>
                <p>{{ $value['name'] }}</p>
                @if($value['badge'])
                    <span class="badge badge-default">{{ $value['badge'] }}</span>
                @endif
            </a>
        </li>
        @endif
    </li>
@endforeach
</ul>