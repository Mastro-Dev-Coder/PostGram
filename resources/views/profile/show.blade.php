<x-layout title="{{ $user->name }}">
    @php
        $user_id = $user->id;
    @endphp
    @if (isset($isBanned) && $isBanned)
        <div class="mb-6 p-6 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-xl">
            <div class="flex flex-col items-center text-center">
                <div class="w-24 h-24 bg-red-100 dark:bg-red-900/50 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-ban text-4xl text-red-500"></i>
                </div>
                <h2 class="text-2xl font-bold text-red-800 dark:text-red-200 mb-2">{{ __('ui.account_banned') }}</h2>
                <p class="text-red-700 dark:text-red-300 max-w-md">{{ __('ui.profile_banned_message') }}</p>
                <p class="text-red-600 dark:text-red-400 text-sm mt-4">{{ __('ui.contact_admin_ban') }}</p>
            </div>
        </div>
    @else
        @if ($isPrivate && !$isFollowing && auth()->check() && auth()->id() !== $user_id)
            <div
                class="mb-6 p-4 bg-orange-50 dark:bg-orange-900/30 border border-orange-200 dark:border-orange-800 rounded-xl">
                <p class="text-orange-600 dark:text-orange-400 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24" fill="none">
                        <path
                            d="M2 16C2 13.1716 2 11.7574 2.87868 10.8787C3.75736 10 5.17157 10 8 10H16C18.8284 10 20.2426 10 21.1213 10.8787C22 11.7574 22 13.1716 22 16C22 18.8284 22 20.2426 21.1213 21.1213C20.2426 22 18.8284 22 16 22H8C5.17157 22 3.75736 22 2.87868 21.1213C2 20.2426 2 18.8284 2 16Z"
                            stroke="currentColor" stroke-width="1.5" />
                        <circle opacity="0.5" cx="12" cy="16" r="2" stroke="currentColor"
                            stroke-width="1.5" />
                        <path opacity="0.5" d="M6 10V8C6 4.68629 8.68629 2 12 2C15.3137 2 18 4.68629 18 8V10"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                    {{ __('ui.this_account_private') }}
                </p>
            </div>
        @endif
        <!-- Profile Header -->
        <div class="flex flex-col md:flex-row items-start md:items-center gap-8 mb-12">
            <!-- Avatar -->
            <div class="flex-shrink-0 mx-auto md:mx-0">
                <x-user-avatar :user="$user" size="xl" />
            </div>

            <!-- Profile Info -->
            <div class="flex-1 w-full">
                <!-- Username Row -->
                <div class="flex flex-col md:flex-row items-center gap-4 mb-6">
                    <h1
                        class="text-2xl font-light text-gray-900 dark:text-white order-2 md:order-1 flex items-center gap-2">
                        {{ $user->name }}
                        <x-verified-badge :user="$user" size="md" />
                    </h1>
                    <div class="flex items-center gap-3 order-1 md:order-2">
                        @if (auth()->check() && auth()->id() !== $user_id)
                            @if ($isFollowing)
                                <form action="{{ route('follow.destroy', $user_id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-6 py-2 border border-gray-300 dark:border-gray-600 rounded-full text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors text-gray-900 dark:text-white">{{ __('ui.following_user') }}
                                    </button>
                                </form>
                                <a href="{{ route('messages.show', $user_id) }}"
                                    class="px-4 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full text-sm font-semibold hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg hover:shadow-xl">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24"
                                        fill="none">
                                        <path d="M4 12.5L20 4L14.5 20L11.5 13L4 12.5Z" fill="currentColor"
                                            fill-opacity="0.2"></path>
                                        <path d="M20 4L11.5 13M11.5 13L14.5 20L20 4ZM11.5 13L4 12.5L20 4"
                                            stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"
                                            stroke-linecap="round"></path>
                                    </svg>
                                </a>
                            @elseif($hasRequested)
                                <button type="button" disabled
                                    class="flex px-e py-2 border border-gray-300 dark:border-gray-600 rounded-full text-sm font-semibold bg-gray-100 dark:bg-gray-800 text-gray-500 dark:text-gray-400 cursor-not-allowed">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 mr-2" viewBox="0 0 24 24"
                                        fill="none">
                                        <circle opacity="0.5" cx="12" cy="12" r="10"
                                            stroke="currentColor" stroke-width="1.5" />
                                        <path d="M12 8V12L14.5 14.5" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    {{ __('ui.request_sent') }}
                                </button>
                            @else
                                <form action="{{ route('follow.store', $user_id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="px-6 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full text-sm font-semibold hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg hover:shadow-xl">{{ __('ui.follow') }}</button>
                                </form>
                            @endif
                        @elseif(auth()->check() && auth()->id() === $user_id)
                            <a href="{{ route('profile.edit') }}"
                                class="flex px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-full text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors text-gray-900 dark:text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 mr-2" viewBox="0 0 24 24"
                                    fill="none">
                                    <path opacity="0.5"
                                        d="M16.6522 3.45508C16.6522 3.45508 16.7333 4.83381 17.9499 6.05034C19.1664 7.26687 20.5451 7.34797 20.5451 7.34797M10.1002 15.5876L8.4126 13.9"
                                        stroke="currentColor" stroke-width="1.5" />
                                    <path
                                        d="M16.652 3.45506L17.3009 2.80624C18.3759 1.73125 20.1188 1.73125 21.1938 2.80624C22.2687 3.88124 22.2687 5.62415 21.1938 6.69914L20.5449 7.34795L14.5801 13.3128C14.1761 13.7168 13.9741 13.9188 13.7513 14.0926C13.4886 14.2975 13.2043 14.4732 12.9035 14.6166C12.6485 14.7381 12.3775 14.8284 11.8354 15.0091L10.1 15.5876L8.97709 15.9619C8.71035 16.0508 8.41626 15.9814 8.21744 15.7826C8.01862 15.5837 7.9492 15.2897 8.03811 15.0229L8.41242 13.9L8.99089 12.1646C9.17157 11.6225 9.26191 11.3515 9.38344 11.0965C9.52679 10.7957 9.70249 10.5114 9.90743 10.2487C10.0812 10.0259 10.2832 9.82394 10.6872 9.41993L16.652 3.45506Z"
                                        stroke="currentColor" stroke-width="1.5" />
                                    <path opacity="0.5"
                                        d="M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                </svg>
                                {{ __('ui.edit') }}
                            </a>
                        @endif
                        <x-profile-menu :user="$user" :profile="$user" :is-blocked="$isBlocked ?? false" :is-restricted="auth()->check() && auth()->user()->isRestricted($user_id)"
                            :is-story-hidden="auth()->check() && auth()->user()->isStoryHiddenFor($user_id)" />
                    </div>
                </div>

                <!-- Stats Row -->
                <div class="flex justify-center md:justify-start gap-12 mb-6">
                    <div class="text-center">
                        <span
                            class="font-bold text-xl text-gray-900 dark:text-white block">{{ $user->posts->count() }}</span>
                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('ui.posts') }}</span>
                    </div>
                    @if (!($isPrivate && !$isFollowing && auth()->check() && auth()->id() !== $user_id))
                        <a href="{{ route('profile.followers', $user->username) }}"
                            class="text-center hover:opacity-70 transition-opacity">
                            <span
                                class="font-bold text-xl text-gray-900 dark:text-white block">{{ $user->followers->count() }}</span>
                            <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('ui.followers') }}</span>
                        </a>
                        <a href="{{ route('profile.following', $user->username) }}"
                            class="text-center hover:opacity-70 transition-opacity">
                            <span
                                class="font-bold text-xl text-gray-900 dark:text-white block">{{ $user->following->count() }}</span>
                            <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('ui.following') }}</span>
                        </a>
                    @else
                        <div class="text-center">
                            <span
                                class="font-bold text-xl text-gray-900 dark:text-white block">{{ $user->followers->count() }}</span>
                            <span
                                class="text-sm text-gray-600 dark:text-gray-400">{{ __('ui.followers_count') }}</span>
                        </div>
                        <div class="text-center">
                            <span
                                class="font-bold text-xl text-gray-900 dark:text-white block">{{ $user->following->count() }}</span>
                            <span
                                class="text-sm text-gray-600 dark:text-gray-400">{{ __('ui.following_count') }}</span>
                        </div>
                    @endif
                </div>

                <!-- Bio -->
                <div class="max-w-md">
                    <h2 class="font-semibold text-lg text-gray-900 dark:text-white">{{ $user->name ?? '' }}</h2>
                    @if ($user->bio)
                        <p class="text-sm text-gray-900 dark:text-white whitespace-pre-line mt-1">{{ $user->bio }}
                        </p>
                    @endif
                    @if ($user->website)
                        <a href="{{ $user->website }}" target="_blank"
                            class="text-sm text-blue-900 dark:text-blue-400 font-semibold hover:underline mt-2 inline-block">{{ parse_url($user->website, PHP_URL_HOST) }}</a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Stories/Highlights -->
        @if (!($isPrivate && !$isFollowing && auth()->check() && auth()->id() !== $user_id))
            <div class="flex gap-6 mb-3 pb-6 overflow-x-auto pb-4 scrollbar-hide">
                @if (auth()->check() && auth()->id() === $user_id)
                    <a href="{{ route('stories.create') }}"
                        class="flex flex-col items-center gap-2 flex-shrink-0 cursor-pointer group">
                        <div
                            class="w-[80px] h-[80px] rounded-full bg-gray-100 dark:bg-gray-800 border-2 border-dashed border-gray-300 dark:border-gray-600 flex items-center justify-center group-hover:border-orange-500 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8" viewBox="0 0 24 24"
                                fill="none">
                                <circle opacity="0.5" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="1.5"></circle>
                                <path d="M15 12L12 12M12 12L9 12M12 12L12 9M12 12L12 15" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round"></path>
                            </svg>
                        </div>
                        <span class="text-xs font-medium text-gray-700 dark:text-gray-300">{{ __('ui.new') }}</span>
                    </a>
                @endif
                <!-- Archived Stories Icon -->
                @if (auth()->check() && auth()->id() === $user_id)
                    @php
                        $archivedStoriesCount = auth()->user()->stories()->where('is_archived', true)->count();
                    @endphp
                    <a href="{{ route('stories.archived') }}"
                        class="flex flex-col items-center gap-2 flex-shrink-0 cursor-pointer relative group">
                        <div
                            class="w-[80px] h-[80px] rounded-full bg-gray-100 dark:bg-gray-800 border-2 border-gray-200 dark:border-gray-700 flex items-center justify-center group-hover:border-orange-500 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8" viewBox="0 0 24 24"
                                fill="none">
                                <circle opacity="0.5" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="1.5" />
                                <path d="M12 8V12L14.5 14.5" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <span
                            class="text-xs font-medium text-gray-700 dark:text-gray-300">{{ __('ui.archive') }}</span>
                        @if ($archivedStoriesCount > 0)
                            <span
                                class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">
                                {{ $archivedStoriesCount > 9 ? '9+' : $archivedStoriesCount }}
                            </span>
                        @endif
                    </a>
                @endif
                <!-- Highlights -->
                @forelse($highlights ?? [] as $highlight)
                    @if (auth()->check() && auth()->id() === $user_id)
                        <a href="{{ route('highlights.show', $highlight->id) }}"
                            class="flex flex-col items-center gap-2 flex-shrink-0 cursor-pointer">
                            <div
                                class="w-[80px] h-[80px] rounded-full p-[3px] bg-gradient-to-tr from-orange-400 via-pink-500 to-purple-600">
                                <div class="w-full h-full rounded-full overflow-hidden">
                                    <img src="{{ $highlight->cover_image_url }}" alt="{{ $highlight->name }}"
                                        class="w-full h-full object-cover">
                                </div>
                            </div>
                            <span
                                class="text-xs font-medium text-gray-700 dark:text-gray-300 truncate max-w-[80px]">{{ $highlight->name }}</span>
                        </a>
                    @else
                        @php
                            $highlightStoryIds = $highlight->stories->pluck('id')->toArray();
                        @endphp
                        <button type="button" onclick="event.preventDefault(); openHighlightStories({{ json_encode($highlightStoryIds) }})"
                            class="flex flex-col items-center gap-2 flex-shrink-0 cursor-pointer text-left">
                            <div
                                class="w-[80px] h-[80px] rounded-full p-[3px] bg-gradient-to-tr from-orange-400 via-pink-500 to-purple-600">
                                <div class="w-full h-full rounded-full overflow-hidden">
                                    <img src="{{ $highlight->cover_image_url }}" alt="{{ $highlight->name }}"
                                        class="w-full h-full object-cover">
                                </div>
                            </div>
                            <span
                                class="text-xs font-medium text-gray-700 dark:text-gray-300 truncate max-w-[80px]">{{ $highlight->name }}</span>
                        </button>
                    @endif
                @empty
                    @if (auth()->check() && auth()->id() === $user_id)
                        <a href="{{ route('highlights.create') }}"
                            class="flex flex-col items-center gap-2 flex-shrink-0 cursor-pointer">
                            <div class="w-[80px] h-[80px] rounded-full p-[3px] bg-gray-200 dark:bg-gray-700">
                                <div
                                    class="w-full h-full rounded-full overflow-hidden flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8" viewBox="0 0 24 24"
                                        fill="none">
                                        <path
                                            d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z"
                                            stroke="currentColor" stroke-width="1.5" />
                                    </svg>
                                </div>
                            </div>
                            <span
                                class="text-xs font-medium text-gray-700 dark:text-gray-300">{{ __('ui.featured') }}</span>
                        </a>
                    @endif
                @endforelse
            </div>
        @endif

        <!-- Tabs -->
        @if (!($isPrivate && !$isFollowing && auth()->check() && auth()->id() !== $user_id))
            <div class="border-t border-gray-200 dark:border-gray-800 flex justify-center gap-8">
                <a href="{{ route('profile.show', $user->username) }}?tab=posts"
                    class="flex items-center gap-2 px-4 py-3 text-xs font-semibold tracking-wider uppercase border-t-2 {{ $tab === 'posts' ? 'border-orange-500 -mt-px text-orange-500' : 'border-transparent -mt-px text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }} transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4" viewBox="0 0 24 24" fill="none">
                        <path
                            d="M3 10C3 6.22876 3 4.34315 4.17157 3.17157C5.34315 2 7.22876 2 11 2H13C16.7712 2 18.6569 2 19.8284 3.17157C21 4.34315 21 6.22876 21 10V14C21 17.7712 21 19.6569 19.8284 20.8284C18.6569 22 16.7712 22 13 22H11C7.22876 22 5.34315 22 4.17157 20.8284C3 19.6569 3 17.7712 3 14V10Z"
                            stroke="currentColor" stroke-width="1.5" />
                        <path opacity="0.5"
                            d="M6 12C6 10.5858 6 9.87868 6.43934 9.43934C6.87868 9 7.58579 9 9 9H15C16.4142 9 17.1213 9 17.5607 9.43934C18 9.87868 18 10.5858 18 12V16C18 17.4142 18 18.1213 17.5607 18.5607C17.1213 19 16.4142 19 15 19H9C7.58579 19 6.87868 19 6.43934 18.5607C6 18.1213 6 17.4142 6 16V12Z"
                            stroke="currentColor" stroke-width="1.5" />
                        <path opacity="0.5" d="M7 6H12" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" />
                    </svg>
                    <span>{{ __('ui.posts') }}</span>
                </a>
                <a href="{{ route('profile.show', $user->username) }}?tab=video"
                    class="flex items-center gap-2 px-4 py-3 text-xs font-semibold tracking-wider uppercase border-t-2 {{ $tab === 'video' ? 'border-orange-500 -mt-px text-orange-500' : 'border-transparent -mt-px text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }} transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4" viewBox="0 0 24 24" fill="none">
                        <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" />
                        <path opacity="0.5" d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.97715 2 12.5 2"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-dasharray="4 3" />
                        <path
                            d="M15.4137 10.941C16.1954 11.4026 16.1954 12.5974 15.4137 13.059L10.6935 15.8458C9.93371 16.2944 9 15.7105 9 14.7868L9 9.21316C9 8.28947 9.93371 7.70561 10.6935 8.15419L15.4137 10.941Z"
                            stroke="currentColor" stroke-width="1.5" />
                    </svg>
                    <span>{{ __('ui.video') }}</span>
                </a>
                @if (auth()->check() && auth()->id() === $user_id)
                    <a href="{{ route('profile.show', $user->username) }}?tab=saved"
                        class="flex items-center gap-2 px-4 py-3 text-xs font-semibold tracking-wider uppercase border-t-2 {{ $tab === 'saved' ? 'border-orange-500 -mt-px text-orange-500' : 'border-transparent -mt-px text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }} transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M21 16.0909V11.0975C21 6.80891 21 4.6646 19.682 3.3323C18.364 2 16.2426 2 12 2C7.75736 2 5.63604 2 4.31802 3.3323C3 4.6646 3 6.80891 3 11.0975V16.0909C3 19.1875 3 20.7358 3.73411 21.4123C4.08421 21.735 4.52615 21.9377 4.99692 21.9915C5.98402 22.1045 7.13673 21.0849 9.44216 19.0458C10.4612 18.1445 10.9708 17.6938 11.5603 17.5751C11.8506 17.5166 12.1494 17.5166 12.4397 17.5751C13.0292 17.6938 13.5388 18.1445 14.5578 19.0458C16.8633 21.0849 18.016 22.1045 19.0031 21.9915C19.4739 21.9377 19.9158 21.735 20.2659 21.4123C21 20.7358 21 19.1875 21 16.0909Z"
                                stroke="currentColor" stroke-width="1.5" />
                            <path opacity="0.5" d="M15 6H9" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" />
                        </svg>
                        <span>{{ __('ui.saved') }}</span>
                    </a>
                    <a href="{{ route('collections.index') }}"
                        class="flex items-center gap-2 px-4 py-3 text-xs font-semibold tracking-wider uppercase border-t-2 {{ request()->routeIs('collections.*') ? 'border-orange-500 -mt-px text-orange-500' : 'border-transparent -mt-px text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }} transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4" viewBox="0 0 24 24" fill="none">
                            <path d="M21 16.0909V11.0975C21 6.80891 21 4.6646 19.682 3.3323C18.364 2 16.2426 2 12 2C7.75736 2 5.63604 2 4.31802 3.3323C3 4.6646 3 6.80891 3 11.0975V16.0909C3 19.1875 3 20.7358 3.73411 21.4123C4.08421 21.735 4.52615 21.9377 4.99692 21.9915C5.98402 22.1045 7.13673 21.0849 9.44216 19.0458C10.4612 18.1445 10.9708 17.6938 11.5603 17.5751C11.8506 17.5166 12.1494 17.5166 12.4397 17.5751C13.0292 17.6938 13.5388 18.1445 14.5578 19.0458C16.8633 21.0849 18.016 22.1045 19.0031 21.9915C19.4739 21.9377 19.9158 21.735 20.2659 21.4123C21 20.7358 21 19.1875 21 16.0909Z" stroke="currentColor" stroke-width="1.5"/>
                            <path opacity="0.5" d="M15 6H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                        <span>{{ __('ui.collections') }}</span>
                    </a>
                @endif
                <a href="{{ route('profile.show', $user->username) }}?tab=tagged"
                    class="flex items-center gap-2 px-4 py-3 text-xs font-semibold tracking-wider uppercase border-t-2 {{ $tab === 'tagged' ? 'border-orange-500 -mt-px text-orange-500' : 'border-transparent -mt-px text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }} transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4" viewBox="0 0 24 24" fill="none">
                        <circle cx="9" cy="9" r="2" stroke="currentColor" stroke-width="1.5" />
                        <path
                            d="M13 15C13 16.1046 13 17 9 17C5 17 5 16.1046 5 15C5 13.8954 6.79086 13 9 13C11.2091 13 13 13.8954 13 15Z"
                            stroke="currentColor" stroke-width="1.5" />
                        <path opacity="0.5"
                            d="M2 12C2 8.22876 2 6.34315 3.17157 5.17157C4.34315 4 6.22876 4 10 4H14C17.7712 4 19.6569 4 20.8284 5.17157C22 6.34315 22 8.22876 22 12C22 15.7712 22 17.6569 20.8284 18.8284C19.6569 20 17.7712 20 14 20H10C6.22876 20 4.34315 20 3.17157 18.8284C2 17.6569 2 15.7712 2 12Z"
                            stroke="currentColor" stroke-width="1.5" />
                        <path d="M19 12H15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        <path d="M19 9H14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        <path opacity="0.9" d="M19 15H16" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" />
                    </svg>
                    <span>{{ __('ui.tagged') }}</span>
                </a>
            </div>
        @endif

        <!-- Posts Grid -->
        @if ($isPrivate && !$isFollowing && auth()->check() && auth()->id() !== $user_id)
            <!-- Profilo privato - non mostriamo i post -->
            <div class="text-center py-16">
                <div
                    class="bg-gradient-to-br from-orange-100 to-pink-100 dark:from-orange-900/30 dark:to-pink-900/30 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-lock text-4xl text-orange-400"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ __('ui.private_profile') }}</h2>
                <p class="text-gray-500 dark:text-gray-400">{{ __('ui.follow_to_see') }}</p>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mt-6">
                @if ($tab === 'saved' && auth()->check() && auth()->id() === $user_id)
                    @forelse($savedPosts as $bookmark)
                        @php $post = $bookmark->post ?? null; @endphp
                        @if ($post)
                            <div class="break-inside-avoid">
                                <a href="{{ route('posts.show', $post->id) }}"
                                    class="block aspect-[3/4] relative overflow-hidden rounded-xl group">
                                    @if ($post->image_type === 'video')
                                        <!-- Video Post -->
                                        <video src="{{ asset('storage/' . $post->image_path) }}"
                                            class="w-full h-full object-cover"></video>
                                        <div
                                            class="absolute top-2 right-2 bg-black/50 text-white rounded-full p-1 flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4"
                                                viewBox="0 0 24 24" fill="none">
                                                <path
                                                    d="M20.4086 9.35258C22.5305 10.5065 22.5305 13.4935 20.4086 14.6474L7.59662 21.6145C5.53435 22.736 3 21.2763 3 18.9671L3 5.0329C3 2.72368 5.53435 1.26402 7.59661 2.38548L20.4086 9.35258Z"
                                                    stroke="currentColor" stroke-width="1.5" />
                                            </svg>
                                        </div>
                                        @if ($post->video_duration)
                                            <div
                                                class="absolute bottom-2 right-2 bg-black/50 text-white rounded px-2 py-0.5 text-xs font-semibold">
                                                {{ $post->formatted_video_duration }}
                                            </div>
                                        @endif
                                    @elseif($post->is_carousel && $post->carousel_images)
                                        <!-- Carousel Post -->
                                        <div class="relative w-full h-full">
                                            <img src="{{ $post->carousel_first_image }}" alt="Post"
                                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">

                                            <!-- Multiple Images Icon -->
                                            <div
                                                class="absolute top-2 right-2 bg-black/50 text-white rounded-full px-2 py-0.5 flex items-center gap-1 text-xs font-semibold">
                                                <i class="fas fa-images text-[10px]"></i>
                                                {{ $post->carousel_count }}
                                            </div>
                                        </div>
                                    @else
                                        <!-- Single Image Post -->
                                        <img src="{{ asset('storage/' . $post->image_path) }}" alt="Post"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                    @endif
                                    <div
                                        class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-4 text-white font-semibold">
                                        <span class="flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M12 5.50098L14 7.5004"></path>
                                                <path
                                                    d="M8.96173 18.9109L9.42605 18.3219L8.96173 18.9109ZM12 5.50063L11.4596 6.02073C11.601 6.16763 11.7961 6.25063 12 6.25063C12.2039 6.25063 12.399 6.16763 12.5404 6.02073L12 5.50063ZM15.0383 18.9109L15.5026 19.4999L15.0383 18.9109ZM9.42605 18.3219C7.91039 17.1271 6.25307 15.9603 4.93829 14.4798C3.64922 13.0282 2.75 11.3345 2.75 9.1371H1.25C1.25 11.8026 2.3605 13.8361 3.81672 15.4758C5.24723 17.0866 7.07077 18.3752 8.49742 19.4999L9.42605 18.3219ZM2.75 9.1371C2.75 6.98623 3.96537 5.18252 5.62436 4.42419C7.23607 3.68748 9.40166 3.88258 11.4596 6.02073L12.5404 4.98053C10.0985 2.44352 7.26409 2.02539 5.00076 3.05996C2.78471 4.07292 1.25 6.42503 1.25 9.1371H2.75ZM8.49742 19.4999C9.00965 19.9037 9.55954 20.3343 10.1168 20.6599C10.6739 20.9854 11.3096 21.25 12 21.25V19.75C11.6904 19.75 11.3261 19.6293 10.8736 19.3648C10.4213 19.1005 9.95208 18.7366 9.42605 18.3219L8.49742 19.4999ZM15.5026 19.4999C16.9292 18.3752 18.7528 17.0866 20.1833 15.4758C21.6395 13.8361 22.75 11.8026 22.75 9.1371H21.25C21.25 11.3345 20.3508 13.0282 19.0617 14.4798C17.7469 15.9603 16.0896 17.1271 14.574 18.3219L15.5026 19.4999ZM22.75 9.1371C22.75 6.42503 21.2153 4.07292 18.9992 3.05996C16.7359 2.02539 13.9015 2.44352 11.4596 4.98053L12.5404 6.02073C14.5983 3.88258 16.7639 3.68748 18.3756 4.42419C20.0346 5.18252 21.25 6.98623 21.25 9.1371H22.75ZM14.574 18.3219C14.0479 18.7366 13.5787 19.1005 13.1264 19.3648C12.6739 19.6293 12.3096 19.75 12 19.75V21.25C12.6904 21.25 13.3261 20.9854 13.8832 20.6599C14.4405 20.3343 14.9903 19.9037 15.5026 19.4999L14.574 18.3219Z">
                                                </path>
                                            </svg>
                                            {{ $post->likes_count }}</span>
                                        <span class="flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5"
                                                viewBox="0 0 24 24" fill="none">
                                                <path
                                                    d="M13.0867 21.3877L13.7321 21.7697L13.0867 21.3877ZM13.6288 20.4718L12.9833 20.0898L13.6288 20.4718ZM10.3712 20.4718L9.72579 20.8539H9.72579L10.3712 20.4718ZM10.9133 21.3877L11.5587 21.0057L10.9133 21.3877ZM2.3806 15.9134L3.07351 15.6264V15.6264L2.3806 15.9134ZM7.78958 18.9915L7.77666 19.7413L7.78958 18.9915ZM5.08658 18.6194L4.79957 19.3123H4.79957L5.08658 18.6194ZM21.6194 15.9134L22.3123 16.2004V16.2004L21.6194 15.9134ZM16.2104 18.9915L16.1975 18.2416L16.2104 18.9915ZM18.9134 18.6194L19.2004 19.3123H19.2004L18.9134 18.6194ZM19.6125 2.7368L19.2206 3.37628L19.6125 2.7368ZM21.2632 4.38751L21.9027 3.99563V3.99563L21.2632 4.38751ZM4.38751 2.7368L3.99563 2.09732V2.09732L4.38751 2.7368ZM2.7368 4.38751L2.09732 3.99563H2.09732L2.7368 4.38751ZM9.40279 19.2098L9.77986 18.5615L9.77986 18.5615L9.40279 19.2098ZM13.7321 21.7697L14.2742 20.8539L12.9833 20.0898L12.4412 21.0057L13.7321 21.7697ZM9.72579 20.8539L10.2679 21.7697L11.5587 21.0057L11.0166 20.0898L9.72579 20.8539ZM12.4412 21.0057C12.2485 21.3313 11.7515 21.3313 11.5587 21.0057L10.2679 21.7697C11.0415 23.0767 12.9585 23.0767 13.7321 21.7697L12.4412 21.0057ZM10.5 2.75H13.5V1.25H10.5V2.75ZM21.25 10.5V11.5H22.75V10.5H21.25ZM2.75 11.5V10.5H1.25V11.5H2.75ZM1.25 11.5C1.25 12.6546 1.24959 13.5581 1.29931 14.2868C1.3495 15.0223 1.45323 15.6344 1.68769 16.2004L3.07351 15.6264C2.92737 15.2736 2.84081 14.8438 2.79584 14.1847C2.75041 13.5189 2.75 12.6751 2.75 11.5H1.25ZM7.8025 18.2416C6.54706 18.2199 5.88923 18.1401 5.37359 17.9265L4.79957 19.3123C5.60454 19.6457 6.52138 19.7197 7.77666 19.7413L7.8025 18.2416ZM1.68769 16.2004C2.27128 17.6093 3.39066 18.7287 4.79957 19.3123L5.3736 17.9265C4.33223 17.4951 3.50486 16.6678 3.07351 15.6264L1.68769 16.2004ZM21.25 11.5C21.25 12.6751 21.2496 13.5189 21.2042 14.1847C21.1592 14.8438 21.0726 15.2736 20.9265 15.6264L22.3123 16.2004C22.5468 15.6344 22.6505 15.0223 22.7007 14.2868C22.7504 13.5581 22.75 12.6546 22.75 11.5H21.25ZM16.2233 19.7413C17.4786 19.7197 18.3955 19.6457 19.2004 19.3123L18.6264 17.9265C18.1108 18.1401 17.4529 18.2199 16.1975 18.2416L16.2233 19.7413ZM20.9265 15.6264C20.4951 16.6678 19.6678 17.4951 18.6264 17.9265L19.2004 19.3123C20.6093 18.7287 21.7287 17.6093 22.3123 16.2004L20.9265 15.6264ZM13.5 2.75C15.1512 2.75 16.337 2.75079 17.2619 2.83873C18.1757 2.92561 18.7571 3.09223 19.2206 3.37628L20.0044 2.09732C19.2655 1.64457 18.4274 1.44279 17.4039 1.34547C16.3915 1.24921 15.1222 1.25 13.5 1.25V2.75ZM22.75 10.5C22.75 8.87781 22.7508 7.6085 22.6545 6.59611C22.5572 5.57256 22.3554 4.73445 21.9027 3.99563L20.6237 4.77938C20.9078 5.24291 21.0744 5.82434 21.1613 6.73809C21.2492 7.663 21.25 8.84876 21.25 10.5H22.75ZM19.2206 3.37628C19.7925 3.72672 20.2733 4.20752 20.6237 4.77938L21.9027 3.99563C21.4286 3.22194 20.7781 2.57144 20.0044 2.09732L19.2206 3.37628ZM10.5 1.25C8.87781 1.25 7.6085 1.24921 6.59611 1.34547C5.57256 1.44279 4.73445 1.64457 3.99563 2.09732L4.77938 3.37628C5.24291 3.09223 5.82434 2.92561 6.73809 2.83873C7.663 2.75079 8.84876 2.75 10.5 2.75V1.25ZM2.75 10.5C2.75 8.84876 2.75079 7.663 2.83873 6.73809C2.92561 5.82434 3.09223 5.24291 3.37628 4.77938L2.09732 3.99563C1.64457 4.73445 1.44279 5.57256 1.34547 6.59611C1.24921 7.6085 1.25 8.87781 1.25 10.5H2.75ZM3.99563 2.09732C3.22194 2.57144 2.57144 3.22194 2.09732 3.99563L3.37628 4.77938C3.72672 4.20752 4.20752 3.72672 4.77938 3.37628L3.99563 2.09732ZM11.0166 20.0898C10.8136 19.7468 10.6354 19.4441 10.4621 19.2063C10.2795 18.9559 10.0702 18.7304 9.77986 18.5615L9.02572 19.8582C9.07313 19.8857 9.13772 19.936 9.24985 20.0898C9.37122 20.2564 9.50835 20.4865 9.72579 20.8539L11.0166 20.0898ZM7.77666 19.7413C8.21575 19.7489 8.49387 19.7545 8.70588 19.7779C8.90399 19.7999 8.98078 19.832 9.02572 19.8582L9.77986 18.5615C9.4871 18.3912 9.18246 18.3215 8.87097 18.287C8.57339 18.2541 8.21375 18.2487 7.8025 18.2416L7.77666 19.7413ZM14.2742 20.8539C14.4916 20.4865 14.6287 20.2564 14.7501 20.0898C14.8622 19.936 14.9268 19.8857 14.9742 19.8582L14.2201 18.5615C13.9298 18.7304 13.7204 18.9559 13.5379 19.2063C13.3646 19.4441 13.1864 19.7468 12.9833 20.0898L14.2742 20.8539ZM16.1975 18.2416C15.7862 18.2487 15.4266 18.2541 15.129 18.287C14.8175 18.3215 14.5129 18.3912 14.2201 18.5615L14.9742 19.8582C15.0192 19.832 15.096 19.7999 15.2941 19.7779C15.5061 19.7545 15.7842 19.7489 16.2233 19.7413L16.1975 18.2416Z"
                                                    fill="currentColor" />
                                                <path opacity="0.5" d="M8 11H8.009M11.991 11H12M15.991 11H16"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                            {{ $post->comments_count }}</span>
                                    </div>
                                </a>
                            </div>
                        @endif
                    @empty
                        <div class="col-span-full text-center py-16">
                            <div
                                class="bg-gradient-to-br from-orange-100 to-pink-100 dark:from-orange-900/30 dark:to-pink-900/30 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-bookmark text-4xl text-orange-400"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
                                {{ __('ui.no_saved_posts') }}</h2>
                            <p class="text-gray-500 dark:text-gray-400 mb-6">{{ __('ui.no_saved_posts_desc') }}</p>
                        </div>
                    @endforelse
                @elseif($tab === 'tagged')
                    <div class="col-span-full text-center py-16">
                        <div
                            class="bg-gradient-to-br from-orange-100 to-pink-100 dark:from-orange-900/30 dark:to-pink-900/30 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-id-card text-4xl text-orange-400"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
                            {{ __('ui.no_tagged_posts') }}</h2>
                        <p class="text-gray-500 dark:text-gray-400">{{ __('ui.no_tagged_posts_desc') }}</p>
                    </div>
                @else
                    @forelse($posts as $post)
                        <div class="break-inside-avoid">
                            <a href="{{ route('posts.show', $post->id) }}"
                                class="block aspect-[3/4] relative overflow-hidden rounded-xl group">
                                @if ($post->image_type === 'video')
                                    <!-- Video Post -->
                                    <video src="{{ asset('storage/' . $post->image_path) }}"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"></video>
                                    <div
                                        class="absolute top-2 right-2 bg-black/50 text-white rounded-full px-2.5 py-0.5 flex items-center gap-1">
                                        <i class="fas fa-play text-xs"></i>
                                    </div>
                                    @if ($post->video_duration)
                                        <div
                                            class="absolute bottom-2 right-2 bg-black/50 text-white rounded px-2 py-0.5 text-xs font-semibold">
                                            {{ $post->formatted_video_duration }}
                                        </div>
                                    @endif
                                @elseif($post->is_carousel && $post->carousel_images)
                                    <!-- Carousel Post -->
                                    <div class="relative w-full h-full">
                                        <img src="{{ $post->carousel_first_image }}" alt="Post"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">

                                        <!-- Multiple Images Icon -->
                                        <div
                                            class="absolute top-2 right-2 bg-black/50 text-white rounded-full px-2 py-1.5 flex items-center gap-1 text-xs font-semibold">
                                            <i class="fas fa-images text-[10px]"></i>
                                            {{ $post->carousel_count }}
                                        </div>
                                    </div>
                                @else
                                    <!-- Single Image Post -->
                                    <img src="{{ asset('storage/' . $post->image_path) }}" alt="Post"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                @endif
                                <div
                                    class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-4 text-white font-semibold">
                                    <span class="flex items-center gap-1"><i class="fas fa-heart"></i>
                                        {{ $post->likes_count }}</span>
                                    <span class="flex items-center gap-1"><i class="fas fa-comment"></i>
                                        {{ $post->comments_count }}</span>
                                </div>
                            </a>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-16">
                            <div
                                class="bg-gradient-to-br from-orange-100 to-pink-100 dark:from-orange-900/30 dark:to-pink-900/30 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-camera text-4xl text-orange-400"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
                                {{ $tab === 'video' ? __('ui.no_videos_yet') : __('ui.no_posts_yet') }}</h2>
                            @if (auth()->check() && auth()->id() === $user_id)
                                <p class="text-gray-500 dark:text-gray-400 mb-6">
                                    {{ $tab === 'video' ? __('ui.share_first_video') : __('ui.share_first_photo') }}
                                </p>
                                <a href="{{ route('posts.create') }}"
                                    class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full font-medium hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg">
                                    <i class="fas fa-plus"></i>
                                    {{ $tab === 'video' ? __('ui.share_video') : __('ui.share_photo') }}
                                </a>
                            @endif
                        </div>
                    @endforelse
                @endif
            </div>
        @endif
    @endif
</x-layout>
