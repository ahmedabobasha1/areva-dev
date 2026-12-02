@extends('layouts.front')

@section('content')
<!-- Project Inner Page Section Start -->
        <section class="project-inner-page-section project-showcase section-padding">
          <div class="container">
            <div class="project-inner-page-wrapper">
              <h1 class="project-showcase-heading">{{ __('Projects') }}</h1>

              @foreach ($projects as $project)
                @php($projectUrl = route('projects.show', ['locale' => app()->getLocale(), 'slug' => $project->slug]))
                @if ($loop->odd)
              <div class="project-inner-page-box project-showcase-card">
                <div class="thumb project-showcase-media fix">
                  <img
                    loading="lazy"
                    class="grow2"
                    src="{{ $project->getFirstMediaUrl('cover') ?: asset('assets/img/project/22.webp') }}"
                    alt="{{ $project->title }}"
                  />
                </div>
                <div class="content project-showcase-copy">
                  <span class="project-showcase-kicker">{{ $project->category }}</span>
                  <h2 class="project-showcase-title">
                    <a href="{{ $projectUrl }}">{{ $project->title }}</a>
                  </h2>
                  <p class="project-showcase-excerpt">
                    {{ $project->excerpt }}
                  </p>
                  <a href="{{ $projectUrl }}" class="arrow-icon project-showcase-arrow">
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
                  </a>
                </div>
              </div>
                @else
              <div class="project-inner-page-box project-showcase-card">
                <div class="content project-showcase-copy">
                  <span class="project-showcase-kicker">{{ $project->category }}</span>
                  <h2 class="project-showcase-title">
                    <a href="{{ $projectUrl }}">{{ $project->title }}</a>
                  </h2>
                  <p class="project-showcase-excerpt">
                    {{ $project->excerpt }}
                  </p>
                  <a href="{{ $projectUrl }}" class="arrow-icon project-showcase-arrow">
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
                  </a>
                </div>
                <div class="thumb project-showcase-media fix style-2">
                  <img
                    loading="lazy"
                    class="grow"
                    src="{{ $project->getFirstMediaUrl('cover') ?: asset('assets/img/project/33.webp') }}"
                    alt="{{ $project->title }}"
                  />
                </div>
              </div>
                @endif
              @endforeach
            </div>
            @include('partials.pagination', ['paginator' => $projects])
          </div>
        </section>
@endsection
