@extends('layouts.front')

@section('content')
<!-- News Section Start -->
        <div class="error-wrapper section-padding">
          <div class="error">
            <h2>{{ $errorPage->title }}</h2>
          </div>
          <div class="error-content">
            <h2><span>{{ __('Oops!') }}</span> {{ __('Page Not Found') }}</h2>
            <p>{{ $errorPage->message }}</p>
          </div>
          <div class="error-btn">
            <a href="{{ route('home', app()->getLocale()) }}" class="theme-btn"
              >{{ $errorPage->home_button }}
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
                </g></svg
            ></a>
            <a href="{{ route('contact', app()->getLocale()) }}" class="theme-btn style-2"
              >{{ $errorPage->contact_button }}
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
                </g></svg
            ></a>
          </div>
        </div>
@endsection
