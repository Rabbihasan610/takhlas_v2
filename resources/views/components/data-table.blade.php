@props([
    'columns' => [],
    'datas' => [],
    'actions' => [],
    'imageFields' => [],
    'emptyMessage' => 'No data found.',
])

<div class="card">
    <div class="card-body">
        <div class="table-responsive table-responsive--md">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        @if ($imageFields)
                            @foreach ($imageFields as $imageField)
                            <th>{{ __(Str::title(str_replace('_', ' ', $imageField['field']))) }}</th>
                            @endforeach
                        @endif
                        @foreach ($columns as $col)
                            <th>{{ __(Str::title(str_replace('_', ' ', $col))) }}</th>
                        @endforeach
                        @if (!empty($actions))
                            <th>@lang('Actions')</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse ($datas as $item)
                        <tr>
                            @if ($imageFields)
                                @foreach ($imageFields as $imageField)
                                    <td>
                                        <div class="avatar avatar--sm">
                                            <img src="{{ getImage(getFilePath($imageField['path']) . '/' . $item->{$imageField['field']}) }}" alt="Image">
                                        </div>
                                    </td>
                                @endforeach
                            @endif

                            @foreach ($columns as $col)
                                <td>{{ data_get($item, $col) }}</td>
                            @endforeach

                            @if (!empty($actions))
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light" data-bs-toggle="dropdown">
                                            <i class="fa-solid fa-ellipsis-vertical"></i>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end">
                                            @foreach ($actions as $action)
                                                @php
                                                    $url = is_callable($action['route']) ? $action['route']($item) : $action['route'];
                                                    $label = $action['label'] ?? 'Action';
                                                    $icon = $action['icon'] ?? 'bi-gear';
                                                    $method = $action['method'] ?? 'link';
                                                    $confirm = $action['confirm'] ?? null;
                                                @endphp

                                                <li>
                                                    @if ($method === 'button')
                                                        <button class="dropdown-item confirmationBtn"
                                                            data-question="{{ __($confirm ?? 'Are you sure?') }}"
                                                            data-action="{{ $url }}">
                                                            <i class="bi {{ $icon }} me-1"></i> {{ __($label) }}
                                                        </button>
                                                    @else
                                                        <a class="dropdown-item" href="{{ $url }}">
                                                            <i class="bi {{ $icon }} me-1"></i> {{ __($label) }}
                                                        </a>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($columns) + (count($imageFields) ? 1 : 0) + (!empty($actions) ? 1 : 0) }}"
                                class="text-center text-muted py-4">
                                {{ __($emptyMessage) }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($datas instanceof \Illuminate\Pagination\LengthAwarePaginator && $datas->hasPages())
        <div class="card-footer">
            {{ paginateLinks($datas) }}
        </div>
    @endif
</div>
