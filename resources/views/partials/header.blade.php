<header id="header-sticky" class="header-2 header-two header-style-2">
    <div class="container">
        <div class="mega-menu-wrapper">
            <div class="header-main">
                <a href="{{ route('home', ['locale' => $currentLocale ?? app()->getLocale()]) }}" class="header-logo">
                    <img loading="lazy" src="{{ $siteSettings->logoUrl() }}" alt="{{ config('app.name') }}" />
                </a>
                <div class="mean__menu-wrapper">
                    <div class="main-menu">
                        <nav id="mobile-menu">
                            <ul>
                                <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
                                    <a href="{{ route('home', app()->getLocale()) }}">{{ __('Home') }}</a>
                                </li>
                                <li class="{{ request()->routeIs('about') ? 'active' : '' }}">
                                    <a href="{{ route('about', app()->getLocale()) }}">{{ __('About Us') }}</a>
                                </li>
                                <li class="{{ request()->routeIs('projects.*') ? 'active' : '' }}">
                                    <a href="{{ route('projects.index', app()->getLocale()) }}">{{ __('Projects') }}</a>
                                </li>
                                <li class="{{ request()->routeIs('media.*') ? 'active' : '' }}">
                                    <a href="{{ route('media.index', app()->getLocale()) }}">{{ __('Media') }}</a>
                                </li>
                                <li class="{{ request()->routeIs('career') ? 'active' : '' }}">
                                    <a href="{{ route('career', app()->getLocale()) }}">{{ __('Career') }}</a>
                                </li>
                                <li class="{{ request()->routeIs('contact') ? 'active' : '' }}">
                                    <a href="{{ route('contact', app()->getLocale()) }}">{{ __('Contact Us') }}</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
                <div class="header-right d-flex justify-content-end align-items-center mt-0 gap-3">
                    <div class="locale-switcher d-none d-md-flex gap-2">
                        @foreach(($supportedLocales ?? ['en', 'ar']) as $localeOption)
                            <a href="{{ \App\Helpers\LocaleUrl::switch($localeOption) }}"
                               class="{{ app()->getLocale() === $localeOption ? 'fw-bold' : '' }}"
                               style="color: inherit; text-transform: uppercase; font-size: 13px;">
                                {{ $localeOption }}
                            </a>
                        @endforeach
                    </div>
                    <a href="{{ route('contact', app()->getLocale()) }}" class="theme-btn">
                        {{ __('Get in Touch') }}
                    </a>
                    <div class="header__hamburger d-xl-none my-auto">
                        <div class="sidebar__toggle">
                            <img loading="lazy" src="{{ asset('assets/img/bar.svg') }}" alt="menu" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
