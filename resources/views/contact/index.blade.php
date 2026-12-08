<x-layout title="{{ __('ui.contact') }}">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-8">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-orange-100 dark:bg-orange-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-envelope text-2xl text-orange-500"></i>
                </div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ __('ui.contact_us') }}</h1>
                <p class="text-gray-500 dark:text-gray-400">{{ __('ui.contact_description') }}</p>
            </div>

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 rounded-xl">
                    <p class="text-green-700 dark:text-green-300 text-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        {{ session('success') }}
                    </p>
                </div>
            @endif

            <form action="{{ route('contact.send') }}" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ __('ui.name') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" required
                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                        value="{{ old('name', auth()->check() ? auth()->user()->name : '') }}">
                    @error('name')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ __('ui.email') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" id="email" required
                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                        value="{{ old('email', auth()->check() ? auth()->user()->email : '') }}">
                    @error('email')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="subject" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ __('ui.subject') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="subject" id="subject" required
                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                        <option value="">{{ __('ui.select_subject') }}</option>
                        <option value="general" {{ old('subject') === 'general' ? 'selected' : '' }}>{{ __('ui.subject_general') }}</option>
                        <option value="support" {{ old('subject') === 'support' ? 'selected' : '' }}>{{ __('ui.subject_support') }}</option>
                        <option value="bug" {{ old('subject') === 'bug' ? 'selected' : '' }}>{{ __('ui.subject_bug') }}</option>
                        <option value="feedback" {{ old('subject') === 'feedback' ? 'selected' : '' }}>{{ __('ui.subject_feedback') }}</option>
                        <option value="other" {{ old('subject') === 'other' ? 'selected' : '' }}>{{ __('ui.other') }}</option>
                    </select>
                    @error('subject')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="message" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ __('ui.message') }} <span class="text-red-500">*</span>
                    </label>
                    <textarea name="message" id="message" rows="6" required
                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-orange-500 focus:border-transparent resize-none"
                        placeholder="{{ __('ui.message_placeholder') }}">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white font-semibold rounded-xl hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg hover:shadow-xl">
                    <i class="fas fa-paper-plane mr-2"></i>
                    {{ __('ui.send_message') }}
                </button>
            </form>
        </div>
    </div>
</x-layout>
