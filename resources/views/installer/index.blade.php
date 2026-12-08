<x-installer-layout :steps="$steps" :currentStep="$currentStep">
    @if (session('error'))
        <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-xl">
            <p class="text-red-600 dark:text-red-400">{{ session('error') }}</p>
        </div>
    @endif

    @switch($currentStep)
        @case('requirements')
            @include('installer.steps.requirements')
        @break

        @case('license')
            @include('installer.steps.license')
        @break

        @case('database')
            @include('installer.steps.database')
        @break

        @case('site')
            @include('installer.steps.site')
        @break

        @case('admin')
            @include('installer.steps.admin')
        @break

        @case('install')
            @include('installer.steps.install')
        @break
    @endswitch
</x-installer-layout>
