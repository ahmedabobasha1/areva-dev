<footer class="footer-section footer-section--media fix">
    <div class="footer-wrapper-2">
        <div class="footer-bg" aria-hidden="true"></div>
        <div class="container footer-inner">
            <div class="footer-main wow fadeInUp" data-wow-delay=".2s">
                <div class="footer-brand">
                    <a href="{{ route('home', app()->getLocale()) }}" class="footer-logo">
                        <img loading="lazy" src="{{ $siteSettings->logoUrl() }}" alt="{{ config('app.name') }}" />
                    </a>
                    <div class="content">
                        <p>{{ __('Ready to Find Your Property?') }}</p>
                        <h2 class="wt-about-title">{!! nl2br(e($siteSettings->footer_cta ?: __('Find Your Dream Home'))) !!}</h2>
                    </div>
                </div>
                <div class="footer-link-area">
                    <div class="link-item">
                        <h3 class="widget-title">{{ __('Quick Links') }}</h3>
                        <div class="link-item-collapse">
                            <div class="link-item-collapse-inner">
                                <ul class="menu-item">
                                    <li><a href="{{ route('home', app()->getLocale()) }}">{{ __('Home') }}</a></li>
                                    <li><a href="{{ route('about', app()->getLocale()) }}">{{ __('About Us') }}</a></li>
                                    <li><a href="{{ route('projects.index', app()->getLocale()) }}">{{ __('Projects') }}</a></li>
                                    <li><a href="{{ route('media.index', app()->getLocale()) }}">{{ __('Media') }}</a></li>
                                    <li><a href="{{ route('contact', app()->getLocale()) }}">{{ __('Contact Us') }}</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="link-item">
                        <h3 class="widget-title">{{ __('Contact Us') }}</h3>
                        <div class="link-item-collapse">
                            <div class="link-item-collapse-inner">
                                <ul class="menu-item">
                                    @if($siteSettings->phone)
                                        <li><a href="tel:{{ $siteSettings->phone }}">{{ $siteSettings->phone }}</a></li>
                                    @endif
                                    @if($siteSettings->email)
                                        <li><a href="mailto:{{ $siteSettings->email }}">{{ $siteSettings->email }}</a></li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="link-item location-text">
                        <h3 class="widget-title">{{ __('Location') }}</h3>
                        <div class="link-item-collapse">
                            <div class="link-item-collapse-inner">
                                @if($siteSettings->office_1_title || $siteSettings->office_1_address)
                                    <p>
                                        <strong>{{ $siteSettings->office_1_title }}:</strong>
                                        {{ $siteSettings->office_1_address }}
                                    </p>
                                @endif
                                @if($siteSettings->office_2_title || $siteSettings->office_2_address)
                                    <p>
                                        <strong>{{ $siteSettings->office_2_title }}:</strong>
                                        {{ $siteSettings->office_2_address }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom-2">
        <div class="container">
            <div class="footer-bottom-wrapper-2 wow fadeInUp" data-wow-delay=".3s">
                <p>{!! $siteSettings->copyright ?: ('Copyright &copy; <span>Areva Development</span>') !!}</p>
            </div>
        </div>
    </div>
</footer>
