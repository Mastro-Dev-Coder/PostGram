@props([
    'user' => null,
    'profile' => null,
    'isBlocked' => false,
    'isRestricted' => false,
    'isStoryHidden' => false,
])

@php
    $isOwnProfile = auth()->check() && auth()->id() === $user?->id;
    $profileUrl = route('profile.show', $user?->username ?? 'unknown');
    $qrCodeUrl = route('profile.qrcode', $user?->username ?? 'unknown');
    $targetUsername = $user?->username ?? '';
    $myReportsCount = $isOwnProfile ? auth()->user()->reports()->where('status', 'pending')->count() : 0;
@endphp

@if (!$isOwnProfile && auth()->check())
    <div x-data="{
        open: false,
        showReportModal: false,
        showActivityModal: false,
        reportReason: '',
        reportCustomReason: ''
    }" @click.outside="open = false; showReportModal = false; showActivityModal = false;"
        class="relative">
        <button @click="open = !open"
            class="px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-full transition-colors cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24" fill="none">
                <circle cx="5" cy="12" r="2" stroke="currentColor" stroke-width="1.5" />
                <circle opacity="0.5" cx="12" cy="12" r="2" stroke="currentColor" stroke-width="1.5" />
                <circle cx="19" cy="12" r="2" stroke="currentColor" stroke-width="1.5" />
            </svg>
        </button>

        <!-- Dropdown Menu -->
        <div x-show="open" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="absolute right-0 mt-2 w-72 bg-white dark:bg-gray-900 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 z-50 overflow-hidden"
            style="display: none;">

            <!-- QR Code Section -->
            <div
                class="p-4 border-b border-gray-200 dark:border-gray-700 bg-gradient-to-r from-orange-50 to-pink-50 dark:from-gray-800 dark:to-gray-800 text-center">
                <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">{{ __('ui.scan_to_follow') }}</p>
                <img src="https://quickchart.io/qr?size=100&text={{ urlencode($profileUrl) }}" alt="QR Code"
                    class="w-24 h-24 mx-auto">
            </div>

            <!-- Menu Items -->
            <div class="py-2">
                <!-- Share Profile -->
                <button
                    onclick="navigator.clipboard.writeText('{{ $profileUrl }}'); alert('{{ __('ui.profile_link_copied') }}');"
                    class="w-full flex items-center gap-3 px-4 py-3 text-sm text-gray-900 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24" fill="none">
                        <path
                            d="M12 9C10.3431 9 9 7.65685 9 6C9 4.34315 10.3431 3 12 3C13.6569 3 15 4.34315 15 6C15 7.65685 13.6569 9 12 9Z"
                            stroke="currentColor" stroke-width="1.5" />
                        <path
                            d="M5.5 21C3.84315 21 2.5 19.6569 2.5 18C2.5 16.3431 3.84315 15 5.5 15C7.15685 15 8.5 16.3431 8.5 18C8.5 19.6569 7.15685 21 5.5 21Z"
                            stroke="currentColor" stroke-width="1.5" />
                        <path
                            d="M18.5 21C16.8431 21 15.5 19.6569 15.5 18C15.5 16.3431 16.8431 15 18.5 15C20.1569 15 21.5 16.3431 21.5 18C21.5 19.6569 20.1569 21 18.5 21Z"
                            stroke="currentColor" stroke-width="1.5" />
                        <path opacity="0.5"
                            d="M20 13C20 10.6106 18.9525 8.46589 17.2916 7M4 13C4 10.6106 5.04752 8.46589 6.70838 7M10 20.748C10.6392 20.9125 11.3094 21 12 21C12.6906 21 13.3608 20.9125 14 20.748"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                    <span>{{ __('ui.share_profile') }}</span>
                </button>

                <!-- Copy Profile URL -->
                <button
                    onclick="navigator.clipboard.writeText('{{ $profileUrl }}'); alert('{{ __('ui.profile_url_copied') }}');"
                    class="w-full flex items-center gap-3 px-4 py-3 text-sm text-gray-900 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24" fill="none">
                        <path
                            d="M10.0464 14C8.54044 12.4882 8.67609 9.90087 10.3494 8.22108L15.197 3.35462C16.8703 1.67483 19.4476 1.53865 20.9536 3.05046C22.4596 4.56228 22.3239 7.14956 20.6506 8.82935L18.2268 11.2626"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        <path opacity="0.5"
                            d="M13.9536 10C15.4596 11.5118 15.3239 14.0991 13.6506 15.7789L11.2268 18.2121L8.80299 20.6454C7.12969 22.3252 4.55237 22.4613 3.0464 20.9495C1.54043 19.4377 1.67609 16.8504 3.34939 15.1706L5.77323 12.7373"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                    <span>{{ __('ui.copy_profile_url') }}</span>
                </button>

                <!-- View Shared Activity -->
                <button @click="showActivityModal = true; open = false;"
                    class="w-full flex items-center gap-3 px-4 py-3 text-sm text-gray-900 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24" fill="none">
                        <path opacity="0.5" d="M3 22H21" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" />
                        <path
                            d="M3 11C3 10.0572 3 9.58579 3.29289 9.29289C3.58579 9 4.05719 9 5 9C5.94281 9 6.41421 9 6.70711 9.29289C7 9.58579 7 10.0572 7 11V17C7 17.9428 7 18.4142 6.70711 18.7071C6.41421 19 5.94281 19 5 19C4.05719 19 3.58579 19 3.29289 18.7071C3 18.4142 3 17.9428 3 17V11Z"
                            stroke="currentColor" stroke-width="1.5" />
                        <path
                            d="M10 7C10 6.05719 10 5.58579 10.2929 5.29289C10.5858 5 11.0572 5 12 5C12.9428 5 13.4142 5 13.7071 5.29289C14 5.58579 14 6.05719 14 7V17C14 17.9428 14 18.4142 13.7071 18.7071C13.4142 19 12.9428 19 12 19C11.0572 19 10.5858 19 10.2929 18.7071C10 18.4142 10 17.9428 10 17V7Z"
                            stroke="currentColor" stroke-width="1.5" />
                        <path
                            d="M17 4C17 3.05719 17 2.58579 17.2929 2.29289C17.5858 2 18.0572 2 19 2C19.9428 2 20.4142 2 20.7071 2.29289C21 2.58579 21 3.05719 21 4V17C21 17.9428 21 18.4142 20.7071 18.7071C20.4142 19 19.9428 19 19 19C18.0572 19 17.5858 19 17.2929 18.7071C17 18.4142 17 17.9428 17 17V4Z"
                            stroke="currentColor" stroke-width="1.5" />
                    </svg>
                    <span>{{ __('ui.shared_activity') }}</span>
                </button>

                <hr class="my-2 border-gray-200 dark:border-gray-700">

                <!-- Block User (dinamico) -->
                @if (!$isBlocked)
                    <form action="{{ route('users.block', $user->id) }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-3 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24" fill="none">
                                <circle cx="12" cy="6" r="4" stroke="currentColor" stroke-width="1.5" />
                                <circle cx="17" cy="18" r="4" stroke="currentColor" stroke-width="1.5" />
                                <path d="M20 15L14 21" stroke="currentColor" stroke-width="1.5" />
                                <path opacity="0.5"
                                    d="M14 20.8344C13.3663 20.9421 12.695 21 12 21C8.13401 21 5 19.2091 5 17C5 14.7909 8.13401 13 12 13C13.7135 13 15.2832 13.3518 16.5 13.9359"
                                    stroke="currentColor" stroke-width="1.5" />
                            </svg>
                            <span>{{ __('ui.block_user') }}</span>
                        </button>
                    </form>
                @else
                    <form action="{{ route('users.block', $user->id) }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-3 text-sm text-green-600 dark:text-green-400 hover:bg-green-50 dark:hover:bg-green-900/20 transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24"
                                fill="none">
                                <circle cx="12" cy="6" r="4" stroke="currentColor"
                                    stroke-width="1.5" />
                                <circle cx="17" cy="18" r="4" stroke="currentColor"
                                    stroke-width="1.5" />
                                <path d="M15.6665 18L16.5 19L18.3332 17.1111" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" />
                                <path opacity="0.5"
                                    d="M14 20.8344C13.3663 20.9421 12.695 21 12 21C8.13401 21 5 19.2091 5 17C5 14.7909 8.13401 13 12 13C13.7135 13 15.2832 13.3518 16.5 13.9359"
                                    stroke="currentColor" stroke-width="1.5" />
                            </svg>
                            <span>{{ __('ui.unblock_user') }}</span>
                        </button>
                    </form>
                @endif

                <!-- Restrict User (dinamico) -->
                @if (!$isRestricted)
                    <form action="{{ route('users.restrict', $user->id) }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-3 text-sm text-gray-900 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24"
                                fill="none">
                                <circle cx="12" cy="6" r="4" stroke="currentColor"
                                    stroke-width="1.5" />
                                <path opacity="0.5"
                                    d="M15 13.3271C14.0736 13.1162 13.0609 13 12 13C7.58172 13 4 15.0147 4 17.5C4 19.9853 4 22 12 22C17.6874 22 19.3315 20.9817 19.8068 19.5"
                                    stroke="currentColor" stroke-width="1.5" />
                                <circle cx="18" cy="16" r="4" stroke="currentColor"
                                    stroke-width="1.5" />
                                <path d="M17 16H19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                            <span>{{ __('ui.apply_restrictions') }}</span>
                        </button>
                    </form>
                @else
                    <form action="{{ route('users.restrict', $user->id) }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-3 text-sm text-green-600 dark:text-green-400 hover:bg-green-50 dark:hover:bg-green-900/20 transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24"
                                fill="none">
                                <circle cx="10" cy="6" r="4" stroke="currentColor"
                                    stroke-width="1.5" />
                                <ellipse opacity="0.5" cx="10" cy="17" rx="7" ry="4"
                                    stroke="currentColor" stroke-width="1.5" />
                                <path d="M19 2C19 2 21 3.2 21 6C21 8.8 19 10 19 10" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" />
                                <path d="M17 4C17 4 18 4.6 18 6C18 7.4 17 8 17 8" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" />
                            </svg>
                            <span>{{ __('ui.remove_restrictions') }}</span>
                        </button>
                    </form>
                @endif

                <!-- Report User -->
                <button @click="showReportModal = true; open = false;"
                    class="w-full flex items-center gap-3 px-4 py-3 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24" fill="none">
                        <path d="M5 22V14V4V2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                        </path>
                        <path opacity="0.5"
                            d="M5 14L7.47067 13.5059C9.1212 13.1758 10.8321 13.3329 12.3949 13.958C14.0885 14.6354 15.9524 14.7619 17.722 14.3195L17.9364 14.2659C18.5615 14.1097 19 13.548 19 12.9038V5.53673C19 4.75617 18.2665 4.18343 17.5092 4.37274C15.878 4.78055 14.1597 4.66393 12.5986 4.03947L12.3949 3.95801C10.8321 3.33288 9.1212 3.1758 7.47067 3.50591L5 4.00004"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    </svg>
                    <span>{{ __('ui.report') }}</span>
                </button>

                <hr class="my-2 border-gray-200 dark:border-gray-700">

                <!-- Account Info -->
                @if ($targetUsername)
                    <a href="{{ route('users.info', $targetUsername) }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm text-gray-900 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24" fill="none">
                            <circle opacity="0.5" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="1.5" />
                            <path d="M12 17V11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            <circle cx="1" cy="1" r="1" transform="matrix(1 0 0 -1 11 9)"
                                fill="currentColor" />
                        </svg>
                        <span>{{ __('ui.account_info') }}</span>
                    </a>
                @endif

                <!-- Hide Story (dinamico) -->
                @if (!$isStoryHidden)
                    <form action="{{ route('users.hide-story', $user->id) }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-3 text-sm text-gray-900 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                class="w-5 h-5">
                                <path
                                    d="M2.68936 6.70456C2.52619 6.32384 2.08528 6.14747 1.70456 6.31064C1.32384 6.47381 1.14747 6.91472 1.31064 7.29544L2.68936 6.70456ZM15.5872 13.3287L15.3125 12.6308L15.5872 13.3287ZM22.6894 7.29544C22.8525 6.91472 22.6762 6.47381 22.2954 6.31064C21.9147 6.14747 21.4738 6.32384 21.3106 6.70456L22.6894 7.29544ZM19 11.1288L18.4867 10.582V10.582L19 11.1288ZM12 13.25C8.77611 13.25 6.46133 11.6446 4.9246 9.98966C4.15645 9.16243 3.59325 8.33284 3.22259 7.71014C3.03769 7.3995 2.90187 7.14232 2.8134 6.96537C2.76919 6.87696 2.73689 6.80875 2.71627 6.76411C2.70597 6.7418 2.69859 6.7254 2.69411 6.71533C2.69187 6.7103 2.69036 6.70684 2.68957 6.70503C2.68917 6.70413 2.68896 6.70363 2.68892 6.70355C2.68891 6.70351 2.68893 6.70357 2.68901 6.70374C2.68904 6.70382 2.68913 6.70403 2.68915 6.70407C2.68925 6.7043 2.68936 6.70456 2 7C1.31064 7.29544 1.31077 7.29575 1.31092 7.29609C1.31098 7.29624 1.31114 7.2966 1.31127 7.2969C1.31152 7.29749 1.31183 7.2982 1.31218 7.299C1.31287 7.30062 1.31376 7.30266 1.31483 7.30512C1.31698 7.31003 1.31988 7.31662 1.32353 7.32483C1.33083 7.34125 1.34115 7.36415 1.35453 7.39311C1.38127 7.45102 1.42026 7.5332 1.47176 7.63619C1.57469 7.84206 1.72794 8.13175 1.93366 8.47736C2.34425 9.16716 2.96855 10.0876 3.8254 11.0103C5.53867 12.8554 8.22389 14.75 12 14.75V13.25ZM15.3125 12.6308C14.3421 13.0128 13.2417 13.25 12 13.25V14.75C13.4382 14.75 14.7246 14.4742 15.8619 14.0266L15.3125 12.6308ZM22 7C21.3106 6.70456 21.3107 6.70441 21.3108 6.70427C21.3108 6.70423 21.3108 6.7041 21.3109 6.70402C21.3109 6.70388 21.311 6.70376 21.311 6.70368C21.3111 6.70352 21.3111 6.70349 21.3111 6.7036C21.311 6.7038 21.3107 6.70452 21.3101 6.70576C21.309 6.70823 21.307 6.71275 21.3041 6.71924C21.2983 6.73223 21.2889 6.75309 21.2758 6.78125C21.2495 6.83757 21.2086 6.92295 21.1526 7.03267C21.0406 7.25227 20.869 7.56831 20.6354 7.9432C20.1669 8.69516 19.4563 9.67197 18.4867 10.582L19.5133 11.6757C20.6023 10.6535 21.3917 9.56587 21.9085 8.73646C22.1676 8.32068 22.36 7.9668 22.4889 7.71415C22.5533 7.58775 22.602 7.48643 22.6353 7.41507C22.6519 7.37939 22.6647 7.35118 22.6737 7.33104C22.6782 7.32097 22.6818 7.31292 22.6844 7.30696C22.6857 7.30398 22.6867 7.30153 22.6876 7.2996C22.688 7.29864 22.6883 7.29781 22.6886 7.29712C22.6888 7.29677 22.6889 7.29646 22.689 7.29618C22.6891 7.29604 22.6892 7.29585 22.6892 7.29578C22.6893 7.29561 22.6894 7.29544 22 7ZM18.4867 10.582C17.6277 11.3882 16.5739 12.1343 15.3125 12.6308L15.8619 14.0266C17.3355 13.4466 18.5466 12.583 19.5133 11.6757L18.4867 10.582Z"
                                    fill="currentColor"></path>
                                <path opacity="0.5"
                                    d="M12.75 14.0001C12.75 13.5859 12.4142 13.2501 12 13.2501C11.5858 13.2501 11.25 13.5859 11.25 14.0001H12.75ZM16.2158 12.9197C15.9899 12.5725 15.5253 12.4742 15.1781 12.7001C14.831 12.926 14.7326 13.3906 14.9586 13.7378L16.2158 12.9197ZM9.04145 13.7378C9.26736 13.3906 9.16904 12.926 8.82185 12.7001C8.47466 12.4742 8.01008 12.5725 7.78417 12.9197L9.04145 13.7378ZM6.37136 15.091C6.14545 15.4382 6.24377 15.9028 6.59096 16.1287C6.93815 16.3546 7.40273 16.2563 7.62864 15.9091L6.37136 15.091ZM19.5303 10.5986C19.2374 10.3057 18.7626 10.3057 18.4697 10.5986C18.1768 10.8915 18.1768 11.3663 18.4697 11.6592L19.5303 10.5986ZM19.9697 13.1592C20.2626 13.4521 20.7374 13.4521 21.0303 13.1592C21.3232 12.8663 21.3232 12.3915 21.0303 12.0986L19.9697 13.1592ZM11.25 16.5001C11.25 16.9143 11.5858 17.2501 12 17.2501C12.4142 17.2501 12.75 16.9143 12.75 16.5001H11.25ZM16.3714 15.9091C16.5973 16.2563 17.0619 16.3546 17.409 16.1287C17.7562 15.9028 17.8545 15.4382 17.6286 15.091L16.3714 15.9091ZM5.53033 11.6592C5.82322 11.3663 5.82322 10.8915 5.53033 10.5986C5.23744 10.3057 4.76256 10.3057 4.46967 10.5986L5.53033 11.6592ZM2.96967 12.0986C2.67678 12.3915 2.67678 12.8663 2.96967 13.1592C3.26256 13.4521 3.73744 13.4521 4.03033 13.1592L2.96967 12.0986ZM7.78417 12.9197L6.37136 15.091L7.62864 15.9091L9.04145 13.7378L7.78417 12.9197ZM18.4697 11.6592L19.9697 13.1592L21.0303 12.0986L19.5303 10.5986L18.4697 11.6592ZM11.25 14.0001V16.5001H12.75V14.0001H11.25ZM14.9586 13.7378L16.3714 15.9091L17.6286 15.091L16.2158 12.9197L14.9586 13.7378ZM4.46967 10.5986L2.96967 12.0986L4.03033 13.1592L5.53033 11.6592L4.46967 10.5986Z"
                                    fill="currentColor"></path>
                            </svg>
                            <span>{{ __('ui.hide_your_story') }}</span>
                        </button>
                    </form>
                @else
                    <form action="{{ route('users.hide-story', $user->id) }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-3 text-sm text-green-600 dark:text-green-400 hover:bg-green-50 dark:hover:bg-green-900/20 transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24"
                                fill="none">
                                <path opacity="0.5"
                                    d="M3.27489 15.2957C2.42496 14.1915 2 13.6394 2 12C2 10.3606 2.42496 9.80853 3.27489 8.70433C4.97196 6.49956 7.81811 4 12 4C16.1819 4 19.028 6.49956 20.7251 8.70433C21.575 9.80853 22 10.3606 22 12C22 13.6394 21.575 14.1915 20.7251 15.2957C19.028 17.5004 16.1819 20 12 20C7.81811 20 4.97196 17.5004 3.27489 15.2957Z"
                                    stroke="currentColor" stroke-width="1.5" />
                                <path
                                    d="M15 12C15 13.6569 13.6569 15 12 15C10.3431 15 9 13.6569 9 12C9 10.3431 10.3431 9 12 9C13.6569 9 15 10.3431 15 12Z"
                                    stroke="currentColor" stroke-width="1.5" />
                            </svg>
                            <span>{{ __('ui.show_your_story') }}</span>
                        </button>
                    </form>
                @endif

                <!-- QR Code Link -->
                <a href="{{ $qrCodeUrl }}" target="_blank"
                    class="flex items-center gap-3 px-4 py-3 text-sm text-gray-900 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24" fill="none">
                        <path
                            d="M2 16.9C2 15.5906 2 14.9359 2.29472 14.455C2.45963 14.1859 2.68589 13.9596 2.955 13.7947C3.43594 13.5 4.09063 13.5 5.4 13.5H6.5C8.38562 13.5 9.32843 13.5 9.91421 14.0858C10.5 14.6716 10.5 15.6144 10.5 17.5V18.6C10.5 19.9094 10.5 20.5641 10.2053 21.045C10.0404 21.3141 9.81411 21.5404 9.545 21.7053C9.06406 22 8.40937 22 7.1 22C5.13594 22 4.15391 22 3.4325 21.5579C3.02884 21.3106 2.68945 20.9712 2.44208 20.5675C2 19.8461 2 18.8641 2 16.9Z"
                            stroke="currentColor" stroke-width="1.5" />
                        <path
                            d="M13.5 5.4C13.5 4.09063 13.5 3.43594 13.7947 2.955C13.9596 2.68589 14.1859 2.45963 14.455 2.29472C14.9359 2 15.5906 2 16.9 2C18.8641 2 19.8461 2 20.5675 2.44208C20.9712 2.68945 21.3106 3.02884 21.5579 3.4325C22 4.15391 22 5.13594 22 7.1C22 8.40937 22 9.06406 21.7053 9.545C21.5404 9.81411 21.3141 10.0404 21.045 10.2053C20.5641 10.5 19.9094 10.5 18.6 10.5H17.5C15.6144 10.5 14.6716 10.5 14.0858 9.91421C13.5 9.32843 13.5 8.38562 13.5 6.5V5.4Z"
                            stroke="currentColor" stroke-width="1.5" />
                        <path opacity="0.5"
                            d="M16.5 6.25C16.5 5.73459 16.5 5.47689 16.6291 5.29493C16.6747 5.23072 16.7307 5.17466 16.7949 5.12911C16.9769 5 17.2346 5 17.75 5C18.2654 5 18.5231 5 18.7051 5.12911C18.7693 5.17466 18.8253 5.23072 18.8709 5.29493C19 5.47689 19 5.73459 19 6.25C19 6.76541 19 7.02311 18.8709 7.20507C18.8253 7.26928 18.7693 7.32534 18.7051 7.37089C18.5231 7.5 18.2654 7.5 17.75 7.5C17.2346 7.5 16.9769 7.5 16.7949 7.37089C16.7307 7.32534 16.6747 7.26928 16.6291 7.20507C16.5 7.02311 16.5 6.76541 16.5 6.25Z"
                            fill="currentColor" />
                        <path
                            d="M19 13.5H17C15.5955 13.5 14.8933 13.5 14.3889 13.8371C14.1705 13.983 13.983 14.1705 13.8371 14.3889C13.5 14.8933 13.5 15.5955 13.5 17"
                            stroke="currentColor" stroke-width="1.5" />
                        <path opacity="0.5"
                            d="M12.75 22C12.75 22.4142 13.0858 22.75 13.5 22.75C13.9142 22.75 14.25 22.4142 14.25 22H12.75ZM12.75 19V22H14.25V19H12.75Z"
                            fill="currentColor" />
                        <path
                            d="M17 22H19C19.9319 22 20.3978 22 20.7654 21.8478C21.2554 21.6448 21.6448 21.2554 21.8478 20.7654C22 20.3978 22 19.9319 22 19"
                            stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                        <path opacity="0.5"
                            d="M22.75 13.5C22.75 13.0858 22.4142 12.75 22 12.75C21.5858 12.75 21.25 13.0858 21.25 13.5H22.75ZM22.75 17V13.5H21.25V17H22.75Z"
                            fill="currentColor" />
                        <path
                            d="M2 7.1C2 5.13594 2 4.15391 2.44208 3.4325C2.68945 3.02884 3.02884 2.68945 3.4325 2.44208C4.15391 2 5.13594 2 7.1 2C8.40937 2 9.06406 2 9.545 2.29472C9.81411 2.45963 10.0404 2.68589 10.2053 2.955C10.5 3.43594 10.5 4.09063 10.5 5.4V6.5C10.5 8.38562 10.5 9.32843 9.91421 9.91421C9.32843 10.5 8.38562 10.5 6.5 10.5H5.4C4.09063 10.5 3.43594 10.5 2.955 10.2053C2.68589 10.0404 2.45963 9.81411 2.29472 9.545C2 9.06406 2 8.40937 2 7.1Z"
                            stroke="currentColor" stroke-width="1.5" />
                        <path opacity="0.5"
                            d="M5 6.25C5 5.73459 5 5.47689 5.12911 5.29493C5.17466 5.23072 5.23072 5.17466 5.29493 5.12911C5.47689 5 5.73459 5 6.25 5C6.76541 5 7.02311 5 7.20507 5.12911C7.26928 5.17466 7.32534 5.23072 7.37089 5.29493C7.5 5.47689 7.5 5.73459 7.5 6.25C7.5 6.76541 7.5 7.02311 7.37089 7.20507C7.32534 7.26928 7.26928 7.32534 7.20507 7.37089C7.02311 7.5 6.76541 7.5 6.25 7.5C5.73459 7.5 5.47689 7.5 5.29493 7.37089C5.23072 7.32534 5.17466 7.26928 5.12911 7.20507C5 7.02311 5 6.76541 5 6.25Z"
                            fill="currentColor" />
                        <path opacity="0.5"
                            d="M5 17.75C5 17.2346 5 16.9769 5.12911 16.7949C5.17466 16.7307 5.23072 16.6747 5.29493 16.6291C5.47689 16.5 5.73459 16.5 6.25 16.5C6.76541 16.5 7.02311 16.5 7.20507 16.6291C7.26928 16.6747 7.32534 16.7307 7.37089 16.7949C7.5 16.9769 7.5 17.2346 7.5 17.75C7.5 18.2654 7.5 18.5231 7.37089 18.7051C7.32534 18.7693 7.26928 18.8253 7.20507 18.8709C7.02311 19 6.76541 19 6.25 19C5.73459 19 5.47689 19 5.29493 18.8709C5.23072 18.8253 5.17466 18.7693 5.12911 18.7051C5 18.5231 5 18.2654 5 17.75Z"
                            fill="currentColor" />
                        <path opacity="0.5"
                            d="M16 17.75C16 17.0478 16 16.6967 16.1685 16.4444C16.2415 16.3352 16.3352 16.2415 16.4444 16.1685C16.6967 16 17.0478 16 17.75 16C18.4522 16 18.8033 16 19.0556 16.1685C19.1648 16.2415 19.2585 16.3352 19.3315 16.4444C19.5 16.6967 19.5 17.0478 19.5 17.75C19.5 18.4522 19.5 18.8033 19.3315 19.0556C19.2585 19.1648 19.1648 19.2585 19.0556 19.3315C18.8033 19.5 18.4522 19.5 17.75 19.5C17.0478 19.5 16.6967 19.5 16.4444 19.3315C16.3352 19.2585 16.2415 19.1648 16.1685 19.0556C16 18.8033 16 18.4522 16 17.75Z"
                            fill="currentColor" />
                    </svg>
                    <span>{{ __('ui.qr_code') }}</span>
                </a>
            </div>
        </div>

        <!-- Report Modal -->
        <div x-show="showReportModal" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50"
            style="display: none;" @click.self="showReportModal = false">
            <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden"
                @click.stop>
                <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <h3 class="font-bold text-gray-900 dark:text-white">{{ __('ui.report_user_title') }}</h3>
                    <button @click="showReportModal = false"
                        class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form action="{{ route('users.report', $user->id) }}" method="POST">
                    @csrf
                    <div class="p-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">{{ __('ui.why_reporting_account') }}
                        </p>

                        <div class="space-y-2 mb-4">
                            @foreach (['Spam' => 'spam', 'Contenuti inappropriati' => 'inappropriate', 'Bullismo o molestie' => 'bullying', 'Fake account' => 'fake', 'Violazione privacy' => 'privacy'] as $label => $value)
                                <label
                                    class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 cursor-pointer transition-colors">
                                    <input type="radio" name="report_reason" value="{{ $value }}"
                                        x-model="reportReason" class="w-4 h-4 text-orange-500 focus:ring-orange-500">
                                    <span class="text-sm text-gray-900 dark:text-white">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                {{ __('ui.detailed_message_optional') }}
                            </label>
                            <textarea name="report_details"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500"
                                rows="3" placeholder="{{ __('ui.describe_problem') }}"></textarea>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ __('ui.message_visible_only_moderators') }}
                            </p>
                        </div>
                    </div>

                    <div class="p-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                        <button type="button" @click="showReportModal = false"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition-colors">
                            {{ __('ui.cancel') }}
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-red-500 hover:bg-red-600 rounded-lg transition-colors">
                            {{ __('ui.send_report') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Activity Modal -->
        <div x-show="showActivityModal" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50"
            style="display: none;" @click.self="showActivityModal = false">
            <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden max-h-[80vh] overflow-y-auto"
                @click.stop>
                <div
                    class="p-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between sticky top-0 bg-white dark:bg-gray-900">
                    <h3 class="font-bold text-gray-900 dark:text-white">{{ __('ui.shared_activity_title') }}</h3>
                    <button @click="showActivityModal = false"
                        class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="p-4">
                    @php
                        $isFollowing = auth()->user()->isFollowing($user->id);
                        $followerSince = \App\Models\Follow::where('follower_id', auth()->id())
                            ->where('following_id', $user->id)
                            ->first();
                        $mutualLikes = auth()
                            ->user()
                            ->likes()
                            ->whereIn('post_id', $user->posts()->pluck('id'))
                            ->count();
                        $mutualComments = \App\Models\Comment::where('user_id', auth()->id())
                            ->whereIn('post_id', $user->posts()->pluck('id'))
                            ->count();
                        $tags = $user
                            ->posts()
                            ->where(function ($q) {
                                $q->where('caption', 'LIKE', '%' . auth()->user()->username . '%');
                            })
                            ->count();
                    @endphp

                    <div class="space-y-4">
                        <!-- Seguito da -->
                        <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-800 rounded-lg">
                            <span
                                class="text-sm text-gray-600 dark:text-gray-400">{{ __('ui.started_following') }}</span>
                            <span class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $followerSince?->created_at?->diffForHumans() ?? __('ui.not_following_user') }}
                            </span>
                        </div>

                        <!-- Ti segue -->
                        <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-800 rounded-lg">
                            <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('ui.follows_you') }}</span>
                            <span class="text-sm font-medium {{ $isFollowing ? 'text-green-500' : 'text-gray-500' }}">
                                {{ $isFollowing ? __('ui.yes') : __('ui.no') }}
                            </span>
                        </div>

                        <!-- Tag reciproci -->
                        <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-800 rounded-lg">
                            <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('ui.tagged_posts') }}</span>
                            <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $tags }}</span>
                        </div>

                        <!-- Like reciproci -->
                        <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-800 rounded-lg">
                            <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('ui.mutual_likes') }}</span>
                            <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $mutualLikes }}</span>
                        </div>

                        <!-- Commenti reciproci -->
                        <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-800 rounded-lg">
                            <span
                                class="text-sm text-gray-600 dark:text-gray-400">{{ __('ui.mutual_comments') }}</span>
                            <span
                                class="text-sm font-medium text-gray-900 dark:text-white">{{ $mutualComments }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@elseif($isOwnProfile)
    <!-- Own profile menu (simplified) -->
    <div x-data="{ open: false }" @click.outside="open = false" class="relative">
        <button @click="open = !open"
            class="px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-full transition-colors cursor-pointer">
            <i class="fas fa-cog text-gray-600 dark:text-gray-400"></i>
        </button>

        <div x-show="open" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="absolute right-0 mt-2 w-64 bg-white dark:bg-gray-900 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 z-50 overflow-hidden"
            style="display: none;">
            <div class="py-2">
                <a href="{{ route('settings') }}"
                    class="flex items-center gap-3 px-4 py-3 text-sm text-gray-900 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors cursor-pointer">
                    <i class="fas fa-cog text-gray-500 dark:text-gray-400 w-5"></i>
                    <span>{{ __('ui.settings') }}</span>
                </a>
                <a href="{{ route('stats') }}"
                    class="flex items-center gap-3 px-4 py-3 text-sm text-gray-900 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors cursor-pointer">
                    <i class="fas fa-chart-line text-gray-500 dark:text-gray-400 w-5"></i>
                    <span>{{ __('ui.stats') }}</span>
                </a>
                <a href="{{ route('archive.index') }}"
                    class="flex items-center gap-3 px-4 py-3 text-sm text-gray-900 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors cursor-pointer">
                    <i class="fas fa-archive text-gray-500 dark:text-gray-400 w-5"></i>
                    <span>{{ __('ui.archive') }}</span>
                </a>
                @if ($myReportsCount > 0)
                    <a href="{{ route('profile.reports') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm text-orange-600 dark:text-orange-400 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors cursor-pointer">
                        <i class="fas fa-flag text-orange-500 dark:text-orange-400 w-5"></i>
                        <span>{{ __('ui.my_reports') }}</span>
                        <span
                            class="ml-auto bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 px-2 py-0.5 rounded-full text-xs font-medium">
                            {{ $myReportsCount }}
                        </span>
                    </a>
                @else
                    <a href="{{ route('profile.reports') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm text-gray-900 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors cursor-pointer">
                        <i class="fas fa-flag text-gray-500 dark:text-gray-400 w-5"></i>
                        <span>{{ __('ui.my_reports') }}</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
@endif
