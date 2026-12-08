<x-layout title="{{ __('ui.my_reports') }}">
    {{-- Header Section --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ __('ui.my_reports') }}</h1>
        <p class="text-gray-500 dark:text-gray-400 mt-1">{{ __('ui.view_report_status') }}</p>
    </div>

    {{-- Stats Cards --}}
    @php
        $pendingCount = $reports->where('status', 'pending')->count();
        $resolvedCount = $reports->where('status', 'resolved')->count();
        $dismissedCount = $reports->where('status', 'dismissed')->count();
    @endphp
    <div class="grid grid-cols-3 gap-4 mb-6">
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

    {{-- Reports List --}}
    @if ($reports->count() > 0)
        <div class="space-y-4">
            @foreach ($reports as $report)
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
                        <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
                            <div class="flex items-center gap-4">
                                {{-- Reported User --}}
                                <div class="flex items-center gap-3">
                                    <div class="relative">
                                        <img src="{{ $report->reportedUser->profile && $report->reportedUser->profile->avatar
                                            ? asset('storage/' . $report->reportedUser->profile->avatar)
                                            : 'https://ui-avatars.com/api/?name=' . urlencode($report->reportedUser->name) }}"
                                            alt="{{ $report->reportedUser->profile->username ?? $report->reportedUser->name }}"
                                            class="w-12 h-12 rounded-2xl object-cover ring-2 ring-red-500/20">
                                        <div
                                            class="absolute -bottom-1 -right-1 w-5 h-5 bg-red-500 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user-flag text-white text-[10px]"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <a href="{{ route('profile.show', $report->reportedUser->profile->username ?? $report->reportedUser->id) }}"
                                            class="font-semibold text-gray-900 dark:text-white hover:text-orange-500 transition-colors inline-flex items-center gap-1">
                                            {{ $report->reportedUser->profile->username ?? $report->reportedUser->name }}
                                            <x-verified-badge :user="$report->reportedUser" size="xs" />
                                        </a>
                                        <p class="text-sm text-gray-500">{{ __('ui.reported_user') }}</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Status Badge --}}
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
                        </div>

                        {{-- Report Details --}}
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4">
                            {{-- Reason --}}
                            <div
                                class="p-4 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700/50 dark:to-gray-800/50 rounded-2xl">
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-exclamation-circle text-white text-sm"></i>
                                    </div>
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ __('ui.report_reason') }}
                                    </p>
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
                                        <p class="font-semibold text-blue-900 dark:text-blue-300">
                                            {{ __('ui.your_message') }}</p>
                                    </div>
                                    <p class="text-blue-700 dark:text-blue-400 text-sm pl-10 italic">
                                        "{{ $report->custom_message }}"</p>
                                </div>
                            @endif
                        </div>

                        {{-- Admin Response --}}
                        @if ($report->admin_response)
                            <div
                                class="mb-4 p-4 bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 rounded-2xl ring-1 ring-green-500/20">
                                <div class="flex items-center gap-2 mb-3">
                                    <div
                                        class="w-8 h-8 bg-gradient-to-br from-green-500 to-emerald-600 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-reply text-white text-sm"></i>
                                    </div>
                                    <p class="font-semibold text-green-900 dark:text-green-300">
                                        {{ __('ui.moderator_response') }}
                                    </p>
                                </div>
                                <p class="text-green-700 dark:text-green-400 text-sm pl-10">
                                    {{ $report->admin_response }}</p>
                            </div>
                        @endif

                        {{-- Footer --}}
                        <div
                            class="flex items-center justify-between pt-4 border-t border-gray-100 dark:border-gray-700">
                            <div class="flex items-center gap-4 text-sm text-gray-500">
                                <span class="flex items-center gap-1">
                                    <i class="fas fa-calendar-alt"></i>
                                    {{ __('ui.sent_on') }} {{ $report->created_at->format('d/m/Y') }}
                                </span>
                                @if ($report->resolved_at)
                                    <span class="flex items-center gap-1 text-green-600 dark:text-green-400">
                                        <i class="fas fa-check-circle"></i>
                                        {{ __('ui.handled_on') }} {{ $report->resolved_at->format('d/m/Y') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Hover effect decoration --}}
                    <div
                        class="absolute inset-0 rounded-3xl ring-1 ring-inset ring-gray-900/5 dark:ring-gray-700/50 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity">
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $reports->links() }}
        </div>
    @else
        {{-- Empty State --}}
        <div class="relative bg-white dark:bg-gray-800 rounded-3xl shadow-sm p-12 text-center overflow-hidden">
            <div
                class="absolute inset-0 bg-gradient-to-br from-orange-50/50 to-pink-50/50 dark:from-orange-900/10 dark:to-pink-900/10">
            </div>
            <div
                class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-px bg-gradient-to-r from-transparent via-orange-500/30 to-transparent">
            </div>

            <div class="relative">
                <div
                    class="w-24 h-24 mx-auto mb-6 bg-gradient-to-br from-orange-100 to-pink-100 dark:from-orange-900/30 dark:to-pink-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-flag text-4xl text-orange-400"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ __('ui.no_reports') }}</h3>
                <p class="text-gray-500 dark:text-gray-400 max-w-md mx-auto mb-6">
                    {{ __('ui.no_reports_desc') }}
                </p>
            </div>
        </div>
    @endif
</x-layout>
