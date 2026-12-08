<x-admin-layout title="{{ __('ui.reports_management') }}">
    {{-- Header Section --}}
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ __('ui.reports_title') }}</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">{{ __('ui.reports_subtitle') }}</p>
            </div>

            {{-- Stats Cards --}}
            <div class="flex gap-4">
                @php
                    $pendingCount = $reports->total() > 0 ? $reports->where('status', 'pending')->count() : 0;
                    $resolvedCount = $reports->total() > 0 ? $reports->where('status', 'resolved')->count() : 0;
                    $dismissedCount = $reports->total() > 0 ? $reports->where('status', 'dismissed')->count() : 0;
                @endphp
                <div
                    class="bg-gradient-to-br from-yellow-500 to-orange-500 rounded-2xl p-4 text-white shadow-lg shadow-orange-500/20">
                    <p class="text-3xl font-bold">{{ $pendingCount }}</p>
                    <p class="text-sm opacity-90">{{ __('ui.pending') }}</p>
                </div>
                <div
                    class="bg-gradient-to-br from-green-500 to-emerald-500 rounded-2xl p-4 text-white shadow-lg shadow-green-500/20">
                    <p class="text-3xl font-bold">{{ $resolvedCount }}</p>
                    <p class="text-sm opacity-90">{{ __('ui.resolved') }}</p>
                </div>
                <div
                    class="bg-gradient-to-br from-gray-500 to-gray-600 rounded-2xl p-4 text-white shadow-lg shadow-gray-500/20">
                    <p class="text-3xl font-bold">{{ $dismissedCount }}</p>
                    <p class="text-sm opacity-90">{{ __('ui.dismissed') }}</p>
                </div>
            </div>
        </div>

        {{-- Filters --}}
        <div
            class="flex flex-wrap items-center gap-4 p-4 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="flex items-center gap-2 text-gray-500">
                <i class="fas fa-filter"></i>
                <span class="text-sm font-medium">{{ __('ui.filter') }}</span>
            </div>
            <form action="{{ route('admin.reports') }}" method="GET" class="flex gap-2 flex-wrap">
                <a href="{{ route('admin.reports', ['status' => 'all']) }}"
                    class="px-4 py-2 rounded-xl text-sm font-medium transition-all
                    {{ !request('status') || request('status') === 'all'
                        ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/30'
                        : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' }}">
                    {{ __('ui.all_female') }}
                </a>
                <a href="{{ route('admin.reports', ['status' => 'pending']) }}"
                    class="px-4 py-2 rounded-xl text-sm font-medium transition-all
                    {{ request('status') === 'pending'
                        ? 'bg-yellow-500 text-white shadow-lg shadow-yellow-500/30'
                        : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' }}">
                    <i class="fas fa-clock mr-1"></i>{{ __('ui.pending') }}
                </a>
                <a href="{{ route('admin.reports', ['status' => 'resolved']) }}"
                    class="px-4 py-2 rounded-xl text-sm font-medium transition-all
                    {{ request('status') === 'resolved'
                        ? 'bg-green-500 text-white shadow-lg shadow-green-500/30'
                        : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' }}">
                    <i class="fas fa-check-circle mr-1"></i>{{ __('ui.resolved') }}
                </a>
                <a href="{{ route('admin.reports', ['status' => 'dismissed']) }}"
                    class="px-4 py-2 rounded-xl text-sm font-medium transition-all
                    {{ request('status') === 'dismissed'
                        ? 'bg-gray-500 text-white shadow-lg shadow-gray-500/30'
                        : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' }}">
                    <i class="fas fa-times-circle mr-1"></i>{{ __('ui.dismissed') }}
                </a>
            </form>
            <div class="ml-auto flex items-center gap-2 text-gray-500">
                <i class="fas fa-list"></i>
                <span class="text-sm">{{ $reports->total() }} {{ __('ui.reports') }}</span>
            </div>
        </div>
    </div>

    {{-- Reports List --}}
    <div class="space-y-4">
        @forelse($reports as $report)
            <div
                class="group relative bg-white dark:bg-gray-800 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 dark:border-gray-700 overflow-hidden">
                {{-- Status indicator bar --}}
                <div
                    class="absolute left-0 top-0 bottom-0 w-1.5 
                    {{ $report->status === 'pending' ? 'bg-gradient-to-b from-yellow-400 to-orange-500' : '' }}
                    {{ $report->status === 'resolved' ? 'bg-gradient-to-b from-green-400 to-emerald-500' : '' }}
                    {{ $report->status === 'dismissed' ? 'bg-gradient-to-b from-gray-400 to-gray-600' : '' }}">
                </div>

                <div class="p-6 pl-8">
                    {{-- Header --}}
                    <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
                        <div class="flex items-center gap-4">
                            {{-- Reporter --}}
                            <div class="flex items-center gap-3">
                                <div class="relative">
                                    <img src="{{ asset('storage/' . ($report->reporter->profile->avatar ?? 'images/def-avatar.png')) }}"
                                        alt="{{ $report->reporter->name }}"
                                        class="w-12 h-12 rounded-2xl object-cover ring-2 ring-orange-500/20">
                                    <div
                                        class="absolute -bottom-1 -right-1 w-5 h-5 bg-orange-500 rounded-full flex items-center justify-center">
                                        <i class="fas fa-exclamation-triangle text-white text-[10px]"></i>
                                    </div>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white">
                                        {{ $report->reporter->name }}</p>
                                    <p class="text-sm text-gray-500">{{ __('ui.reported') }}</p>
                                </div>
                            </div>

                            {{-- Arrow --}}
                            <div
                                class="hidden sm:flex items-center justify-center w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-full">
                                <i class="fas fa-arrow-right text-gray-400"></i>
                            </div>

                            {{-- Reported User --}}
                            <div class="flex items-center gap-3">
                                <div class="relative">
                                    <img src="{{ asset('storage/' . ($report->reportedUser->profile->avatar ?? 'images/def-avatar.png')) }}"
                                        alt="{{ $report->reportedUser->name }}"
                                        class="w-12 h-12 rounded-2xl object-cover ring-2 ring-red-500/20">
                                    <div
                                        class="absolute -bottom-1 -right-1 w-5 h-5 bg-red-500 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user-flag text-white text-[10px]"></i>
                                    </div>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white">
                                        {{ $report->reportedUser->name }}</p>
                                    <p class="text-sm text-gray-500">{{ __('ui.reported_user') }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Status Badge --}}
                        <div class="flex items-center gap-3">
                            <span
                                class="px-4 py-1.5 rounded-full text-sm font-semibold
                                @if ($report->status === 'pending') bg-gradient-to-r from-yellow-100 to-orange-100 dark:from-yellow-900/30 dark:to-orange-900/30 text-yellow-700 dark:text-yellow-400 ring-1 ring-yellow-500/30
                                @elseif($report->status === 'resolved')
                                    bg-gradient-to-r from-green-100 to-emerald-100 dark:from-green-900/30 dark:to-emerald-900/30 text-green-700 dark:text-green-400 ring-1 ring-green-500/30
                                @else
                                    bg-gradient-to-r from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-600 text-gray-700 dark:text-gray-300 ring-1 ring-gray-500/30 @endif">
                                @if ($report->status === 'pending')
                                    <i class="fas fa-clock mr-1"></i>{{ __('ui.pending') }}
                                @elseif($report->status === 'resolved')
                                    <i class="fas fa-check-circle mr-1"></i>{{ __('ui.resolved') }}
                                @else
                                    <i class="fas fa-times-circle mr-1"></i>{{ __('ui.dismissed') }}
                                @endif
                            </span>
                            <span class="text-sm text-gray-400">{{ $report->created_at->diffForHumans() }}</span>
                        </div>
                    </div>

                    {{-- Report Details --}}
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                        {{-- Reason --}}
                        <div
                            class="p-4 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700/50 dark:to-gray-800/50 rounded-2xl">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-exclamation-circle text-white text-sm"></i>
                                </div>
                                <p class="font-semibold text-gray-900 dark:text-white">{{ __('ui.report_reason') }}</p>
                            </div>
                            <p class="text-gray-600 dark:text-gray-300 text-sm pl-10">{{ $report->reason }}</p>
                        </div>

                        {{-- Custom Message (if any) --}}
                        @if ($report->custom_message)
                            <div
                                class="p-4 bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 rounded-2xl ring-1 ring-blue-500/20">
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-comment-dots text-white text-sm"></i>
                                    </div>
                                    <p class="font-semibold text-blue-900 dark:text-blue-300">{{ __('ui.user_message') }}</p>
                                </div>
                                <p class="text-blue-700 dark:text-blue-400 text-sm pl-10 italic">
                                    "{{ $report->custom_message }}"</p>
                            </div>
                        @endif
                    </div>

                    {{-- Admin Note & Response --}}
                    @if ($report->admin_note || $report->admin_response || $report->status !== 'pending')
                        <div
                            class="mb-6 p-4 bg-gradient-to-br from-orange-50 to-pink-50 dark:from-orange-900/20 dark:to-pink-900/20 rounded-2xl ring-1 ring-orange-500/20">
                            <div class="flex items-center gap-2 mb-3">
                                <div
                                    class="w-8 h-8 bg-gradient-to-br from-orange-500 to-pink-500 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-user-shield text-white text-sm"></i>
                                </div>
                                <p class="font-semibold text-orange-900 dark:text-orange-300">{{ __('ui.admin_actions') }}</p>
                            </div>
                            <div class="space-y-3 pl-10">
                                @if ($report->admin_note)
                                    <div class="flex items-start gap-2">
                                        <i class="fas fa-sticky-note text-orange-500 mt-1"></i>
                                        <div>
                                            <p class="text-sm font-medium text-orange-800 dark:text-orange-400">{{ __('ui.internal_note') }}</p>
                                            <p class="text-sm text-orange-700 dark:text-orange-300">
                                                {{ $report->admin_note }}</p>
                                        </div>
                                    </div>
                                @endif
                                @if ($report->admin_response)
                                    <div class="flex items-start gap-2">
                                        <i class="fas fa-reply text-orange-500 mt-1"></i>
                                        <div>
                                            <p class="text-sm font-medium text-orange-800 dark:text-orange-400">{{ __('ui.user_response') }}</p>
                                            <p class="text-sm text-orange-700 dark:text-orange-300">
                                                {{ $report->admin_response }}</p>
                                        </div>
                                    </div>
                                @endif
                                @if ($report->resolved_by)
                                    @php $resolver = \App\Models\User::find($report->resolved_by); @endphp
                                    <div class="flex items-center gap-2 text-sm text-orange-600 dark:text-orange-400">
                                        <i class="fas fa-user-check"></i>
                                        <span>{{ __('ui.handled_by') }}
                                            <strong>{{ $resolver->name ?? __('ui.admin') }}</strong> il
                                            {{ $report->resolved_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- Actions --}}
                    @if ($report->status === 'pending')
                        <div
                            class="flex flex-wrap items-center gap-3 pt-4 border-t border-gray-100 dark:border-gray-700">
                            <button data-modal="resolve-modal-{{ $report->id }}"
                                class="open-modal group flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white rounded-xl font-semibold shadow-lg shadow-green-500/30 hover:shadow-green-500/40 transition-all hover:scale-105 active:scale-95">
                                <i class="fas fa-check-circle group-hover:scale-110 transition-transform"></i>
                                {{ __('ui.resolve') }}
                            </button>

                            <button data-modal="dismiss-modal-{{ $report->id }}"
                                class="open-modal group flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white rounded-xl font-semibold shadow-lg shadow-gray-500/30 hover:shadow-gray-500/40 transition-all hover:scale-105 active:scale-95">
                                <i class="fas fa-times-circle group-hover:scale-110 transition-transform"></i>
                                {{ __('ui.dismiss') }}
                            </button>

                            <div class="ml-auto flex items-center gap-2">
                                <form action="{{ route('admin.reports.destroy', $report->id) }}" method="POST"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm(@json(__('ui.delete_report_confirm')))"
                                        class="flex items-center gap-2 px-4 py-2.5 text-red-500 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-xl font-medium transition-all">
                                        <i class="fas fa-trash-alt"></i>
                                        <span class="hidden sm:inline">{{ __('ui.delete') }}</span>
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- Resolve Modal --}}
                        <div id="resolve-modal-{{ $report->id }}"
                            class="fixed inset-0 z-50 hidden items-center justify-center p-4">
                            <div class="absolute inset-0 bg-gradient-to-br from-gray-900/80 via-gray-800/70 to-black/60 backdrop-blur-xl"
                                onclick="closeModal('resolve-modal-{{ $report->id }}')"></div>

                            <div
                                class="relative w-full max-w-2xl bg-white dark:bg-gray-900 rounded-3xl shadow-2xl overflow-hidden animate-modal-up">
                                {{-- Modal Header --}}
                                <div class="relative bg-gradient-to-r from-green-500 to-emerald-600 p-6">
                                    <div
                                        class="absolute inset-0 bg-grid-white/10 [mask-image:linear-gradient(0deg,white,rgba(255,255,255,0.5))]">
                                    </div>
                                    <div class="relative flex items-center gap-4">
                                        <div
                                            class="w-14 h-14 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center">
                                            <i class="fas fa-check-circle text-3xl text-white"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-xl font-bold text-white">{{ __('ui.respond_to_report') }}</h3>
                                            <p class="text-green-100 text-sm">{{ __('ui.send_response') }}</p>
                                        </div>
                                    </div>
                                    <button onclick="closeModal('resolve-modal-{{ $report->id }}')"
                                        class="absolute top-4 right-4 w-10 h-10 bg-white/20 hover:bg-white/30 rounded-full flex items-center justify-center text-white transition-colors">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>

                                {{-- Modal Body --}}
                                <form action="{{ route('admin.reports.resolve', $report->id) }}" method="POST"
                                    class="p-6 space-y-6">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="resolved">

                                    <div class="space-y-2">
                                        <label
                                            class="flex items-center gap-2 text-sm font-semibold text-gray-700 dark:text-gray-300">
                                            <div
                                                class="w-8 h-8 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                                                <i class="fas fa-reply text-blue-500 text-xs"></i>
                                            </div>
                                            {{ __('ui.response_for_user') }}
                                        </label>
                                        <textarea name="admin_response" rows="4" required
                                            class="w-full rounded-2xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 px-4 py-4 focus:ring-2 focus:ring-green-500 dark:text-white focus:outline-none transition-all resize-none"
                                            placeholder="{{ __('ui.report_response_placeholder') }}"></textarea>
                                    </div>

                                    <div class="space-y-2">
                                        <label
                                            class="flex items-center gap-2 text-sm font-semibold text-gray-700 dark:text-gray-300">
                                            <div
                                                class="w-8 h-8 bg-orange-100 dark:bg-orange-900/30 rounded-lg flex items-center justify-center">
                                                <i class="fas fa-sticky-note text-orange-500 text-xs"></i>
                                            </div>
                                            {{ __('ui.internal_note_optional') }}
                                        </label>
                                        <textarea name="admin_note" rows="3"
                                            class="w-full rounded-2xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 px-4 py-4 focus:ring-2 focus:ring-orange-500 dark:text-white focus:outline-none transition-all resize-none"
                                            placeholder="{{ __('ui.report_internal_note_placeholder') }}"></textarea>
                                    </div>

                                    {{-- Modal Footer --}}
                                    <div class="flex gap-3 pt-4">
                                        <button type="button"
                                            onclick="closeModal('resolve-modal-{{ $report->id }}')"
                                            class="flex-1 py-3.5 rounded-2xl bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 font-semibold transition-all">
                                            {{ __('ui.cancel') }}
                                        </button>
                                        <button type="submit"
                                            class="flex-1 py-3.5 rounded-2xl bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-semibold shadow-lg shadow-green-500/30 hover:shadow-green-500/40 transition-all hover:scale-[1.02] active:scale-[0.98]">
                                            <i class="fas fa-check mr-2"></i>{{ __('ui.confirm_resolution') }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        {{-- Dismiss Modal --}}
                        <div id="dismiss-modal-{{ $report->id }}"
                            class="fixed inset-0 z-50 hidden items-center justify-center p-4">
                            <div class="absolute inset-0 bg-gradient-to-br from-gray-900/80 via-gray-800/70 to-black/60 backdrop-blur-xl"
                                onclick="closeModal('dismiss-modal-{{ $report->id }}')"></div>

                            <div
                                class="relative w-full max-w-2xl bg-white dark:bg-gray-900 rounded-3xl shadow-2xl overflow-hidden animate-modal-up">
                                {{-- Modal Header --}}
                                <div class="relative bg-gradient-to-r from-gray-500 to-gray-700 p-6">
                                    <div
                                        class="absolute inset-0 bg-grid-white/10 [mask-image:linear-gradient(0deg,white,rgba(255,255,255,0.5))]">
                                    </div>
                                    <div class="relative flex items-center gap-4">
                                        <div
                                            class="w-14 h-14 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center">
                                            <i class="fas fa-times-circle text-3xl text-white"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-xl font-bold text-white">{{ __('ui.dismiss_report') }}</h3>
                                            <p class="text-gray-200 text-sm">{{ __('ui.dismiss_reason') }}</p>
                                        </div>
                                    </div>
                                    <button onclick="closeModal('dismiss-modal-{{ $report->id }}')"
                                        class="absolute top-4 right-4 w-10 h-10 bg-white/20 hover:bg-white/30 rounded-full flex items-center justify-center text-white transition-colors">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>

                                {{-- Modal Body --}}
                                <form action="{{ route('admin.reports.resolve', $report->id) }}" method="POST"
                                    class="p-6 space-y-6">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="dismissed">

                                    <div class="space-y-2">
                                        <label
                                            class="flex items-center gap-2 text-sm font-semibold text-gray-700 dark:text-gray-300">
                                            <div
                                                class="w-8 h-8 bg-red-100 dark:bg-red-900/30 rounded-lg flex items-center justify-center">
                                                <i class="fas fa-exclamation-triangle text-red-500 text-xs"></i>
                                            </div>
                                            {{ __('ui.reason_required') }}
                                        </label>
                                        <textarea name="admin_response" rows="4" required
                                            class="w-full rounded-2xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 px-4 py-4 focus:ring-2 focus:ring-gray-500 dark:text-white focus:outline-none transition-all resize-none"
                                            placeholder="{{ __('ui.report_dismiss_placeholder') }}"></textarea>
                                    </div>

                                    {{-- Modal Footer --}}
                                    <div class="flex gap-3 pt-4">
                                        <button type="button"
                                            onclick="closeModal('dismiss-modal-{{ $report->id }}')"
                                            class="flex-1 py-3.5 rounded-2xl bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 font-semibold transition-all">
                                            {{ __('ui.cancel') }}
                                        </button>
                                        <button type="submit"
                                            class="flex-1 py-3.5 rounded-2xl bg-gradient-to-r from-gray-600 to-gray-800 hover:from-gray-700 hover:to-gray-900 text-white font-semibold shadow-lg shadow-gray-500/30 hover:shadow-gray-500/40 transition-all hover:scale-[1.02] active:scale-[0.98]">
                                            <i class="fas fa-times mr-2"></i>{{ __('ui.confirm_dismiss') }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Hover effect decoration --}}
                <div
                    class="absolute inset-0 rounded-3xl ring-1 ring-inset ring-gray-900/5 dark:ring-gray-700/50 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity">
                </div>
            </div>
        @empty
            <div class="relative bg-white dark:bg-gray-800 rounded-3xl shadow-sm p-12 text-center overflow-hidden">
                {{-- Decorative elements --}}
                <div
                    class="absolute inset-0 bg-gradient-to-br from-orange-50/50 to-pink-50/50 dark:from-orange-900/10 dark:to-pink-900/10">
                </div>
                <div
                    class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-px bg-gradient-to-r from-transparent via-orange-500/30 to-transparent">
                </div>

                <div class="relative">
                    <div
                        class="w-24 h-24 mx-auto mb-6 bg-gradient-to-br from-green-100 to-emerald-100 dark:from-green-900/30 dark:to-emerald-900/30 rounded-full flex items-center justify-center">
                        <i class="fas fa-check-circle text-5xl text-green-500"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ __('ui.no_reports') }}</h3>
                    <p class="text-gray-500 dark:text-gray-400 max-w-md mx-auto">
                        @if (request('status') && request('status') !== 'all')
                            {{ __('ui.no_reports_status', ['status' => request('status')]) }}
                        @else
                            {{ __('ui.no_reports_manage_desc') }}
                        @endif
                    </p>
                    @if (request('status'))
                        <a href="{{ route('admin.reports') }}"
                            class="inline-flex items-center gap-2 mt-6 px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 hover:from-orange-600 hover:to-pink-600 text-white rounded-xl font-semibold transition-all shadow-lg hover:shadow-orange-500/30">
                            <i class="fas fa-list"></i>
                            {{ __('ui.view_all_reports') }}
                        </a>
                    @endif
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if ($reports->hasPages())
        <div class="mt-8">
            {{ $reports->appends(request()->query())->links() }}
        </div>
    @endif

    <style>
        @keyframes modal-up {
            from {
                opacity: 0;
                transform: translateY(20px) scale(0.95);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .animate-modal-up {
            animation: modal-up 0.3s ease-out forwards;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            function openModal(id) {
                const el = document.getElementById(id);
                if (!el) return;
                el.classList.remove('hidden');
                el.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }

            function closeModal(id) {
                const el = document.getElementById(id);
                if (!el) return;
                el.classList.add('hidden');
                el.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }

            document.querySelectorAll('.open-modal').forEach(btn => {
                btn.addEventListener('click', () => {
                    openModal(btn.dataset.modal);
                });
            });

            document.querySelectorAll('[id^="resolve-modal-"], [id^="dismiss-modal-"]').forEach(modal => {
                modal.addEventListener('click', e => {
                    if (e.target === modal) closeModal(modal.id);
                });
            });

            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') {
                    document.querySelectorAll('[id^="resolve-modal-"], [id^="dismiss-modal-"]').forEach(
                        m => {
                            m.classList.add('hidden');
                            m.classList.remove('flex');
                        });
                    document.body.classList.remove('overflow-hidden');
                }
            });

            window.closeModal = closeModal;
        });
    </script>
</x-admin-layout>

