@props([
    'name',
    'class' => 'w-4 h-4',
])

@switch($name)
    @case('arrow-left')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <path d="M15 6L9 12L15 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
            <path opacity="0.5" d="M9 12H21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('ellipsis')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <circle cx="6" cy="12" r="1.5" fill="currentColor" />
            <circle cx="12" cy="12" r="1.5" fill="currentColor" />
            <circle cx="18" cy="12" r="1.5" fill="currentColor" />
        </svg>
    @break

    @case('trash')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <g fill="none" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round"
                    d="M20.5 6h-17m15.333 2.5l-.46 6.9c-.177 2.654-.265 3.981-1.13 4.79s-2.195.81-4.856.81h-.774c-2.66 0-3.99 0-4.856-.81c-.865-.809-.953-2.136-1.13-4.79l-.46-6.9" />
                <path stroke-linecap="round" d="m9.5 11l.5 5m4.5-5l-.5 5" opacity=".5" />
                <path
                    d="M6.5 6h.11a2 2 0 0 0 1.83-1.32l.034-.103l.097-.291c.083-.249.125-.373.18-.479a1.5 1.5 0 0 1 1.094-.788C9.962 3 10.093 3 10.355 3h3.29c.262 0 .393 0 .51.019a1.5 1.5 0 0 1 1.094.788c.055.106.097.23.18.479l.097.291A2 2 0 0 0 17.5 6"
                    opacity=".5" />
            </g>
        </svg>
    @break

    @case('user-slash')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <path d="M15.5 8a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" stroke="currentColor" stroke-width="1.5" />
            <path opacity="0.5"
                d="M4 19.5C4 16.462 7.134 14 11 14c1.365 0 2.64.275 3.708.75"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
            <path d="M4 4l16 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('search')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.5" />
            <path opacity="0.5" d="M16.5 16.5L20 20" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" />
        </svg>
    @break

    @case('hashtag')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <path d="M9 4L7 20M17 4L15 20M4 9H20M3 15H19" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" />
        </svg>
    @break

    @case('reply')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <path d="M9 7L4 12L9 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
            <path opacity="0.5" d="M4 12h9a7 7 0 0 1 7 7" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" />
        </svg>
    @break

    @case('ban')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5" />
            <path opacity="0.5" d="M6.5 6.5L17.5 17.5" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" />
        </svg>
    @break

    @case('external-link')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <path d="M14 4h6v6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
            <path opacity="0.5" d="M20 4L10 14" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" />
            <path d="M20 14v4a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h4"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('check')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <path d="M5 12.5L10 17.5L19 7.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
        </svg>
    @break

    @case('check-double')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <path opacity="0.5" d="M3 12.5L8 17.5L13 12.5" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round" />
            <path d="M11 7.5L16 12.5L21 7.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
        </svg>
    @break

    @case('plus')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('pen')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <path
                d="M14.6296 2.92142C13.401 1.69286 11.4091 1.69286 10.1806 2.92142L4.12132 8.98065C3.5798 9.52217 3.30904 9.79293 3.1002 10.0935C2.89136 10.3941 2.75473 10.7413 2.48148 11.4357L1.64265 13.5724C1.48005 13.9868 1.39875 14.1941 1.44645 14.3714C1.48807 14.5262 1.58925 14.6274 1.74403 14.669C1.92133 14.7167 2.12861 14.6354 2.54307 14.4728L4.67973 13.634C5.37415 13.3607 5.72136 13.2241 6.02193 13.0153C6.32251 12.8064 6.59327 12.5357 7.13479 11.9941L14.6296 4.49938C15.8581 3.27081 15.8581 1.27893 14.6296 2.92142Z"
                stroke="currentColor" stroke-width="1.5" />
            <path opacity="0.5"
                d="M12.8879 3.66406C12.8879 3.66406 12.9806 5.23976 14.3709 6.63008C15.7613 8.0204 17.337 8.11308 17.337 8.11308"
                stroke="currentColor" stroke-width="1.5" />
        </svg>
    @break

    @case('x')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('plus-circle')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5" />
            <path d="M12 8v8M8 12h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('image')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <rect x="3" y="4" width="18" height="16" rx="3" stroke="currentColor" stroke-width="1.5" />
            <circle cx="8.5" cy="9" r="1.5" fill="currentColor" />
            <path opacity="0.5" d="M5 17l4.5-4.5 3.5 3 4.5-4.5 2.5 2.5" stroke="currentColor"
                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    @break

    @case('smile')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5" />
            <path opacity="0.5" d="M8.5 14.5C9.5 16 10.9 17 12.5 17c1.6 0 3-1 4-2.5"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
            <circle cx="9" cy="10" r="1" fill="currentColor" />
            <circle cx="15" cy="10" r="1" fill="currentColor" />
        </svg>
    @break

    @case('user')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.5" />
            <path opacity="0.5" d="M4 19.5C4 16.462 7.134 14 11 14h2c3.866 0 7 2.462 7 5.5"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('chart')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <path d="M4 19.5h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
            <path opacity="0.5" d="M7 17V10M12 17V6M17 17v-4" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" />
        </svg>
    @break

    @case('lock')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <rect x="4" y="10" width="16" height="10" rx="3" stroke="currentColor" stroke-width="1.5" />
            <path opacity="0.5" d="M8 10V7a4 4 0 0 1 8 0v3" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" />
        </svg>
    @break

    @case('mail')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <rect x="3" y="5" width="18" height="14" rx="3" stroke="currentColor" stroke-width="1.5" />
            <path opacity="0.5" d="M4 7l8 6 8-6" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    @break

    @case('key')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <circle cx="8.5" cy="11.5" r="3.5" stroke="currentColor" stroke-width="1.5" />
            <path opacity="0.5" d="M12 11.5h9l-2 2m-2-2l-2 2m-1-2v3" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    @break

    @case('shield')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <path d="M12 3l7 3v6c0 4.418-3.134 7.852-7 9c-3.866-1.148-7-4.582-7-9V6l7-3Z"
                stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
            <path opacity="0.5" d="M12 7v8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    @break

    @case('chevron-right')
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" viewBox="0 0 24 24" fill="none"
            aria-hidden="true">
            <path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
        </svg>
    @break

    @default
        <span class="{{ $class }}"></span>
@endswitch
