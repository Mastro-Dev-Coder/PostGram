<x-layout title="{{ __('ui.stats') }}">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ __('ui.stats') }}</h1>
            <p class="text-gray-500 dark:text-gray-400">{{ __('ui.stats_subtitle') ?? 'I tuoi numeri in tempo reale' }}</p>
        </div>
        <form action="{{ route('stats') }}" method="GET" class="flex gap-2">
            <select name="period" onchange="this.form.submit()"
                class="px-4 py-2 border border-gray-200 dark:border-gray-700 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500">
                <option value="7" {{ $period == 7 ? 'selected' : '' }}>Ultimi 7 giorni</option>
                <option value="30" {{ $period == 30 ? 'selected' : '' }}>Ultimi 30 giorni</option>
                <option value="90" {{ $period == 90 ? 'selected' : '' }}>Ultimi 90 giorni</option>
                <option value="365" {{ $period == 365 ? 'selected' : '' }}>Tutto il tempo</option>
            </select>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 rounded-xl bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center"><i class="fas fa-camera text-orange-500"></i></div>
                <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalPosts }}</span>
            </div>
            <p class="text-xs text-gray-500">Post</p>
        </div>
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center"><i class="fas fa-users text-blue-500"></i></div>
                <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalFollowers }}</span>
            </div>
            <p class="text-xs text-gray-500">Follower</p>
        </div>
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 rounded-xl bg-green-100 dark:bg-green-900/30 flex items-center justify-center"><i class="fas fa-user-plus text-green-500"></i></div>
                <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalFollowing }}</span>
            </div>
            <p class="text-xs text-gray-500">Seguiti</p>
        </div>
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 rounded-xl bg-red-100 dark:bg-red-900/30 flex items-center justify-center"><i class="fas fa-heart text-red-500"></i></div>
                <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalLikes }}</span>
            </div>
            <p class="text-xs text-gray-500">Like ricevuti</p>
        </div>
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 rounded-xl bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center"><i class="fas fa-eye text-purple-500"></i></div>
                <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $profileVisitsTotal }}</span>
            </div>
            <p class="text-xs text-gray-500">Visite profilo</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm lg:col-span-2">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Andamento giornaliero</h3>
            @php $maxVal = max($dailyData->max(fn($d) => $d['likes'] + $d['comments'] + $d['visits']), 1); @endphp
            <div class="h-56 flex items-end gap-1.5">
                @foreach ($dailyData as $date => $data)
                    @php
                        $total = $data['likes'] + $data['comments'] + $data['visits'];
                        $h = max(($total / $maxVal) * 100, 3);
                        $label = \Carbon\Carbon::parse($date)->locale('it')->isoFormat('DD MMM');
                    @endphp
                    <div class="flex-1 flex flex-col items-center gap-1 group relative">
                        <div class="w-full bg-gradient-to-t from-orange-500 to-pink-500 rounded-t transition-all group-hover:opacity-80" style="height: {{ $h }}%"></div>
                        <span class="text-[10px] text-gray-400 -rotate-45 origin-left whitespace-nowrap">{{ $label }}</span>
                        <div class="absolute -top-8 hidden group-hover:flex bg-gray-900 text-white text-xs px-2 py-1 rounded whitespace-nowrap z-10">
                            {{ $data['likes'] }} like · {{ $data['comments'] }} commenti · {{ $data['visits'] }} visite
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Visite profilo</h3>
            <div class="text-center py-6">
                <div class="text-5xl font-bold text-purple-500 mb-2">{{ $profileVisitsPeriod }}</div>
                <p class="text-sm text-gray-500">visite nel periodo</p>
            </div>
            @if ($isPremium)
                <div class="mt-4 space-y-2 max-h-60 overflow-y-auto">
                    @forelse ($visitors as $v)
                        <a href="{{ route('profile.show', $v->visitor->username) }}" class="flex items-center gap-3 p-2 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800">
                            <img src="{{ $v->visitor->avatar_url }}" class="w-8 h-8 rounded-full object-cover">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium truncate">{{ $v->visitor->name }}</p>
                                <p class="text-xs text-gray-400">@ {{ $v->visitor->username }}</p>
                            </div>
                            <span class="text-[10px] text-gray-400">{{ $v->visited_at->diffForHumans() }}</span>
                        </a>
                    @empty
                        <p class="text-sm text-gray-400 text-center py-4">Nessuna visita recente</p>
                    @endforelse
                </div>
            @else
                <div class="mt-4 bg-gradient-to-br from-orange-50 to-pink-50 dark:from-gray-800 dark:to-gray-900 rounded-xl p-4 text-center">
                    <i class="fas fa-crown text-2xl text-orange-500 mb-2"></i>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white mb-1">Vedi chi visita il tuo profilo</p>
                    <p class="text-xs text-gray-500 mb-3">Passa a Premium per vedere chi ha visualizzato il tuo profilo</p>
                    <a href="{{ route('subscriptions.index') }}" class="inline-block bg-gradient-to-r from-orange-500 to-pink-500 text-white text-sm font-semibold px-6 py-2 rounded-full hover:opacity-90 transition">Abbonati ora</a>
                </div>
            @endif
        </div>
    </div>

    @if ($subscription)
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-orange-500 to-pink-500 flex items-center justify-center">
                        <i class="fas fa-crown text-white text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            Piano {{ ucfirst($subscription->plan) }}
                        </h3>
                        <p class="text-sm text-gray-500">
                            @if ($subscription->ends_at)
                                Scade il {{ $subscription->ends_at->format('d/m/Y') }}
                            @else
                                Illimitato
                            @endif
                            · {{ ucfirst($subscription->status) }}
                        </p>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">Attivo</span>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Top post</h3>
            <div class="space-y-3">
                @forelse($topPosts as $i => $post)
                    <a href="{{ route('posts.show', $post->id) }}" class="flex items-center gap-3 p-2 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                        <span class="text-lg font-bold text-gray-300 w-6">#{{ $i + 1 }}</span>
                        @if ($post->image_type === 'video')
                            <video src="{{ asset('storage/' . $post->image_path) }}" class="w-14 h-14 rounded-lg object-cover" muted></video>
                        @else
                            <img src="{{ asset('storage/' . $post->image_path) }}" class="w-14 h-14 rounded-lg object-cover">
                        @endif
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium truncate">{{ $post->caption_with_mentions ?? 'Senza didascalia' }}</p>
                            <p class="text-xs text-gray-400"><i class="fas fa-heart text-red-500 mr-1"></i>{{ $post->likes_count }} · <i class="fas fa-comment text-blue-500 mr-1"></i>{{ $post->comments_count }}</p>
                        </div>
                        <i class="fas fa-chevron-right text-gray-300"></i>
                    </a>
                @empty
                    <p class="text-sm text-gray-400 text-center py-6">Nessun post ancora</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Riepilogo</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-800">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Like ricevuti</span>
                    <span class="text-sm font-semibold">{{ $totalLikes }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-800">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Commenti ricevuti</span>
                    <span class="text-sm font-semibold">{{ $totalComments }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-800">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Visite profilo (periodo)</span>
                    <span class="text-sm font-semibold">{{ $profileVisitsPeriod }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-800">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Visite profilo (totale)</span>
                    <span class="text-sm font-semibold">{{ $profileVisitsTotal }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-800">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Follower</span>
                    <span class="text-sm font-semibold">{{ $totalFollowers }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-800">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Seguiti</span>
                    <span class="text-sm font-semibold">{{ $totalFollowing }}</span>
                </div>
                <div class="flex justify-between items-center py-2">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Andamento like</span>
                    <span class="text-sm font-semibold {{ $likesChange >= 0 ? 'text-green-500' : 'text-red-500' }}">
                        <i class="fas fa-{{ $likesChange >= 0 ? 'arrow-up' : 'arrow-down' }} mr-1"></i>{{ abs($likesChange) }}%
                    </span>
                </div>
            </div>
        </div>
    </div>
</x-layout>
