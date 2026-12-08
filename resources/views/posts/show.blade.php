<x-layout title="{{ $post->user->name }}">
    <div class="max-w-4xl mx-auto">
        @if (isset($isBanned) && $isBanned)
            <div
                class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-2xl p-6 mb-6">
                <div class="flex items-center gap-3 mb-2">
                    <i class="fas fa-exclamation-triangle text-yellow-500 text-xl"></i>
                    <h2 class="text-lg font-semibold text-yellow-800 dark:text-yellow-200">{{ __('ui.account_banned') }}
                    </h2>
                </div>
                <p class="text-yellow-700 dark:text-yellow-300 text-sm">{{ __('ui.user_banned_content_message') }}</p>
            </div>
        @endif
        <div
            class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden shadow-sm flex flex-col md:flex-row">

            <!-- Post Media (Image/Video/Carousel) -->
            <div class="flex-1 bg-black flex items-center justify-center min-h-[400px] relative">
                <x-carousel :post="$post" :autoplay="true" :controls="true" />
            </div>

            <!-- Post Sidebar -->
            <div class="w-full md:w-[400px] border-l border-gray-200 dark:border-gray-800 flex flex-col">
                <header class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-gray-800">
                    <div class="flex items-center space-x-3">
                        <x-user-avatar :user="$post->user" size="md" />
                        <a href="{{ route('profile.show', $post->user->profile->username) }}">
                            <span
                                class="font-semibold text-sm text-gray-900 dark:text-white inline-flex items-center gap-1">
                                {{ $post->user->profile->username }}
                                <x-verified-badge :user="$post->user" size="xs" />
                            </span>
                        </a>
                    </div>
                    <div class="flex justify-end relative">
                        <button type="button"
                            onclick="document.getElementById('postOptionsMenu-{{ $post->id }}').classList.toggle('hidden')"
                            class="text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 dark:text-white p-2 rounded-full transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4" viewBox="0 0 24 24" fill="none">
                                <circle cx="5" cy="12" r="2" stroke="currentColor" stroke-width="1.5" />
                                <circle opacity="0.5" cx="12" cy="12" r="2" stroke="currentColor"
                                    stroke-width="1.5" />
                                <circle cx="19" cy="12" r="2" stroke="currentColor" stroke-width="1.5" />
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div id="postOptionsMenu-{{ $post->id }}" wire:ignore
                            class="absolute right-0 top-full mt-1 hidden bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 py-2 min-w-[180px] z-50">
                            @auth
                                @if (auth()->id() === $post->user_id)
                                    <!-- Owner options -->
                                    <a href="{{ route('posts.edit', $post->id) }}"
                                        class="flex items-center gap-3 w-full px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24"
                                            fill="none">
                                            <path opacity="0.5"
                                                d="M22 10.5V12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2H13.5"
                                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                            <path
                                                d="M17.3009 2.80624L16.652 3.45506L10.6872 9.41993C10.2832 9.82394 10.0812 10.0259 9.90743 10.2487C9.70249 10.5114 9.52679 10.7957 9.38344 11.0965C9.26191 11.3515 9.17157 11.6225 8.99089 12.1646L8.41242 13.9L8.03811 15.0229C7.9492 15.2897 8.01862 15.5837 8.21744 15.7826C8.41626 15.9814 8.71035 16.0508 8.97709 15.9619L10.1 15.5876L11.8354 15.0091C12.3775 14.8284 12.6485 14.7381 12.9035 14.6166C13.2043 14.4732 13.4886 14.2975 13.7513 14.0926C13.9741 13.9188 14.1761 13.7168 14.5801 13.3128L20.5449 7.34795L21.1938 6.69914C22.2687 5.62415 22.2687 3.88124 21.1938 2.80624C20.1188 1.73125 18.3759 1.73125 17.3009 2.80624Z"
                                                stroke="currentColor" stroke-width="1.5" />
                                            <path opacity="0.5"
                                                d="M16.6522 3.45508C16.6522 3.45508 16.7333 4.83381 17.9499 6.05034C19.1664 7.26687 20.5451 7.34797 20.5451 7.34797M10.1002 15.5876L8.4126 13.9"
                                                stroke="currentColor" stroke-width="1.5" />
                                        </svg>
                                        <span>{{ __('ui.edit_post') }}</span>
                                    </a>
                                    <button type="button"
                                        onclick="if(confirm('{{ __('ui.are_you_sure_delete_post') }}')) { document.getElementById('delete-post-form-{{ $post->id }}').submit(); }"
                                        class="flex items-center gap-3 w-full px-4 py-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24">
                                            <g fill="none" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round"
                                                    d="M20.5 6h-17m15.333 2.5l-.46 6.9c-.177 2.654-.265 3.981-1.13 4.79s-2.195.81-4.856.81h-.774c-2.66 0-3.99 0-4.856-.81c-.865-.809-.953-2.136-1.13-4.79l-.46-6.9">
                                                </path>
                                                <path stroke-linecap="round" d="m9.5 11l.5 5m4.5-5l-.5 5" opacity=".5">
                                                </path>
                                                <path
                                                    d="M6.5 6h.11a2 2 0 0 0 1.83-1.32l.034-.103l.097-.291c.083-.249.125-.373.18-.479a1.5 1.5 0 0 1 1.094-.788C9.962 3 10.093 3 10.355 3h3.29c.262 0 .393 0 .51.019a1.5 1.5 0 0 1 1.094.788c.055.106.097.23.18.479l.097.291A2 2 0 0 0 17.5 6"
                                                    opacity=".5"></path>
                                            </g>
                                        </svg>
                                        <span>{{ __('ui.delete_post') }}</span>
                                    </button>
                                    <form id="delete-post-form-{{ $post->id }}"
                                        action="{{ route('posts.destroy', $post->id) }}" method="POST" class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                @else
                                    <!-- Non-owner options -->
                                    <button type="button"
                                        onclick="document.getElementById('reportModal-{{ $post->id }}').classList.remove('hidden'); document.getElementById('postOptionsMenu-{{ $post->id }}').classList.add('hidden');"
                                        class="flex items-center gap-3 w-full px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24"
                                            fill="none">
                                            <path d="M5 22V14V4V2" stroke="currentColor" stroke-width="1.5"
                                                stroke-linecap="round" />
                                            <path opacity="0.5"
                                                d="M5 14L7.47067 13.5059C9.1212 13.1758 10.8321 13.3329 12.3949 13.958C14.0885 14.6354 15.9524 14.7619 17.722 14.3195L17.9364 14.2659C18.5615 14.1097 19 13.548 19 12.9038V5.53673C19 4.75617 18.2665 4.18343 17.5092 4.37274C15.878 4.78055 14.1597 4.66393 12.5986 4.03947L12.3949 3.95801C10.8321 3.33288 9.1212 3.1758 7.47067 3.50591L5 4.00004"
                                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                        </svg>
                                        <span>{{ __('ui.report_post') }}</span>
                                    </button>
                                    <button type="button"
                                        class="flex items-center gap-3 w-full px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            class="w-5 h-5">
                                            <path
                                                d="M2.68936 6.70456C2.52619 6.32384 2.08528 6.14747 1.70456 6.31064C1.32384 6.47381 1.14747 6.91472 1.31064 7.29544L2.68936 6.70456ZM15.5872 13.3287L15.3125 12.6308L15.5872 13.3287ZM22.6894 7.29544C22.8525 6.91472 22.6762 6.47381 22.2954 6.31064C21.9147 6.14747 21.4738 6.32384 21.3106 6.70456L22.6894 7.29544ZM19 11.1288L18.4867 10.582V10.582L19 11.1288ZM12 13.25C8.77611 13.25 6.46133 11.6446 4.9246 9.98966C4.15645 9.16243 3.59325 8.33284 3.22259 7.71014C3.03769 7.3995 2.90187 7.14232 2.8134 6.96537C2.76919 6.87696 2.73689 6.80875 2.71627 6.76411C2.70597 6.7418 2.69859 6.7254 2.69411 6.71533C2.69187 6.7103 2.69036 6.70684 2.68957 6.70503C2.68917 6.70413 2.68896 6.70363 2.68892 6.70355C2.68891 6.70351 2.68893 6.70357 2.68901 6.70374C2.68904 6.70382 2.68913 6.70403 2.68915 6.70407C2.68925 6.7043 2.68936 6.70456 2 7C1.31064 7.29544 1.31077 7.29575 1.31092 7.29609C1.31098 7.29624 1.31114 7.2966 1.31127 7.2969C1.31152 7.29749 1.31183 7.2982 1.31218 7.299C1.31287 7.30062 1.31376 7.30266 1.31483 7.30512C1.31698 7.31003 1.31988 7.31662 1.32353 7.32483C1.33083 7.34125 1.34115 7.36415 1.35453 7.39311C1.38127 7.45102 1.42026 7.5332 1.47176 7.63619C1.57469 7.84206 1.72794 8.13175 1.93366 8.47736C2.34425 9.16716 2.96855 10.0876 3.8254 11.0103C5.53867 12.8554 8.22389 14.75 12 14.75V13.25ZM15.3125 12.6308C14.3421 13.0128 13.2417 13.25 12 13.25V14.75C13.4382 14.75 14.7246 14.4742 15.8619 14.0266L15.3125 12.6308ZM22 7C21.3106 6.70456 21.3107 6.70441 21.3108 6.70427C21.3108 6.70423 21.3108 6.7041 21.3109 6.70402C21.3109 6.70388 21.311 6.70376 21.311 6.70368C21.3111 6.70352 21.3111 6.70349 21.3111 6.7036C21.311 6.7038 21.3107 6.70452 21.3101 6.70576C21.309 6.70823 21.307 6.71275 21.3041 6.71924C21.2983 6.73223 21.2889 6.75309 21.2758 6.78125C21.2495 6.83757 21.2086 6.92295 21.1526 7.03267C21.0406 7.25227 20.869 7.56831 20.6354 7.9432C20.1669 8.69516 19.4563 9.67197 18.4867 10.582L19.5133 11.6757C20.6023 10.6535 21.3917 9.56587 21.9085 8.73646C22.1676 8.32068 22.36 7.9668 22.4889 7.71415C22.5533 7.58775 22.602 7.48643 22.6353 7.41507C22.6519 7.37939 22.6647 7.35118 22.6737 7.33104C22.6782 7.32097 22.6818 7.31292 22.6844 7.30696C22.6857 7.30398 22.6867 7.30153 22.6876 7.2996C22.688 7.29864 22.6883 7.29781 22.6886 7.29712C22.6888 7.29677 22.6889 7.29646 22.689 7.29618C22.6891 7.29604 22.6892 7.29585 22.6892 7.29578C22.6893 7.29561 22.6894 7.29544 22 7ZM18.4867 10.582C17.6277 11.3882 16.5739 12.1343 15.3125 12.6308L15.8619 14.0266C17.3355 13.4466 18.5466 12.583 19.5133 11.6757L18.4867 10.582Z"
                                                fill="currentColor"></path>
                                            <path opacity="0.5"
                                                d="M12.75 14.0001C12.75 13.5859 12.4142 13.2501 12 13.2501C11.5858 13.2501 11.25 13.5859 11.25 14.0001H12.75ZM16.2158 12.9197C15.9899 12.5725 15.5253 12.4742 15.1781 12.7001C14.831 12.926 14.7326 13.3906 14.9586 13.7378L16.2158 12.9197ZM9.04145 13.7378C9.26736 13.3906 9.16904 12.926 8.82185 12.7001C8.47466 12.4742 8.01008 12.5725 7.78417 12.9197L9.04145 13.7378ZM6.37136 15.091C6.14545 15.4382 6.24377 15.9028 6.59096 16.1287C6.93815 16.3546 7.40273 16.2563 7.62864 15.9091L6.37136 15.091ZM19.5303 10.5986C19.2374 10.3057 18.7626 10.3057 18.4697 10.5986C18.1768 10.8915 18.1768 11.3663 18.4697 11.6592L19.5303 10.5986ZM19.9697 13.1592C20.2626 13.4521 20.7374 13.4521 21.0303 13.1592C21.3232 12.8663 21.3232 12.3915 21.0303 12.0986L19.9697 13.1592ZM11.25 16.5001C11.25 16.9143 11.5858 17.2501 12 17.2501C12.4142 17.2501 12.75 16.9143 12.75 16.5001H11.25ZM16.3714 15.9091C16.5973 16.2563 17.0619 16.3546 17.409 16.1287C17.7562 15.9028 17.8545 15.4382 17.6286 15.091L16.3714 15.9091ZM5.53033 11.6592C5.82322 11.3663 5.82322 10.8915 5.53033 10.5986C5.23744 10.3057 4.76256 10.3057 4.46967 10.5986L5.53033 11.6592ZM2.96967 12.0986C2.67678 12.3915 2.67678 12.8663 2.96967 13.1592C3.26256 13.4521 3.73744 13.4521 4.03033 13.1592L2.96967 12.0986ZM7.78417 12.9197L6.37136 15.091L7.62864 15.9091L9.04145 13.7378L7.78417 12.9197ZM18.4697 11.6592L19.9697 13.1592L21.0303 12.0986L19.5303 10.5986L18.4697 11.6592ZM11.25 14.0001V16.5001H12.75V14.0001H11.25ZM14.9586 13.7378L16.3714 15.9091L17.6286 15.091L16.2158 12.9197L14.9586 13.7378ZM4.46967 10.5986L2.96967 12.0986L4.03033 13.1592L5.53033 11.6592L4.46967 10.5986Z"
                                                fill="currentColor"></path>
                                        </svg>
                                        <span>{{ __('ui.hide_post') }}</span>
                                    </button>
                                @endif
                            @else
                                <a href="{{ route('login') }}"
                                    class="flex items-center gap-3 w-full px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24"
                                        fill="none">
                                        <path d="M5 22V14V4V2" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" />
                                        <path opacity="0.5"
                                            d="M5 14L7.47067 13.5059C9.1212 13.1758 10.8321 13.3329 12.3949 13.958C14.0885 14.6354 15.9524 14.7619 17.722 14.3195L17.9364 14.2659C18.5615 14.1097 19 13.548 19 12.9038V5.53673C19 4.75617 18.2665 4.18343 17.5092 4.37274C15.878 4.78055 14.1597 4.66393 12.5986 4.03947L12.3949 3.95801C10.8321 3.33288 9.1212 3.1758 7.47067 3.50591L5 4.00004"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                    </svg>
                                    <span>{{ __('ui.report_post') }}</span>
                                </a>
                            @endauth

                            {{-- <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>

                            <button type="button"
                                onclick="document.getElementById('postOptionsMenu-{{ $post->id }}').classList.add('hidden')"
                                class="flex items-center gap-3 w-full px-4 py-2 text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                <i class="fas fa-times"></i>
                                <span>{{ __('ui.cancel') }}</span>
                            </button> --}}
                        </div>
                    </div>
                </header>

                <div class="flex-1 overflow-y-auto p-4 max-h-[50vh]">
                    <!-- Comments -->
                    @foreach ($post->comments as $comment)
                        <div class="flex gap-3 mb-4">
                            <a href="{{ route('profile.show', $comment->user->profile->username) }}">
                                <x-user-avatar :user="$comment->user" size="sm" />
                            </a>
                            <div class="flex-1">
                                <div>
                                    <a href="{{ route('profile.show', $comment->user->profile->username) }}"
                                        class="font-semibold text-sm mr-2 text-gray-900 dark:text-white inline-flex items-center gap-1">
                                        {{ $comment->user->profile->username }}
                                        <x-verified-badge :user="$comment->user" size="xs" />
                                    </a>
                                    <p class="text-sm text-gray-900 dark:text-white" data-facebook-emoji-render
                                        data-facebook-emoji-text="{{ $comment->content }}">{{ $comment->content }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-3 mt-1">
                                    <span class="text-xs text-gray-400">{{ $comment->formatted_created_at }}</span>
                                    @if (auth()->check() && auth()->id() === $comment->user_id)
                                        <form
                                            action="{{ '/posts/' . $post->id . '/comments/' . $comment->id . '/destroy' }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-xs text-gray-400 hover:text-red-500 transition-colors cursor-pointer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Actions -->
                <div class="p-4 border-t border-gray-200 dark:border-gray-800">
                    <div class="flex justify-between mb-3">
                        <div class="flex gap-4">
                            <button
                                class="like-btn hover:scale-110 transition-transform cursor-pointer {{ $post->isLikedBy(auth()->id()) ? 'text-red-500' : 'text-gray-900 dark:text-white' }}"
                                data-post-id="{{ $post->id }}">
                                {{-- <i class="{{ $post->isLikedBy(auth()->id()) ? 'fas' : 'far' }} fa-heart text-2xl"></i> --}}
                                <svg xmlns="http://www.w3.org/2000/svg" class="text-2xl w-6" viewBox="0 0 24 24"
                                    fill="none">
                                    <path opacity="0.5" d="M12 5.50098L14 7.5004" stroke="currentColor"
                                        stroke-width="1.5" stroke-linecap="round" />
                                    <path
                                        d="M8.96173 18.9109L9.42605 18.3219L8.96173 18.9109ZM12 5.50063L11.4596 6.02073C11.601 6.16763 11.7961 6.25063 12 6.25063C12.2039 6.25063 12.399 6.16763 12.5404 6.02073L12 5.50063ZM15.0383 18.9109L15.5026 19.4999L15.0383 18.9109ZM9.42605 18.3219C7.91039 17.1271 6.25307 15.9603 4.93829 14.4798C3.64922 13.0282 2.75 11.3345 2.75 9.1371H1.25C1.25 11.8026 2.3605 13.8361 3.81672 15.4758C5.24723 17.0866 7.07077 18.3752 8.49742 19.4999L9.42605 18.3219ZM2.75 9.1371C2.75 6.98623 3.96537 5.18252 5.62436 4.42419C7.23607 3.68748 9.40166 3.88258 11.4596 6.02073L12.5404 4.98053C10.0985 2.44352 7.26409 2.02539 5.00076 3.05996C2.78471 4.07292 1.25 6.42503 1.25 9.1371H2.75ZM8.49742 19.4999C9.00965 19.9037 9.55954 20.3343 10.1168 20.6599C10.6739 20.9854 11.3096 21.25 12 21.25V19.75C11.6904 19.75 11.3261 19.6293 10.8736 19.3648C10.4213 19.1005 9.95208 18.7366 9.42605 18.3219L8.49742 19.4999ZM15.5026 19.4999C16.9292 18.3752 18.7528 17.0866 20.1833 15.4758C21.6395 13.8361 22.75 11.8026 22.75 9.1371H21.25C21.25 11.3345 20.3508 13.0282 19.0617 14.4798C17.7469 15.9603 16.0896 17.1271 14.574 18.3219L15.5026 19.4999ZM22.75 9.1371C22.75 6.42503 21.2153 4.07292 18.9992 3.05996C16.7359 2.02539 13.9015 2.44352 11.4596 4.98053L12.5404 6.02073C14.5983 3.88258 16.7639 3.68748 18.3756 4.42419C20.0346 5.18252 21.25 6.98623 21.25 9.1371H22.75ZM14.574 18.3219C14.0479 18.7366 13.5787 19.1005 13.1264 19.3648C12.6739 19.6293 12.3096 19.75 12 19.75V21.25C12.6904 21.25 13.3261 20.9854 13.8832 20.6599C14.4405 20.3343 14.9903 19.9037 15.5026 19.4999L14.574 18.3219Z"
                                        fill="currentColor" />
                                </svg>
                            </button>
                            <button class="hover:scale-110 transition-transform cursor-pointer"
                                onclick="document.getElementById('comment-section').scrollIntoView({behavior: 'smooth'})">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="text-2xl w-6 text-gray-900 dark:text-white" viewBox="0 0 24 24"
                                    fill="none">
                                    <path
                                        d="M10 22C14.4183 22 18 18.4183 18 14C18 9.58172 14.4183 6 10 6C5.58172 6 2 9.58172 2 14C2 15.2355 2.28008 16.4056 2.7802 17.4502C2.95209 17.8093 3.01245 18.2161 2.90955 18.6006L2.58151 19.8267C2.32295 20.793 3.20701 21.677 4.17335 21.4185L5.39939 21.0904C5.78393 20.9876 6.19071 21.0479 6.54976 21.2198C7.5944 21.7199 8.76449 22 10 22Z"
                                        stroke="currentColor" stroke-width="1.5" />
                                    <path opacity="0.5"
                                        d="M18 14.5018C18.0665 14.4741 18.1324 14.4453 18.1977 14.4155C18.5598 14.2501 18.9661 14.1882 19.3506 14.2911L19.8267 14.4185C20.793 14.677 21.677 13.793 21.4185 12.8267L21.2911 12.3506C21.1882 11.9661 21.2501 11.5598 21.4155 11.1977C21.7908 10.376 22 9.46242 22 8.5C22 4.91015 19.0899 2 15.5 2C12.7977 2 10.4806 3.64899 9.5 5.9956"
                                        stroke="currentColor" stroke-width="1.5" />
                                    <path opacity="0.5" d="M6.51828 14H6.52728M10.009 14H10.018M13.5 14H13.509"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </button>
                            <button class="share-btn hover:scale-110 transition-transform cursor-pointer"
                                data-post-id="{{ $post->id }}">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="text-2xl w-6 text-gray-900 dark:text-white" viewBox="0 0 24 24"
                                    fill="none">
                                    <path opacity="0.5"
                                        d="M22 13.9979C21.9711 17.4119 21.7815 19.294 20.5404 20.5352C19.0755 22 16.7179 22 12.0026 22C7.28733 22 4.9297 22 3.46485 20.5352C2 19.0703 2 16.7127 2 11.9974C2 7.28212 2 4.92448 3.46485 3.45963C4.70599 2.21848 6.58807 2.02895 10.0021 2"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                    <path
                                        d="M22 7H14C12.1824 7 11.0867 7.89202 10.6804 8.30029C10.5546 8.42673 10.4917 8.48996 10.4908 8.49082C10.49 8.49168 10.4267 8.55459 10.3003 8.68042C9.89202 9.08671 9 10.1824 9 12V15M22 7L17 2M22 7L17 12"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </button>
                        </div>
                        <button type="button"
                            onclick="document.getElementById('saveToCollectionModal').classList.remove('hidden')"
                            class="hover:scale-110 transition-transform cursor-pointer {{ $post->isBookmarkedBy(auth()->id()) ? 'text-yellow-500' : 'text-gray-900 dark:text-white' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="text-2xl w-6" viewBox="0 0 24 24">
                                <g fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path
                                        d="M21 16.09v-4.992c0-4.29 0-6.433-1.318-7.766C18.364 2 16.242 2 12 2S5.636 2 4.318 3.332S3 6.81 3 11.098v4.993c0 3.096 0 4.645.734 5.321c.35.323.792.526 1.263.58c.987.113 2.14-.907 4.445-2.946c1.02-.901 1.529-1.352 2.118-1.47c.29-.06.59-.06.88 0c.59.118 1.099.569 2.118 1.47c2.305 2.039 3.458 3.059 4.445 2.945c.47-.053.913-.256 1.263-.579c.734-.676.734-2.224.734-5.321Z">
                                    </path>
                                    <path stroke-linecap="round" d="M15 6H9" opacity=".5"></path>
                                </g>
                            </svg>
                        </button>
                    </div>

                    <p class="font-semibold text-sm mb-1 text-gray-900 dark:text-white">{{ $post->likes_count }} likes
                    </p>
                    <span class="text-sm text-gray-300 block mb-1">{!! $post->caption_with_mentions !!}</span>

                    @if($post->location)
                        <a href="{{ route('locations.show', $post->location->slug) }}"
                           class="text-xs text-blue-500 hover:text-blue-600 font-medium block mb-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 inline mr-1" viewBox="0 0 24 24" fill="none">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" fill="currentColor"/>
                            </svg>
                            {{ $post->location->name }}
                        </a>
                    @endif

                    @if($post->tags->isNotEmpty())
                        <div class="flex flex-wrap gap-1 mb-1">
                            @foreach($post->tags as $tag)
                                <a href="{{ route('profile.show', $tag->user->username) }}"
                                   class="text-xs text-blue-500 hover:text-blue-600 font-medium">
                                    {{ '@' }}{{ $tag->user->username }}
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <span class="text-xs text-gray-400 block mb-3">{{ $post->created_at->format('j F Y') }}</span>

                    <form action="{{ route('comments.store', $post->id) }}" method="POST"
                        class="flex items-center gap-2 relative min-h-[44px]" id="comment-form">
                        @csrf
                        <div class="relative flex-1">
                            <button type="button" id="commentEmojiBtn-{{ $post->id }}"
                                onclick="toggleCommentEmojiPicker('{{ $post->id }}')"
                                class="absolute left-2 top-3 -translate-y-1/2 z-10 flex h-8 w-8 items-center justify-center text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-800 dark:text-white rounded-full transition-colors"
                                aria-label="Emoji">
                                <svg xmlns="http://www.w3.org/2000/svg" class="text-2xl w-5" viewBox="0 0 24 24">
                                    <g fill="none">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="1.5" opacity=".5"></circle>
                                        <path stroke="currentColor" stroke-linecap="round" stroke-width="1.5"
                                            d="M9 16c.85.63 1.885 1 3 1s2.15-.37 3-1"></path>
                                        <path fill="currentColor"
                                            d="M16 10.5c0 .828-.448 1.5-1 1.5s-1-.672-1-1.5s.448-1.5 1-1.5s1 .672 1 1.5">
                                        </path>
                                        <ellipse cx="9" cy="10.5" fill="currentColor" rx="1"
                                            ry="1.5"></ellipse>
                                    </g>
                                </svg>
                            </button>

                            <div id="commentEmojiPicker-{{ $post->id }}" wire:ignore
                                class="absolute bottom-full left-0 mb-2 hidden z-50">
                            </div>

                            <input type="text" name="content" placeholder="{{ __('ui.add_comment') }}"
                                data-facebook-emoji-input data-facebook-emoji-placeholder="{{ __('ui.add_comment') }}"
                                class="w-full h-10 pl-11 pr-3 text-sm outline-none border-none bg-transparent text-gray-900 dark:text-white placeholder-gray-500"
                                required id="comment-input">
                        </div>
                        <button type="submit" class="text-orange-500 text-sm font-semibold disabled:opacity-50 ml-2"
                            disabled>{{ __('ui.publish') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Like button handler
            const likeBtn = document.querySelector('.like-btn');
            if (likeBtn) {
                likeBtn.addEventListener('click', function() {
                    const postId = this.dataset.postId;
                    const icon = this.querySelector('i');

                    fetch(`/posts/${postId}/like/toggle`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                    .content,
                                'Content-Type': 'application/json'
                            }
                        }).then(response => response.json())
                        .then(data => {
                            if (data.liked) {
                                this.classList.remove('text-gray-900', 'dark:text-white');
                                this.classList.add('text-red-500');
                                icon.classList.remove('far');
                                icon.classList.add('fas');
                            } else {
                                this.classList.remove('text-red-500');
                                this.classList.add('text-gray-900', 'dark:text-white');
                                icon.classList.remove('fas');
                                icon.classList.add('far');
                            }
                        }).catch(error => console.error('Error:', error));
                });
            }

            // Bookmark button handler
            const bookmarkBtn = document.querySelector('.bookmark-btn');
            if (bookmarkBtn) {
                bookmarkBtn.addEventListener('click', function() {
                    const postId = this.dataset.postId;
                    const icon = this.querySelector('i');

                    fetch(`/posts/${postId}/bookmark/toggle`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                    .content,
                                'Content-Type': 'application/json'
                            }
                        }).then(response => response.json())
                        .then(data => {
                            if (data.saved) {
                                this.classList.add('text-yellow-500');
                                icon.classList.remove('far');
                                icon.classList.add('fas');
                            } else {
                                this.classList.remove('text-yellow-500');
                                icon.classList.remove('fas');
                                icon.classList.add('far');
                            }
                        }).catch(error => console.error('Error:', error));
                });
            }

            // Share button handler
            const shareBtn = document.querySelector('.share-btn');
            if (shareBtn) {
                shareBtn.addEventListener('click', function() {
                    const postId = this.dataset.postId;
                    const modal = document.getElementById('shareModal');
                    if (modal) {
                        const postIdInput = modal.querySelector('input[name="post_id"]');
                        if (postIdInput) postIdInput.value = postId;
                        toggleModal('shareModal');
                    } else {
                        const url = window.location.origin + '/posts/' + postId;
                        navigator.clipboard.writeText(url).then(() => {
                            alert('{{ __('ui.link_copied') }}');
                        }).catch(() => {
                            alert('{{ __('ui.copy_link_failed') }}');
                        });
                    }
                });
            }

            // Comment form handler
            const commentForm = document.getElementById('comment-form');
            const commentInput = document.getElementById('comment-input');
            const commentSubmitBtn = commentForm ? commentForm.querySelector('button[type="submit"]') : null;

            if (commentInput && commentSubmitBtn) {
                commentInput.addEventListener('input', function() {
                    commentSubmitBtn.disabled = this.value.trim() === '';
                });
            }

            // Close post options menu when clicking outside
            document.addEventListener('click', function(event) {
                const postOptionsMenu = document.getElementById('postOptionsMenu-{{ $post->id }}');
                const postOptionsBtn = document.querySelector('[onclick*="postOptionsMenu"]');
                if (postOptionsMenu && !postOptionsMenu.classList.contains('hidden')) {
                    if (!event.target.closest('#postOptionsMenu-{{ $post->id }}') && !event.target
                        .closest('[onclick*="postOptionsMenu"]')) {
                        postOptionsMenu.classList.add('hidden');
                    }
                }
            });

            // ================== EMOJI PICKER FOR COMMENTS ==================
            let commentEmojiPicker = null;

            function toggleCommentEmojiPicker(postId) {
                const container = document.getElementById('commentEmojiPicker-' + postId);
                if (!container) return;

                if (container.classList.contains('hidden')) {
                    container.classList.remove('hidden');

                    if (!commentEmojiPicker) {
                        const pickerOptions = {
                            onEmojiSelect: (emoji) => {
                                const emojiChar = emoji?.skins?.[0]?.native || emoji?.native || emoji;
                                addEmojiToCommentInput(emojiChar, postId);
                            },
                            theme: 'auto',
                            set: 'facebook',
                            previewPosition: 'none',
                            skinTonePosition: 'none'
                        };

                        // Use the imported Picker from the global object
                        if (window.EmojiMartPicker) {
                            commentEmojiPicker = new window.EmojiMartPicker.Picker(pickerOptions);
                            container.appendChild(commentEmojiPicker);
                        } else if (window.EmojiMart && window.EmojiMart.Picker) {
                            commentEmojiPicker = new window.EmojiMart.Picker(pickerOptions);
                            container.appendChild(commentEmojiPicker);
                        } else {
                            console.error('EmojiMart library not loaded');
                        }
                    }
                } else {
                    container.classList.add('hidden');
                }
            }
            window.toggleCommentEmojiPicker = toggleCommentEmojiPicker;

            function addEmojiToCommentInput(emoji, postId) {
                const input = document.getElementById('comment-input');
                if (input) {
                    const start = input.selectionStart || 0;
                    const end = input.selectionEnd || 0;
                    const value = input.value || '';
                    input.value = value.substring(0, start) + emoji + value.substring(end);
                    input.focus();
                    input.setSelectionRange(start + emoji.length, start + emoji.length);
                    input.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));

                    // Enable submit button
                    const submitBtn = input.closest('form').querySelector('button[type="submit"]');
                    if (submitBtn) submitBtn.disabled = false;
                }
                // Keep picker open for multiple emoji selections
            }
            window.addEmojiToCommentInput = addEmojiToCommentInput;

            // Close emoji picker when clicking outside
            document.addEventListener('click', function(event) {
                const emojiContainer = document.getElementById('commentEmojiPicker-{{ $post->id }}');
                const emojiBtn = document.getElementById('commentEmojiBtn-{{ $post->id }}');
                if (emojiContainer && !emojiContainer.classList.contains('hidden')) {
                    if (!event.target.closest('#commentEmojiPicker-{{ $post->id }}') &&
                        !event.target.closest('#commentEmojiBtn-{{ $post->id }}')) {
                        emojiContainer.classList.add('hidden');
                    }
                }
            });
        });
    </script>

    @auth
        <x-share-modal :post="$post" :followers="$followers" />

        <!-- Report Modal -->
        <div id="reportModal-{{ $post->id }}" wire:ignore
            class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl p-6 w-full max-w-md mx-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('ui.report_post') }}</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">{{ __('ui.select_report_reason') }}</p>
                <form action="{{ route('posts.report', $post->id) }}" method="POST">
                    @csrf
                    <div class="space-y-2 mb-4">
                        <label
                            class="flex items-center gap-3 p-3 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer">
                            <input type="radio" name="reason" value="spam" required class="text-orange-500">
                            <span class="text-gray-700 dark:text-gray-300">{{ __('ui.spam') }}</span>
                        </label>
                        <label
                            class="flex items-center gap-3 p-3 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer">
                            <input type="radio" name="reason" value="inappropriate" class="text-orange-500">
                            <span class="text-gray-700 dark:text-gray-300">{{ __('ui.inappropriate_content') }}</span>
                        </label>
                        <label
                            class="flex items-center gap-3 p-3 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer">
                            <input type="radio" name="reason" value="harassment" class="text-orange-500">
                            <span class="text-gray-700 dark:text-gray-300">{{ __('ui.harassment') }}</span>
                        </label>
                        <label
                            class="flex items-center gap-3 p-3 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer">
                            <input type="radio" name="reason" value="other" class="text-orange-500">
                            <span class="text-gray-700 dark:text-gray-300">{{ __('ui.other') }}</span>
                        </label>
                    </div>
                    <div class="flex gap-3">
                        <button type="button"
                            onclick="document.getElementById('reportModal-{{ $post->id }}').classList.add('hidden')"
                            class="flex-1 px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                            {{ __('ui.cancel') }}
                        </button>
                        <button type="submit"
                            class="flex-1 px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors">
                            {{ __('ui.submit_report') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endauth

    @auth
        <div id="saveToCollectionModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl p-6 w-full max-w-md mx-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Salva in collezione</h3>
                    <button type="button" onclick="document.getElementById('saveToCollectionModal').classList.add('hidden')" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                            <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>
                @php $userCollections = auth()->user()->collections; @endphp
                @if($userCollections->isEmpty())
                    <p class="text-gray-500 dark:text-gray-400 text-sm mb-4">Nessuna collezione. Creane una prima.</p>
                    <a href="{{ route('collections.index') }}"
                       class="block text-center px-4 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-lg font-medium">
                        Gestisci collezioni
                    </a>
                @else
                    <form action="{{ route('collections.add-post', $post->id) }}" method="POST">
                        @csrf
                        <div class="space-y-2 mb-4 max-h-60 overflow-y-auto">
                            @foreach($userCollections as $col)
                                <label class="flex items-center gap-3 p-3 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer">
                                    <input type="checkbox" name="collection_ids[]" value="{{ $col->id }}"
                                           {{ $col->posts->contains($post->id) ? 'checked' : '' }}
                                           class="rounded border-gray-300 dark:border-gray-600 text-orange-500 focus:ring-orange-500">
                                    <span class="text-gray-700 dark:text-gray-300">{{ $col->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        <button type="submit"
                                class="w-full px-4 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-lg font-medium hover:from-orange-600 hover:to-pink-600 transition-all">
                            Salva
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @endauth
</x-layout>
