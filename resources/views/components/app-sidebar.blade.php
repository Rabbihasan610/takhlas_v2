@props([
    'menus' => [],
])

@php
    $locale = app()->getLocale() ?? 'en';
    $desktopMenus = collect($menus)->reject(fn ($menu) => strtolower($menu['name']) === 'legal section');
@endphp



<div class="header-top takhlas-header-top">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="header-top-text takhlas-header-top-text float-end">
                    <ul class="d-flex align-items-center">
                        <li><a href="#">Call Us : +996 012 012 012</a></li>
                        <li class="px-2">|</li>
                        @if (gs('multi_language'))
                            <li>
                                @if ($locale == 'en')
                                    <a href="javascript:void(0)" class="langSel" data-lang="ar">
                                        @lang('Arabic')
                                    </a>
                                @endif

                                @if ($locale == 'ar')
                                    <a href="javascript:void(0)" class="langSel" data-lang="en">
                                        @lang('English')
                                    </a>
                                @endif
                            </li>


                        @endif


                    </ul>

                </div>
            </div>

        </div>
    </div>
</div>


<header>
    <div class="container-fluid takhlas-header-container">
        <div class="d-none d-sm-block">
            <div class="takhlas-desktop-header">
                <div class="takhlas-header-logo">
                    <a href="{{ route('home') }}"><img src="{{ siteLogo() }}" alt="{{ gs('site_name') }}"></a>
                </div>

                <div class="takhlas-header-nav">
                    <div class="nav-menu">
                        <nav class="navigation" aria-label="@lang('Main menu')">
                            <ul class="d-flex align-items-center justify-content-center">
                                @foreach ($desktopMenus as $menu)
                                    @php
                                        $menuName = $menu['name'] === 'About'
                                            ? 'About us'
                                            : ($menu['name'] === 'Contact Us' ? 'Contact us' : $menu['name']);
                                    @endphp
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ $menu['url'] }}">
                                            {{ __($menuName) }}
                                            @if ($menu['name'] === 'Educational Resources')
                                                <i class="fa fa-angle-down ms-1" aria-hidden="true"></i>
                                            @endif
                                        </a>
                                    </li>
                                @endforeach

                            </ul>
                        </nav>
                    </div>
                </div>

                <div class="takhlas-header-action">
                    @if (!auth()->check())
                        <a href="{{ route('user.register') }}" class="takhlas-sign-btn">@lang('Sign up')</a>
                    @else
                        <a href="{{ route('home') }}" class="takhlas-sign-btn">@lang('Dashboard')</a>
                    @endif
                </div>
            </div>
        </div>
        <div class="d-block d-sm-none">
            <div class="col-12">
                <div class="mobile-menu d-flex">
                    <div class="mobile-logo w-75">
                        <img src="{{ siteLogo() }}" alt="">
                    </div>
                    <div class="menuicon w-25 text-end">
                        <button class="menu-bar-icon" type="button" data-bs-toggle="offcanvas"
                            data-bs-target="#offcanvasWithBothOptions" aria-controls="offcanvasWithBothOptions">
                            <i class="fa fa-bars" aria-hidden="true"></i>
                        </button>

                        <div class="offcanvas offcanvas-start custom-sidebar" data-bs-scroll="true"
                            data-bs-backdrop="false" tabindex="-1" id="offcanvasWithBothOptions"
                            aria-labelledby="offcanvasWithBothOptionsLabel">

                            <div class="offcanvas-header border-bottom">
                                <h5 class="offcanvas-title" id="offcanvasWithBothOptionsLabel">
                                    <img src="{{ siteLogo() }}" alt="Logo" class="img-fluid"
                                        style="max-height: 40px;">
                                </h5>
                                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                                    aria-label="Close"></button>
                            </div>

                            <div class="offcanvas-body d-flex flex-column justify-content-between">
                                <div class="nav-menu-mobile">
                                    <nav class="navigation">
                                        <ul class="nav flex-column">
                                            @foreach ($menus as $menu)
                                                <li class="nav-item mb-2">
                                                    <a class="nav-link d-flex align-items-center"
                                                        href="{{ $menu['url'] }}">
                                                        <i class="fa fa-angle-right me-2 text-primary"></i>
                                                        {{ __($menu['name']) }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </nav>
                                </div>

                                <div class="mt-4">
                                    @if (gs('multi_language'))
                                        <div class="mb-3">
                                            <strong>@lang('Language'):</strong>
                                            @if ($locale == 'en')
                                                <a href="javascript:void(0)" class="langSel ms-2"
                                                    data-lang="ar">@lang('Arabic')</a>
                                            @elseif ($locale == 'ar')
                                                <a href="javascript:void(0)" class="langSel ms-2"
                                                    data-lang="en">@lang('English')</a>
                                            @endif
                                        </div>
                                    @endif

                                    <div class="text-center">
                                        @if (!auth()->check())
                                            <a href="{{ route('user.login') }}"
                                                class="btn btn-primary w-100">@lang('Sign In')</a>
                                        @else
                                            <a href="{{ route('home') }}"
                                                class="btn btn-success w-100">@lang('Dashboard')</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

</header>


@once
    <style>
        .takhlas-header-top {
            min-height: 26px;
        }

        .takhlas-header-top-text {
            font-size: 12px;
            line-height: 1.2;
            padding: 6px 28px 6px 0;
        }

        .takhlas-header-top-text ul li a {
            padding: 0 10px;
        }

        .takhlas-header-container {
            background: #fff;
            padding-left: 30px;
            padding-right: 30px;
        }

        .takhlas-desktop-header {
            display: flex;
            align-items: center;
            gap: 28px;
            min-height: 74px;
        }

        .takhlas-header-logo,
        .takhlas-header-action {
            flex: 0 0 170px;
        }

        .takhlas-header-logo img {
            display: block;
            max-width: 110px;
            max-height: 52px;
            object-fit: contain;
        }

        .takhlas-header-nav {
            display: flex;
            flex: 1 1 auto;
            justify-content: center;
            min-width: 0;
        }

        .takhlas-header-nav .nav-menu,
        .takhlas-header-nav .navigation {
            padding: 0;
        }

        .takhlas-header-nav nav ul {
            gap: 0;
            margin: 0;
            padding: 0 22px;
            min-height: 48px;
            background-color: #e9e9ff;
            border-radius: 999px;
            list-style: none;
        }

        .takhlas-header-nav .nav-item {
            padding: 0;
        }

        .takhlas-header-nav .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            min-height: 48px;
            padding: 0 10px;
            color: #24212c !important;
            font-size: 14px;
            font-weight: 400;
            white-space: nowrap;
        }

        .takhlas-header-nav .nav-link:hover,
        .takhlas-header-nav .nav-link:focus {
            color: var(--primary-color) !important;
        }

        .takhlas-header-action {
            display: flex;
            justify-content: flex-end;
        }

        .takhlas-sign-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 112px;
            min-height: 44px;
            padding: 0 24px;
            border: 1px solid var(--primary-color);
            border-radius: 999px;
            color: var(--primary-color);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease-in-out;
        }

        .takhlas-sign-btn:hover,
        .takhlas-sign-btn:focus {
            background: var(--primary-color);
            color: #fff;
        }

        [dir="rtl"] .takhlas-header-top-text {
            padding-right: 0;
            padding-left: 28px;
        }

        [dir="rtl"] .takhlas-header-action {
            justify-content: flex-start;
        }

        @media (max-width: 1199.98px) {
            .takhlas-header-container {
                padding-left: 18px;
                padding-right: 18px;
            }

            .takhlas-desktop-header {
                gap: 16px;
            }

            .takhlas-header-logo,
            .takhlas-header-action {
                flex-basis: 130px;
            }

            .takhlas-header-nav nav ul {
                padding: 0 12px;
            }

            .takhlas-header-nav .nav-link {
                padding: 0 7px;
                font-size: 13px;
            }
        }

        .custom-sidebar {
            background: linear-gradient(to bottom right, #fff, #f8f9fa);
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            padding: 1rem;
        }

        .custom-sidebar .nav-link {
            font-size: 16px;
            font-weight: 500;
            color: #333;
            transition: all 0.2s ease-in-out;
        }

        .custom-sidebar .nav-link:hover {
            color: #007bff;
            transform: translateX(5px);
        }
    </style>
@endonce
