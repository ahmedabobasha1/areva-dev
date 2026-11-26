@extends('layouts.front')

@section('content')
        <section class="news-grid-section1 career-hero fix pb-0">
          <div class="container">
            <h1 class="hero_title tv_hero_title hero_title_1">{{ $page->page_title ?: __('Career') }}</h1>
          </div>
        </section>

        <section class="career-form-section fix section-padding">
          <div class="container">
            <div class="career-intro text-center wow fadeInUp" data-wow-delay=".15s">
              <div class="sec-sub">{{ $page->form_title ?: __('Join our team') }}</div>
              <h2 class="hero_title tv_hero_title hero_title_1">
                {{ $page->intro_title ?: __('Join our community') }}
              </h2>
              @if (filled($page->intro_body))
                <div class="career-intro-body">
                  {!! $page->intro_body !!}
                </div>
              @endif
            </div>

            <form
              class="career-form wow fadeInUp"
              data-wow-delay=".25s"
              action="{{ route('job-applications.store', app()->getLocale()) }}"
              method="post"
              enctype="multipart/form-data"
              aria-label="{{ $page->form_title ?: __('Join our team') }}"
            >
              @csrf
              <div class="row g-3 g-md-4">
                <div class="col-md-6">
                  <input
                    type="text"
                    id="career_name"
                    name="name"
                    class="career-input"
                    placeholder="{{ __('Your name') }}*"
                    value="{{ old('name') }}"
                    aria-label="{{ __('Your name') }}"
                    required
                  />
                </div>
                <div class="col-md-6">
                  <input
                    type="email"
                    id="career_email"
                    name="email"
                    class="career-input"
                    placeholder="{{ __('Mail') }}*"
                    value="{{ old('email') }}"
                    aria-label="{{ __('Mail') }}"
                    required
                  />
                </div>
                <div class="col-md-6">
                  <input
                    type="tel"
                    id="career_phone"
                    name="phone"
                    class="career-input"
                    placeholder="{{ __('Phone') }}*"
                    value="{{ old('phone') }}"
                    aria-label="{{ __('Phone') }}"
                    required
                  />
                </div>
                <div class="col-md-6">
                  <input
                    type="text"
                    id="career_position"
                    name="position"
                    class="career-input"
                    placeholder="{{ __('Apply for') }}*"
                    value="{{ old('position') }}"
                    aria-label="{{ __('Apply for') }}"
                    required
                  />
                </div>
                <div class="col-md-6">
                  <label for="career_cv" class="career-file-label" id="career-cv-label">
                    <span class="career-file-btn">{{ __('Upload your CV') }}</span>
                    <span class="career-file-name" id="career-cv-name">{{ __('PDF or Word file') }}</span>
                    <input
                      type="file"
                      id="career_cv"
                      name="cv"
                      class="career-file-input"
                      accept=".pdf,.doc,.docx"
                      aria-label="{{ __('Upload your CV') }}"
                    />
                  </label>
                </div>
                <div class="col-md-6 d-flex align-items-center justify-content-md-end">
                  <button type="submit" class="theme-btn career-submit-btn" id="career-submit">
                    {{ __('Submit') }}
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                      <path d="M7 17L17 7M17 7H8M17 7V16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </button>
                </div>
              </div>
              @if ($errors->any())
                <p class="career-form-error">{{ $errors->first() }}</p>
              @endif
              @if (session('success'))
                <p class="career-form-success">{{ session('success') }}</p>
              @endif
            </form>
          </div>
        </section>

        <section class="career-jobs-section fix section-padding pt-0">
          <div class="container">
            <div class="career-jobs-head text-center wow fadeInUp" data-wow-delay=".15s">
              <div class="sec-sub">{{ __('Career') }}</div>
              <h2 class="hero_title tv_hero_title hero_title_1">
                {{ __('Available Jobs/Careers') }}
              </h2>
            </div>

            <div class="career-jobs-list wow fadeInUp" data-wow-delay=".25s">
              @forelse ($jobs as $job)
                <button
                  type="button"
                  class="career-job-item"
                  data-position="{{ $job->title }}"
                  aria-label="{{ __('Apply for') }}: {{ $job->title }}"
                >
                  <div class="career-job-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 21V19C20 17.9391 19.5786 16.9217 18.8284 16.1716C18.0783 15.4214 17.0609 15 16 15H8C6.93913 15 5.92172 15.4214 5.17157 16.1716C4.42143 16.9217 4 17.9391 4 19V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </div>
                  <div class="career-job-copy">
                    <span class="career-job-title">{{ $job->title }}</span>
                    @if (filled($job->department))
                      <span class="career-job-dept">{{ $job->department }}</span>
                    @endif
                  </div>
                  <span class="career-job-cta">{{ __('Apply for') }}</span>
                </button>
              @empty
                <p class="career-jobs-empty">{{ __('No open positions right now. Send your CV and we will keep it on file.') }}</p>
              @endforelse
            </div>
          </div>
        </section>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('career_cv');
    var nameEl = document.getElementById('career-cv-name');
    var position = document.getElementById('career_position');

    if (input && nameEl) {
      input.addEventListener('change', function () {
        nameEl.textContent = input.files && input.files[0]
          ? input.files[0].name
          : @json(__('PDF or Word file'));
      });
    }

    document.querySelectorAll('.career-job-item[data-position]').forEach(function (item) {
      item.addEventListener('click', function () {
        if (! position) {
          return;
        }
        position.value = item.getAttribute('data-position') || '';
        position.focus();
        document.querySelector('.career-form')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
      });
    });
  });
</script>
@endpush
