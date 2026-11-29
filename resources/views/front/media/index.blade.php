@extends('layouts.front')

@section('content')
<!-- News Section Start -->
        <section class="news-grid-section1 blog-board fix">
          <div class="container">
            <h1 class="blog-board-heading">{{ __('Media') }}</h1>
            <div class="news-standard-wrapper">
              <div class="row">
                <div class="col-lg-12">
                  @foreach ($posts as $post)
                  <div class="news-standard-box-items blog-card">
                    <div class="thumb blog-card-media">
                      <img
                        loading="lazy"
                        loading="lazy"
                        src="{{ $post->getFirstMediaUrl('featured') ?: asset('assets/img/project/55.webp') }}"
                        alt="{{ $post->title }}"
                      />
                    </div>
                    <div class="content blog-card-copy">
                      <h2 class="blog-card-title">
                        <a href="{{ route('media.show', ['locale' => app()->getLocale(), 'slug' => $post->slug]) }}"
                          >{{ $post->title }}</a
                        >
                      </h2>
                      <div class="client-info-area blog-card-meta">
                        <div class="client-info">
                          <div class="client-image">
                            <img
                              loading="lazy"
                              src="{{ asset('assets/img/project/about.webp') }}"
                              alt="img"
                            />
                          </div>
                          <div class="client-content">
                            <p class="name">{{ $post->author }}</p>
                            <p>{{ __('Published by') }}</p>
                          </div>
                        </div>
                        <div class="line-shape"></div>
                        <ul>
                          <li>
                            <span>{{ __('Media') }}</span>
                            <span class="color-2">{{ $post->published_at?->translatedFormat('M d, Y') }}</span>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  @endforeach
                </div>
              </div>
            </div>

            @include('partials.pagination', ['paginator' => $posts])
          </div>
        </section>
@endsection
