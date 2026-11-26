@php
    $phone = $siteSettings->phone ?: '+201094942833';
    $whatsapp = $siteSettings->whatsapp ?: '201094942833';
@endphp
<div class="site-side-cta" aria-label="Quick contact">
    <a class="site-side-cta__btn site-side-cta__btn--call" href="tel:{{ $phone }}" aria-label="{{ __('Call') }}">
        <span class="site-side-cta__label">{{ __('Call') }}</span>
    </a>
    <a class="site-side-cta__btn site-side-cta__btn--whatsapp"
       href="https://wa.me/{{ preg_replace('/\D+/', '', $whatsapp) }}"
       target="_blank" rel="noopener noreferrer" aria-label="{{ __('WhatsApp') }}">
        <span class="site-side-cta__label">{{ __('WhatsApp') }}</span>
    </a>
</div>
