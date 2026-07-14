@php
    $menus = \App\Constants\Menu::getMenu('admin');
@endphp


@foreach ($menus as $menu)
    <li class="sidebar--menu sidebar--dropdown {{ menuActive([$menu['url']]) }}">
        <a href="javascript:;" class="has-arrow">
            <div class="parent-icon">
                <i class="{{ $menu['icon'] ?? 'bi bi-arrow-right' }}"></i>
            </div>
            <div class="menu-title">
                {{ __($menu['name']) }}
            </div>
        </a>
        <ul>
            @if (isset($menu['subs']))
                @foreach ($menu['subs'] as $sub)
                    <li class="{{ menuActive([$sub['url']]) }}">
                        <a href="{{ route($sub['url']) }}">
                            <i class="bi bi-record-circle"></i>{{ __($sub['name']) }}
                        </a>
                    </li>
                @endforeach
            @endif
        </ul>
    </li>
@endforeach
