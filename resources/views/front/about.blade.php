@extends('layouts.front')

@section('content')
<!-- News Section Start -->
        <section class="news-grid-section1 fix pb-0">
          <div class="container">
            <h1 class="hero_title tv_hero_title hero_title_1">{{ $page->page_title ?: __('About Us') }}</h1>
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
                        {{ __('Contact Us') }}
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

        <!-- Experience Section Start -->
        <section class="our-values-section about-experience-section fix section-padding">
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

        <!-- Mission & Vision Section Start -->
        <section class="about-mvv-section section-padding fix">
          <div class="container">
            <div class="about-mvv-header text-center wow fadeInUp" data-wow-delay=".1s">
              <div class="about-mvv-label">{{ __('Our Values') }}</div>
              <h2 class="about-mvv-title">
                {{ $page->mission_tag }} &amp; <span>{{ $page->vision_tag }}</span>
              </h2>
            </div>

            <div class="about-mvv-list">
              <article class="about-mvv-row wow fadeInUp" data-wow-delay=".2s">
                <div class="about-mvv-media">
                  <img
                    loading="lazy"
                    src="{{ $page->getFirstMediaUrl('mission') ?: asset('assets/img/project/p3.webp') }}"
                    alt="{{ $page->mission_title }}"
                  />
                  <div class="about-mvv-image-shine" aria-hidden="true"></div>
                </div>
                <div class="about-mvv-body">
                  <span class="about-mvv-tag">{{ $page->mission_tag }}</span>
                  <h3>{{ $page->mission_title }}</h3>
                  <p>{{ $page->mission_body }}</p>
                </div>
              </article>

              <article class="about-mvv-row about-mvv-row--swap wow fadeInUp" data-wow-delay=".35s">
                <div class="about-mvv-media">
                  <img
                    loading="lazy"
                    src="{{ $page->getFirstMediaUrl('vision') ?: asset('assets/img/project/p5.webp') }}"
                    alt="{{ $page->vision_title }}"
                  />
                  <div class="about-mvv-image-shine" aria-hidden="true"></div>
                </div>
                <div class="about-mvv-body">
                  <span class="about-mvv-tag">{{ $page->vision_tag }}</span>
                  <h3>{{ $page->vision_title }}</h3>
                  <p>{{ $page->vision_body }}</p>
                </div>
              </article>
            </div>
          </div>
        </section>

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
@endsection
