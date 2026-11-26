@if ($paginator->hasPages())
            <div class="page-nav-wrap text-center">
              <ul>
                <li>
                  <a class="page-numbers" href="{{ $paginator->previousPageUrl() ?: '#' }}" rel="prev" aria-label="{{ __('Previous') }}"
                    ><svg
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
                </li>
                @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
                  <li class="{{ $page === $paginator->currentPage() ? 'active' : '' }}"><a class="page-numbers" href="{{ $url }}">{{ str_pad((string) $page, 2, '0', STR_PAD_LEFT) }}</a></li>
                @endforeach
                <li>
                  <a class="page-numbers" href="{{ $paginator->nextPageUrl() ?: '#' }}" rel="next" aria-label="{{ __('Next') }}"
                    ><svg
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
                </li>
              </ul>
            </div>
@endif
