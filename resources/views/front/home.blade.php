@extends('layouts.front')

@section('content')
<!-- Hero Section Start -->
        @php
          $heroImageExtensions = ['webp', 'jpg', 'jpeg', 'png', 'avif'];
          $heroVideoExtensions = ['mp4', 'webm', 'mov', 'm4v'];
          $heroStaticImage = collect(glob(public_path('images/*.{'.implode(',', $heroImageExtensions).'}'), GLOB_BRACE) ?: [])->first();
          $heroStaticVideo = collect(glob(public_path('images/*.{'.implode(',', $heroVideoExtensions).'}'), GLOB_BRACE) ?: [])->first();

          $heroSlideImage = $heroStaticImage
            ? asset('images/'.basename($heroStaticImage))
            : ($page->getFirstMediaUrl('hero') ?: asset('assets/img/project/p1.webp'));

          $heroSlideVideo = $heroStaticVideo
            ? asset('images/'.basename($heroStaticVideo))
            : asset('images/hero.mp4');

          $heroSlideVideoMime = $heroStaticVideo && str_ends_with(strtolower($heroStaticVideo), '.webm')
            ? 'video/webm'
            : 'video/mp4';
        @endphp
        <section class="hero-section-2 nm-hero-1-area hero-section1 hero-2 hero-swiper-section fix">
          <div class="swiper hero-bg-swiper" aria-hidden="true">
            <div class="swiper-wrapper">
              <div class="swiper-slide">
                <img
                  class="hero-slide-media"
                  src="{{ $heroSlideImage }}"
                  alt="{{ strip_tags((string) ($page->hero_headline ?: config('app.name'))) }}"
                />
              </div>
              <div class="swiper-slide">
                <video
                  class="hero-slide-media"
                  autoplay
                  muted
                  loop
                  playsinline
                  preload="metadata"
                  poster="{{ $heroSlideImage }}"
                >
                  <source src="{{ $heroSlideVideo }}" type="{{ $heroSlideVideoMime }}" />
                </video>
              </div>
            </div>
          </div>
          <div class="hero-swiper-overlay" aria-hidden="true"></div>
          <div class="container">
            <div class="row g-4 align-items-center">
              <div class="col-xl-10">
                <div class="hero-content">
                  <h1 class="wow fadeInUp" data-wow-delay=".3s">
                    {!! str_contains((string) $page->hero_headline, '<') ? $page->hero_headline : e($page->hero_headline) !!}
                    <span class="sub-text">{{ $page->hero_subtext }}</span>
                  </h1>
                  <p class="wow fadeInUp" data-wow-delay=".5s">
                    {{ $page->hero_body }}
                  </p>
                </div>
              </div>
            </div>
          </div>
          <div class="hero-swiper-pagination"></div>
        </section>

        <!-- Marquee Section Start -->
        <section class="marquee-section fix">
          <div class="marquee-container">
            <div class="marquee-wrapper">
              <div class="marquee-content">
                @for ($i = 0; $i < 6; $i++)
                <div class="marquee-text">
                  <img
                    loading="lazy"
                    width="30"
                    height="30"
                    src="{{ asset('assets/img/home-1/hero/star.webp') }}"
                    alt="img"
                  />
                  <h2>{{ $page->marquee_text }}</h2>
                </div>
                @endfor
              </div>
              <div class="marquee-content">
                @for ($i = 0; $i < 6; $i++)
                <div class="marquee-text">
                  <img
                    loading="lazy"
                    width="30"
                    height="30"
                    src="{{ asset('assets/img/home-1/hero/star.webp') }}"
                    alt="img"
                  />
                  <h2>{{ $page->marquee_text }}</h2>
                </div>
                @endfor
              </div>
              <div class="marquee-content">
                @for ($i = 0; $i < 6; $i++)
                <div class="marquee-text">
                  <img
                    loading="lazy"
                    src="{{ asset('assets/img/home-1/hero/star.webp') }}"
                    alt="img"
                  />
                  <h2>{{ $page->marquee_text }}</h2>
                </div>
                @endfor
              </div>
            </div>
          </div>
        </section>

        <!-- Our Story Section Start -->
        <section class="our-story-section section-padding">
          <div class="container">
            <div class="our-story-wrapper">
              <div class="row g-4 g-xl-5 align-items-center">
                <div class="col-lg-6">
                  <div class="our-story-image fix wow fadeInUp" data-wow-delay=".2s">
                    <img
                      loading="lazy"
                      data-speed=".7"
                      src="{{ $page->getFirstMediaUrl('story') ?: asset('assets/img/project/about.webp') }}"
                      alt="{{ $page->story_person_name }} — {{ $page->story_person_title }}"
                    />
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="our-story-content">
                    <div class="our-story-label wow fadeInUp" data-wow-delay=".2s">
                      {{ $page->story_label }}
                    </div>
                    <h2 class="our-story-heading wow fadeInUp" data-wow-delay=".25s">
                      {{ $page->story_title }}
                    </h2>
                    <div class="our-story-person wow fadeInUp" data-wow-delay=".3s">
                      <h3>{{ $page->story_person_name }}</h3>
                      <p>{{ $page->story_person_title }}</p>
                    </div>
                    <div class="our-story-text wow fadeInUp" data-wow-delay=".35s">
                      {!! $page->story_body !!}
                    </div>
                    <div class="our-story-btns wow fadeInUp" data-wow-delay=".4s">
                      <a
                        href="{{ $siteSettings->company_profile_path ? asset('storage/'.$siteSettings->company_profile_path) : asset('assets/img/project/Flayer_page-0001.webp') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="our-story-btn"
                      >
                        {{ __('Company Profile') }}
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                          <path d="M7 17L17 7M17 7H8M17 7V16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                      </a>
                      <a href="{{ route('contact', app()->getLocale()) }}" class="our-story-btn">
                        {{ $page->story_button_label ?: __('Contact Us') }}
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                          <path d="M7 17L17 7M17 7H8M17 7V16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Our Values Section Start -->
        <section class="our-values-section fix section-padding">
          <div class="our-values-bg-num" aria-hidden="true">{{ $page->values_years }}</div>
          <div class="container">
            <div class="our-values-lead text-center wow fadeInUp" data-wow-delay=".15s">
              <div class="our-values-label">{{ __('Welcome') }}</div>
              <h2 class="our-values-heading">
                <span class="years-count"><span class="count">{{ $page->values_years }}</span></span>
                {{ $page->values_heading }}
              </h2>
              <p class="our-values-sub">
                {{ $page->values_subtitle }}
              </p>
            </div>
            <div class="our-values-track">
              @foreach ($stats as $stat)
                <article class="our-values-stat wow fadeInUp" data-wow-delay=".{{ min(2 + $loop->index, 9) }}s">
                  <div class="stat-orb"></div>
                  <h3><span class="count">{{ (int) preg_replace('/\D+/', '', $stat->value) }}</span>{{ preg_replace('/\d+/', '', $stat->value) }}</h3>
                  <p>{{ $stat->label }}</p>
                </article>
              @endforeach
            </div>
          </div>
        </section>

        <!-- Project Section Start -->
        <section
          class="project-area-one tp-project-5-2-area section-padding pb-0 fix"
        >
          <div class="project-wrapper pb-150">
            <div class="container">
              <div class="section-title">
                <div class="sec-sub">{{ $page->featured_subtitle }}</div>
                <h2 class="text-splite-up">{{ $page->featured_title }}</h2>
              </div>
            </div>
            <div class="project-cards-full">
              <div class="card-items cards des-portfolio-wrap">
                @foreach ($projects as $project)
                <div class="card-single-item des-portfolio-panel">
                  <a href="{{ route('projects.show', ['locale' => app()->getLocale(), 'slug' => $project->slug]) }}" class="project-card">
                    <div class="project-image">
                      <img
                        loading="lazy"
                        loading="lazy"
                        decoding="async"
                        src="{{ $project->getFirstMediaUrl('cover') ?: asset('assets/img/project/22.webp') }}"
                        alt="{{ $project->title }}"
                      />
                      <div class="card-overlay">
                        <div class="card-content">
                          <p class="text">{{ $project->category }} // {{ $project->status_label }}</p>
                          <h3 class="title">{{ $project->title }}</h3>
                        </div>
                        <span class="card-btn" aria-hidden="true">
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="13"
                            height="13"
                            viewBox="0 0 13 13"
                            fill="none"
                          >
                            <path
                              d="M11.0039 3.414L2.39691 12.021L0.98291 10.607L9.5889 2H2.00391V0H13.0039V11H11.0039V3.414Z"
                              fill="black"
                            />
                          </svg>
                        </span>
                      </div>
                    </div>
                  </a>
                </div>
                @endforeach
              </div>
            </div>
          </div>
        </section>

        <!-- Project Section End -->

        <!-- Award Winning Section Start -->
        <section
          class="award-section section-padding fix section-bg approach-area"
        >
          <div class="container">
            <div class="award-wrapper">
              <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                  <div class="section-title">
                    <div class="sec-sub">{{ $page->awards_subtitle }}</div>
                    <h2 class="hero_title tv_hero_title hero_title_1">
                      @php
                        $awardsTitleWords = explode(' ', (string) $page->awards_title);
                        $awardsTitleLast = array_pop($awardsTitleWords);
                      @endphp
                      {{ implode(' ', $awardsTitleWords) }} <span>{{ $awardsTitleLast }}</span>
                    </h2>
                  </div>
                  <div class="award-content approach-wrapper-box fix">
                    @foreach ($awards as $award)
                    <div class="award-list-items approach-box">
                      <p>{{ $award->year }}</p>
                      <span>{{ $award->description }}</span>
                    </div>
                    @endforeach
                  </div>
                </div>
                <div
                  class="col-lg-6 text-end wow fadeInUp"
                  data-wow-delay=".5s"
                >
                  <div class="award-image text-end">
                    <img
                      loading="lazy"
                      src="{{ $page->getFirstMediaUrl('awards') ?: asset('assets/img/project/award.webp') }}"
                      alt="img"
                    />
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Video Section Start -->
        <section class="video-banner-section">
          <div class="video-image1 tt-clipper-bg">
            <img
              loading="lazy"
              data-speed=".8"
              src="{{ $page->getFirstMediaUrl('video') ?: asset('assets/img/project/p1.jpg') }}"
              alt="img"
            />
            <h2 class="reels-title">{{ $page->video_title }}</h2>
            <a
              href="{{ $page->video_url ?: 'https://www.youtube.com/watch?v=-sAOWhvheK8' }}"
              class="video-btn ripple video-popup"
              aria-label="Watch video reel on YouTube"
              target="_blank"
              rel="noopener noreferrer"
            >
              <span class="visually-hidden">Watch video reel on YouTube</span>
              <span class="icon" aria-hidden="true"
                ><svg
                  width="24px"
                  height="24px"
                  viewBox="0 0 24 24"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg"
                  aria-hidden="true"
                  focusable="false"
                >
                  <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                  <g
                    id="SVGRepo_tracerCarrier"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  ></g>
                  <g id="SVGRepo_iconCarrier">
                    <path
                      d="M21.4086 9.35258C23.5305 10.5065 23.5305 13.4935 21.4086 14.6474L8.59662 21.6145C6.53435 22.736 4 21.2763 4 18.9671L4 5.0329C4 2.72368 6.53435 1.26402 8.59661 2.38548L21.4086 9.35258Z"
                      fill="#1C274C"
                    ></path>
                  </g></svg
              ></span>
            </a>
          </div>
        </section>

        <!-- News Section Start -->
        <section class="insights-section section-padding fix">
          <div class="container">
            <div class="insights-header wow fadeInUp" data-wow-delay=".15s">
              <div class="insights-header-text">
                <div class="insights-label">{{ $page->insights_label }}</div>
                <h2 class="insights-heading">
                  @php
                    $insightsTitleWords = explode(' ', (string) $page->insights_title);
                    $insightsTitleLast = array_pop($insightsTitleWords);
                  @endphp
                  {{ implode(' ', $insightsTitleWords) }} <span>{{ $insightsTitleLast }}</span>
                </h2>
              </div>
              <a href="{{ route('media.index', app()->getLocale()) }}" class="insights-all-btn">
                {{ __('View all') }}
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M7 17L17 7M17 7H8M17 7V16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </a>
            </div>

            <div class="insights-grid">
              @php($featuredPost = $posts->first())
              @if ($featuredPost)
                @php($post = $featuredPost)
                <a href="{{ route('media.show', ['locale' => app()->getLocale(), 'slug' => $post->slug]) }}" class="insights-feature wow fadeInUp" data-wow-delay=".2s">
                  <img
                    class="insights-feature-bg"
                    loading="lazy"
                    src="{{ $post->getFirstMediaUrl('featured') ?: asset('assets/img/project/11.jfif.webp') }}"
                    alt="{{ $post->title }}"
                  />
                  <div class="insights-feature-overlay"></div>
                  <div class="insights-feature-content">
                    <h3>
                      {{ $post->title }}
                    </h3>
                    <div class="insights-meta">
                      <span class="cat">{{ $post->author }}</span>
                      <span class="date">{{ $post->published_at?->translatedFormat('M d, Y') }}</span>
                    </div>
                  </div>
                </a>
              @endif

              <div class="insights-side">
                @foreach ($posts->skip(1) as $post)
                  <a href="{{ route('media.show', ['locale' => app()->getLocale(), 'slug' => $post->slug]) }}" class="insights-card wow fadeInUp" data-wow-delay=".{{ 3 + $loop->index }}s">
                    <div class="insights-card-media">
                      <img
                        loading="lazy"
                        src="{{ $post->getFirstMediaUrl('featured') ?: asset('assets/img/project/55.webp') }}"
                        alt="{{ $post->title }}"
                      />
                    </div>
                    <div class="insights-card-body">
                      <h3>
                        {{ $post->title }}
                      </h3>
                      <div class="insights-meta">
                        <span class="cat">{{ $post->author }}</span>
                        <span class="date">{{ $post->published_at?->translatedFormat('M d, Y') }}</span>
                      </div>
                    </div>
                  </a>
                @endforeach
              </div>
            </div>
          </div>
        </section>

        <!-- Consultation Section Start -->
        <section class="consult-section section-padding fix">
          <div class="container">
            <p class="consult-eyebrow wow fadeInUp" data-wow-delay=".1s">
              {{ $page->consult_eyebrow }}
              <a href="{{ route('contact', app()->getLocale()) }}">{{ __('Let’s talk') }}</a>
            </p>

            <div class="consult-panel wow fadeInUp" data-wow-delay=".2s">
              <div class="consult-panel-tab" aria-hidden="true"></div>
              <div class="consult-panel-inner">
                <div class="consult-panel-head">
                  <div class="consult-panel-title">
                    <div class="consult-label">{{ $page->consult_label }}</div>
                    <h2>{!! nl2br(e($page->consult_title)) !!}</h2>
                  </div>
                  <p class="consult-panel-copy">
                    {{ $page->consult_body }}
                  </p>
                </div>

                <form action="{{ route('leads.store', app()->getLocale()) }}" method="POST" class="consult-form">
                  @csrf
                  <input type="hidden" name="source" value="home" />
                  <div class="consult-row">
                    <div class="consult-field">
                      <label for="consult-name">{{ __('Your Name') }}</label>
                      <input
                        id="consult-name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        placeholder="{{ __('Enter Your Name') }}"
                      />
                    </div>
                    <div class="consult-field">
                      <label for="consult-phone">{{ __('Phone Number') }}</label>
                      <input
                        id="consult-phone"
                        type="text"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="{{ __('Enter Your Phone Number') }}"
                      />
                    </div>
                    <div class="consult-field">
                      <label for="consult-email">{{ __('Email Address') }}</label>
                      <input
                        id="consult-email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        placeholder="{{ __('Enter Your Email') }}"
                      />
                    </div>
                  </div>

                  <div class="consult-row consult-row-bottom">
                    <div class="consult-field consult-field-wide">
                      <label for="consult-message">{{ __('Your Requirements') }}</label>
                      <textarea
                        id="consult-message"
                        name="message"
                        placeholder="{{ __('Tell Us About Your Property Requirements') }}"
                      >{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="consult-submit">
                      {{ __('Request Consultation') }}
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M7 17L17 7M17 7H8M17 7V16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                      </svg>
                    </button>
                  </div>
                  @if ($errors->any())
                    <p class="text-danger mt-3">{{ $errors->first() }}</p>
                  @endif
                </form>
              </div>
            </div>
          </div>
        </section>
@endsection
