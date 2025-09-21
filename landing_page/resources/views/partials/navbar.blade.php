
<nav class="main-menu">
    <ul>
        @foreach ($menu as $item)
            <li>
                <a href="{{ $item['url'] }}">
                    @if (isset($item['icon']))
                        <i class="fas {{ $item['icon'] }}"></i>
                    @endif
                    {{ $item['title'] }}
                </a>
                @if (isset($item['submenu']))
                    <ul class="dropdown">
                        @foreach ($item['submenu'] as $sub)
                            <li><a href="{{ $sub['url'] }}">{{ $sub['title'] }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </li>
        @endforeach
    </ul>
</nav>
