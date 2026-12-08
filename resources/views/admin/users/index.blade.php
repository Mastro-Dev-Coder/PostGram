<x-admin-layout title="{{ __('ui.user_management') }}">
    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <!-- Total Users -->
        <a href="{{ route('admin.users', ['status' => 'all']) }}"
            class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('ui.total_users') }}</p>
                    <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['total'] }}</h3>
                </div>
                <div class="w-12 h-12 bg-orange-100 dark:bg-orange-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-users text-orange-500 text-xl"></i>
                </div>
            </div>
        </a>

        <!-- Banned Users -->
        <a href="{{ route('admin.users', ['status' => 'banned']) }}"
            class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('ui.banned_users') }}</p>
                    <h3 class="text-3xl font-bold text-red-600">{{ $stats['banned'] }}</h3>
                </div>
                <div class="w-12 h-12 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-ban text-red-500 text-xl"></i>
                </div>
            </div>
        </a>

        <!-- Verified Emails -->
        <a href="{{ route('admin.users', ['status' => 'verified']) }}"
            class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('ui.verified_emails') }}</p>
                    <h3 class="text-3xl font-bold text-green-600">{{ $stats['verified'] }}</h3>
                </div>
                <div class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-500 text-xl"></i>
                </div>
            </div>
        </a>

        <!-- Unverified Emails -->
        <a href="{{ route('admin.users', ['status' => 'unverified']) }}"
            class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('ui.unverified_emails') }}</p>
                    <h3 class="text-3xl font-bold text-yellow-600">{{ $stats['unverified'] }}</h3>
                </div>
                <div
                    class="w-12 h-12 bg-yellow-100 dark:bg-yellow-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-clock text-yellow-500 text-xl"></i>
                </div>
            </div>
        </a>
    </div>

    <!-- Filters -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div class="flex items-center gap-4 flex-wrap">
            <form action="{{ route('admin.users') }}" method="GET" class="flex gap-2 flex-wrap">
                <input type="text" name="search" placeholder="{{ __('ui.search_users') }}"
                    value="{{ request('search') }}"
                    class="px-4 py-2 border border-gray-200 dark:border-gray-700 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500">

                <!-- Role Filter -->
                <select name="role" onchange="this.form.submit()"
                    class="px-4 py-2 border border-gray-200 dark:border-gray-700 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500">
                    <option value="all" {{ request('role') === 'all' ? 'selected' : '' }}>{{ __('ui.all_male') }}
                    </option>
                    <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>{{ __('ui.users') }}
                    </option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>{{ __('ui.admin') }}
                    </option>
                </select>

                <!-- Status Filter -->
                <select name="status" onchange="this.form.submit()"
                    class="px-4 py-2 border border-gray-200 dark:border-gray-700 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500">
                    <option value="all" {{ request('status') === 'all' ? 'selected' : '' }}>
                        {{ __('ui.all_status') }}</option>
                    <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>
                        {{ __('ui.email_verified_short') }}</option>
                    <option value="unverified" {{ request('status') === 'unverified' ? 'selected' : '' }}>
                        {{ __('ui.email_not_verified_short') }}</option>
                    <option value="banned" {{ request('status') === 'banned' ? 'selected' : '' }}>
                        {{ __('ui.banned') }}</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                        {{ __('ui.active') }}</option>
                </select>
            </form>
        </div>
        <span class="text-gray-500">{{ $users->total() }} {{ __('ui.users') }}</span>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                        <th class="text-left px-6 py-4 font-medium text-gray-500 dark:text-gray-400">
                            {{ __('ui.user') }}</th>
                        <th class="text-left px-6 py-4 font-medium text-gray-500 dark:text-gray-400">
                            {{ __('ui.email') }}</th>
                        <th class="text-left px-6 py-4 font-medium text-gray-500 dark:text-gray-400">
                            {{ __('ui.status') }}</th>
                        <th class="text-left px-6 py-4 font-medium text-gray-500 dark:text-gray-400">
                            {{ __('ui.posts') }}</th>
                        <th class="text-left px-6 py-4 font-medium text-gray-500 dark:text-gray-400">
                            {{ __('ui.followers') }}</th>
                        <th class="text-left px-6 py-4 font-medium text-gray-500 dark:text-gray-400">
                            {{ __('ui.registered') }}</th>
                        <th class="text-left px-6 py-4 font-medium text-gray-500 dark:text-gray-400">
                            {{ __('ui.role') }}</th>
                        <th class="text-right px-6 py-4 font-medium text-gray-500 dark:text-gray-400">
                            {{ __('ui.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach ($users as $user)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="relative">
                                        <img src="{{ asset('storage/' . $user->profile->avatar) }}"
                                            alt="{{ $user->name }}" class="w-10 h-10 rounded-full object-cover">
                                        @if ($user->profile->is_banned)
                                            <div class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full flex items-center justify-center"
                                                title="{{ __('ui.banned') }}">
                                                <i class="fas fa-ban text-white text-xs"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900 dark:text-white inline-flex items-center gap-1">
                                            {{ $user->name }}
                                            <x-verified-badge :user="$user" size="xs" />
                                        </p>
                                        <p class="text-sm text-gray-500 inline-flex items-center gap-1">
                                            @ {{ $user->profile->username ?? 'N/A' }}
                                            <x-verified-badge :user="$user" size="xs" />
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $user->email }}</td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col gap-1">
                                    <!-- Email Status -->
                                    @if ($user->email_verified_at)
                                        <span
                                            class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 text-xs rounded-full">
                                            <i class="fas fa-check-circle"></i> {{ __('ui.verified') }}
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1 px-2 py-1 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-400 text-xs rounded-full">
                                            <i class="fas fa-clock"></i> {{ __('ui.pending_verify') }}
                                        </span>
                                    @endif
                                    <!-- Ban Status -->
                                    @if ($user->profile->is_banned)
                                        <span
                                            class="inline-flex items-center gap-1 px-2 py-1 bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 text-xs rounded-full">
                                            <i class="fas fa-ban"></i> {{ __('ui.banned') }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $user->posts_count }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $user->followers->count() }}</td>
                            <td class="px-6 py-4 text-gray-500 text-sm">{{ $user->created_at->format('d/m/Y') }}</td>
                            <td class="px-6 py-4">
                                @if ($user->is_admin)
                                    <span
                                        class="inline-flex items-center gap-1 px-2 py-1 bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 text-xs rounded-full">
                                        <i class="fas fa-shield-alt"></i> {{ __('ui.admin') }}
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1 px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-xs rounded-full">
                                        <i class="fas fa-user"></i> {{ __('ui.user') }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.users.edit', $user->id) }}"
                                        class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg text-gray-500 hover:text-blue-500 transition-colors"
                                        title="{{ __('ui.edit') }}"><i class="fas fa-edit"></i></a>
                                    <a href="{{ route('admin.users.show', $user->id) }}"
                                        class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg text-gray-500 hover:text-orange-500 transition-colors"
                                        title="{{ __('ui.view') }}"><i class="fas fa-eye"></i></a>
                                    @if ($user->id !== auth()->id())
                                        <!-- Ban/Unban -->
                                        <form action="{{ route('admin.users.toggleBan', $user->id) }}"
                                            method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg text-gray-500 hover:text-red-500 transition-colors"
                                                title="{{ $user->profile->is_banned ? __('ui.unban') : __('ui.ban') }}">
                                                <i
                                                    class="fas {{ $user->profile->is_banned ? 'fa-user-check' : 'fa-ban' }}"></i>
                                            </button>
                                        </form>
                                        <!-- Toggle Admin -->
                                        <form action="{{ route('admin.users.toggleAdmin', $user->id) }}"
                                            method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg text-gray-500 hover:text-blue-500 transition-colors"
                                                title="{{ $user->is_admin ? __('ui.remove_from_admin') : __('ui.promote_to_admin') }}">
                                                <i
                                                    class="fas fa-{{ $user->is_admin ? 'user-minus' : 'user-plus' }}"></i>
                                            </button>
                                        </form>
                                        <!-- Delete -->
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                            class="hidden" id="delete-form-{{ $user->id }}">
                                            @csrf @method('DELETE')
                                        </form>
                                        <button
                                            onclick="if(confirm('{{ __('ui.are_you_sure') }}')) { document.getElementById('delete-form-{{ $user->id }}').submit(); }"
                                            class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg text-gray-500 hover:text-red-500 transition-colors"
                                            title="{{ __('ui.delete_user') }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">
            {{ $users->appends(request()->query())->links() }}
        </div>
    </div>
</x-admin-layout>
