@extends('layouts.front')

@section('content')
<!-- News Section Start -->
        <section class="news-grid-section1 fix">
          <div class="container">
            <h1>{{ __('Media') }}</h1>
            <div class="row g-4">
              <div class="col-lg-8">
                <div class="news-details-area">
                  <div class="single-news-post">
                    <div class="news-thumb">
                      <img
                        loading="lazy"
                        loading="lazy"
                        src="{{ $post->getFirstMediaUrl('featured') ?: asset('assets/img/project/11.jfif.webp') }}"
                        alt="{{ $post->title }}"
                      />
                    </div>
                    <div class="news-content">
                      <ul class="news-meta">
                        <li class="green">{{ $post->author }}</li>
                        <li class="date"><span></span>{{ $post->published_at?->translatedFormat('d F Y') }}</li>
                      </ul>
                      <h2 class="ext">
                        {{ $post->title }}
                      </h2>
                      {!! $post->body !!}
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-lg-4">
                <div class="main-sidebar">
                  <div class="single-sidebar-widget">
                    <div class="wid-title">
                      <h3>{{ __('Recent Posts') }}</h3>
                    </div>
                    <div class="recent-post-area">
                      @foreach ($recent as $recentPost)
                      <div class="recent-item">
                        <div class="thumb">
                          <img
                            loading="lazy"
                            loading="lazy"
                            src="{{ $recentPost->getFirstMediaUrl('featured') ?: asset('assets/img/project/22.webp') }}"
                            alt="{{ $recentPost->title }}"
                          />
                        </div>
                        <div class="content">
                          <h3>
                            <a href="{{ route('media.show', ['locale' => app()->getLocale(), 'slug' => $recentPost->slug]) }}"
                              >{{ $recentPost->title }}</a
                            >
                          </h3>
                          <span>{{ $recentPost->published_at?->translatedFormat('M d, Y') }}</span>
                        </div>
                      </div>
                      @endforeach
                    </div>
                  </div>

                  <div class="contact-form-box style-2">
                    <h3 class="wow fadeInUp">{{ __('Get In Touch') }}</h3>
                    <form action="{{ route('leads.store', app()->getLocale()) }}" method="POST">
                      @csrf
                      <input type="hidden" name="source" value="media" />
                      <div class="contact-box">
                        <div class="row g-4">
                          <div
                            class="col-md-6 wow fadeInUp"
                            data-wow-delay=".2s"
                          >
                            <input
                              type="text"
                              name="name"
                              value="{{ old('name') }}"
                              required
                              placeholder="{{ __('Enter Your Name') }}"
                            />
                          </div>
                          <div
                            class="col-md-6 wow fadeInUp"
                            data-wow-delay=".5s"
                          >
                            <input
                              type="tel"
                              name="phone"
                              value="{{ old('phone') }}"
                              placeholder="{{ __('Enter Your Number') }}"
                            />
                          </div>
                          <div class="col-12 wow fadeInUp" data-wow-delay=".8s">
                            <input
                              type="email"
                              name="email"
                              value="{{ old('email') }}"
                              required
                              placeholder="{{ __('Enter Your Email') }}"
                            />
                          </div>
                          <div
                            class="col-12 wow fadeInUp"
                            data-wow-delay="1.1s"
                          >
                            <textarea
                              name="message"
                              placeholder="{{ __('Tell Us About the Property You Need') }}"
                            >{{ old('message') }}</textarea>
                          </div>
                          <div
                            class="col-12 wow fadeInUp"
                            data-wow-delay="1.4s"
                          >
                            <button type="submit" class="theme-btn">
                              {{ __('Send Message') }} <svg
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
                      </div>
                      @if ($errors->any())
                        <p class="text-danger mt-3">{{ $errors->first() }}</p>
                      @endif
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
@endsection
