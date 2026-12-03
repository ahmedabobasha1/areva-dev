@extends('layouts.front')

@section('content')
<!-- project Details Section Start -->
        <section class="project-details-section section-padding">
          <div class="container">
            <div class="project-details-wrapper">
              @php
                $coverUrl = $project->getFirstMediaUrl('cover') ?: asset('assets/img/project/p1.webp');
                $galleryImages = $project->getMedia('gallery');
              @endphp
              <div class="top-image-items">
                <h1>{{ $project->title }}</h1>
                <ul class="list-items">
                  @foreach ($project->meta ?? [] as $metaItem)
                    <li>{{ $metaItem['label'] ?? '' }} : {{ $metaItem['value'] ?? '' }}</li>
                  @endforeach
                </ul>
                <div class="project-details-image fix">
                  <a href="{{ $coverUrl }}" class="img-popup project-details-cover-link">
                    <img
                      loading="eager"
                      src="{{ $coverUrl }}"
                      alt="{{ $project->title }}"
                    />
                  </a>
                </div>
              </div>
              <div class="bottom-content-items">
                <h2>{{ __('Property Information') }}</h2>
                {!! $project->body !!}
                @if ($project->benefits)
                  <h3>{{ __('Property Benefits') }}</h3>
                  <div class="text-list">
                    @foreach ([0, 1] as $benefitColumn)
                      <ul>
                        @foreach (collect($project->benefits)->values() as $benefitIndex => $benefit)
                          @if ($benefitIndex % 2 === $benefitColumn)
                            <li>
                              <b>{{ str_pad((string) ($benefitIndex + 1), 2, '0', STR_PAD_LEFT) }}</b>{{ $benefit['title'] ?? $benefit['text'] ?? '' }}
                              @if (! empty($benefit['title']) && ! empty($benefit['text']))
                                <p>{{ $benefit['text'] }}</p>
                              @endif
                            </li>
                          @endif
                        @endforeach
                      </ul>
                    @endforeach
                  </div>
                @endif
                @if ($galleryImages->isNotEmpty())
                  <h3>{{ __('Gallery') }}</h3>
                  <div class="project-gallery-grid">
                    @foreach ($galleryImages as $galleryImage)
                      <a
                        href="{{ $galleryImage->getUrl() }}"
                        class="img-popup project-gallery-item"
                      >
                        <img
                          loading="lazy"
                          src="{{ $galleryImage->getUrl() }}"
                          alt="{{ $project->title }}"
                        />
                      </a>
                    @endforeach
                  </div>
                @endif
              </div>
            </div>
          </div>
        </section>

        <!-- contact Section Start -->
        <section class="faq-section project-faq-consult fix section-padding section-bg">
          <div class="container">
            <div class="row g-4 align-items-start">
              @if ($faqs->isNotEmpty())
              <div class="col-lg-6">
                <div class="faq-items">
                  <div class="section-title mb-0">
                    <div class="sec-sub">{{ __('FAQ') }}</div>
                    <h2 class="hero_title tv_hero_title hero_title_1">
                      {{ __('Frequently') }} <span>{{ __('Asked Questions') }}</span>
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
              @endif

              <div class="{{ $faqs->isNotEmpty() ? 'col-lg-6' : 'col-lg-8 mx-auto' }}">
                <div class="faq-content-items">
                  <div class="section-title mb-0">
                    <div class="sec-sub">{{ __('Property Consultation') }}</div>
                    <h2 class="hero_title tv_hero_title hero_title_1">
                      {{ __('Find Your') }} <span>{{ __('Dream Property') }}</span>
                    </h2>
                  </div>

                  <form action="{{ route('leads.store', app()->getLocale()) }}" method="POST" class="wow fadeInUp" data-wow-delay=".3s">
                    @csrf
                    <input type="hidden" name="source" value="project" />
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

        <!-- Project Section Start -->

        <section class="project-section-555 section-padding fix">
          <div class="container">
            <div class="section-title-area">
              <div class="section-title">
                <h2>{{ __('Related Properties') }}</h2>
              </div>
              <div class="array-button">
                <button class="array-prev" aria-label="Previous slide">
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
                        stroke="#ffffff"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      ></path>
                    </g>
                  </svg>
                </button>
                <button class="array-next" aria-label="Next slide">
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
                        stroke="#ffffff"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      ></path>
                    </g>
                  </svg>
                </button>
              </div>
            </div>
            <div class="swiper project-slider-555">
              <div class="swiper-wrapper">
                @foreach ($related as $relatedProject)
                <div class="swiper-slide">
                  <div class="project-box-items-555">
                    <div class="thumb">
                      <img
                        loading="lazy"
                        src="{{ $relatedProject->getFirstMediaUrl('cover') ?: asset('assets/img/project/55.webp') }}"
                        alt="{{ $relatedProject->title }}"
                      />
                    </div>
                    <div class="content">
                      <p>{{ $relatedProject->category }}</p>
                      <h3>
                        <a href="{{ route('projects.show', ['locale' => app()->getLocale(), 'slug' => $relatedProject->slug]) }}"
                          >{{ $relatedProject->title }}</a
                        >
                      </h3>
                    </div>
                  </div>
                </div>
                @endforeach
              </div>
            </div>
          </div>
        </section>
@endsection
