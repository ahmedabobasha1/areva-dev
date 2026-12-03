@extends('layouts.front')

@section('content')
<!-- News Section Start -->
        <section class="news-grid-section1 fix pb-0">
          <div class="container">
            <h1 class="hero_title tv_hero_title hero_title_1">
              {{ $page->page_title }}
            </h1>
          </div>
        </section>

        <!-- contact Section Start -->
        <section class="faq-section fix section-padding section-bg">
          <div class="container">
            <div class="row g-4">
              <div class="col-lg-6">
                <div class="faq-items">
                  <div class="section-title mb-0">
                    <div class="sec-sub">{{ __('FAQ') }}</div>
                    <h2 class="hero_title tv_hero_title hero_title_1">
                      @php
                        $faqTitleWords = explode(' ', (string) $page->faq_title);
                        $faqTitleLast = array_pop($faqTitleWords);
                      @endphp
                      {{ implode(' ', $faqTitleWords) }} <span>{{ $faqTitleLast }}</span>
                    </h2>
                  </div>
                  <ul class="accordion-box">
                    @foreach ($faqs as $faq)
                    <li
                      class="accordion block {{ $loop->first ? 'active-block' : '' }} {{ $loop->last ? 'mb-0' : '' }} wow fadeInUp"
                      data-wow-delay="{{ min($loop->index * 0.2, 1) }}s"
                    >
                      <div class="acc-btn {{ $loop->first ? 'active' : '' }}">
                        {{ $faq->question }}
                        <div class="icon">
                          <svg
                            width="24px"
                            height="24px"
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                          >
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g
                              id="SVGRepo_tracerCarrier"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                            ></g>
                            <g id="SVGRepo_iconCarrier">
                              <path
                                d="M4 12H20M12 4V20"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                              ></path>
                            </g>
                          </svg>
                        </div>
                      </div>
                      <div class="acc-content {{ $loop->first ? 'current' : '' }}">
                        <div class="content">
                          <div class="text">
                            {{ $faq->answer }}
                          </div>
                        </div>
                      </div>
                    </li>
                    @endforeach
                  </ul>
                </div>
              </div>

              <div class="col-lg-6">
                <div class="faq-content-items">
                  <div class="section-title mb-0">
                    <div class="sec-sub">{{ __('Property Consultation') }}</div>
                    <h2 class="hero_title tv_hero_title hero_title_1">
                      @php
                        $contactFormTitleWords = explode(' ', (string) $page->form_title);
                        $contactFormTitleLast = array_pop($contactFormTitleWords);
                      @endphp
                      {{ implode(' ', $contactFormTitleWords) }} <span>{{ $contactFormTitleLast }}</span>
                    </h2>
                  </div>

                  <form action="{{ route('leads.store', app()->getLocale()) }}" method="POST" class="wow fadeInUp" data-wow-delay=".3s">
                    @csrf
                    <input type="hidden" name="source" value="contact" />
                    <div class="row g-4">
                      <div class="col-lg-6">
                        <div class="form-clt">
                          <input type="text" name="name" value="{{ old('name') }}" required placeholder="{{ __('Enter Your Name') }}" />
                        </div>
                      </div>

                      <div class="col-lg-6">
                        <div class="form-clt">
                          <input
                            type="text"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="{{ __('Enter Your Phone Number') }}"
                          />
                        </div>
                      </div>

                      <div class="col-lg-12">
                        <div class="form-clt">
                          <input type="email" name="email" value="{{ old('email') }}" required placeholder="{{ __('Enter Your Email') }}" />
                        </div>
                      </div>

                      <div class="col-lg-12">
                        <div class="form-clt">
                          <textarea
                            name="message"
                            placeholder="{{ __('Tell Us About Your Property Requirements') }}"
                          >{{ old('message') }}</textarea>
                        </div>
                      </div>

                      <div class="col-lg-12">
                        <button type="submit" class="theme-btn">
                          {{ __('Request Consultation') }}
                          <svg
                            width="32px"
                            height="32px"
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                          >
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g
                              id="SVGRepo_tracerCarrier"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                            ></g>
                            <g id="SVGRepo_iconCarrier">
                              <path
                                d="M7 17L17 7M17 7H8M17 7V16"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                              ></path>
                            </g>
                          </svg>
                        </button>
                      </div>
                    </div>
                    @if ($errors->any())
                      <p class="text-danger mt-3">{{ $errors->first() }}</p>
                    @endif
                  </form>
                </div>
              </div>
            </div>
          </div>
        </section>

        <div class="contact-inner-section">
          <div class="container">
            <div class="googpemap-2">
              <iframe
                src="{{ $siteSettings->map_embed_url ?: 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d110474.31030646426!2d31.241683402056697!3d30.084957495680435!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x145817771e9cf6e7%3A0x5ecd236877f652bd!2sAREVA%20Development!5e0!3m2!1sen!2seg!4v1790867078451!5m2!1sen!2seg' }}"
                width="600"
                height="450"
                style="border: 0"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin"
              ></iframe>
            </div>
          </div>
        </div>
@endsection
