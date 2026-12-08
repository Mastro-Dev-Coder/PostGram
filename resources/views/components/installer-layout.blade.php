<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="dark smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installer - Postgram</title>
    <link rel="shortcut icon" href="{{ asset('storage/logos/logo.png') }}" type="image/x-icon">
    <script>
        (function() {
            const saved = localStorage.getItem('theme');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            const isDark = saved ? saved === 'dark' : prefersDark;
            document.documentElement.classList.toggle('dark', isDark);
        })();
    </script>
    @vite('resources/css/app.css')
</head>

<body
    class="bg-gradient-to-br from-orange-50 via-pink-50 to-purple-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 min-h-screen">
    <div id="app-loader" class="app-loader">
        <div class="app-loader-inner">
            <img src="{{ asset('storage/logos/logo.png') }}" alt="Logo Postgram" class="app-loader-logo">
            <div class="app-loader-title">Postgram</div>
        </div>
    </div>
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-4xl">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl mb-4">
                    <img src="{{ asset('storage/logos/logo.png') }}" alt="Logo Postgram">
                </div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Postgram</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-2">Installazione Guidata</p>
            </div>

            @props([
                'steps' => [],
                'currentStep' => null,
            ])

            <!-- Progress Steps -->
            <div class="bg-white/70 dark:bg-gray-700/70 rounded-2xl shadow-xl p-6 mb-6">
                <div class="flex items-center justify-between">
                    @php $stepKeys = array_keys($steps); @endphp
                    @foreach ($steps as $key => $label)
                        @php
                            $isActive = $currentStep === $key;
                            $isCompleted = array_search($currentStep, $stepKeys) > array_search($key, $stepKeys);
                            $index = array_search($key, $stepKeys);
                        @endphp
                        <div
                            class="flex flex-col items-center step-indicator {{ $isActive ? 'active' : '' }} {{ $isCompleted ? 'completed' : '' }} w-12 h-12 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                            @if ($isCompleted)
                                <i class="fas fa-check"></i>
                            @else
                                {{ $index + 1 }}
                            @endif
                        </div>
                        @if (!$loop->last)
                            <div
                                class="flex-1 h-1 mx-2 rounded {{ $isCompleted ? 'bg-emerald-500' : 'bg-gray-200 dark:bg-gray-700' }}">
                            </div>
                        @endif
                    @endforeach
                </div>
                <div class="flex justify-between mt-3">
                    @foreach ($steps as $key => $label)
                        <span
                            class="text-xs {{ $currentStep === $key ? 'text-orange-500 font-semibold' : 'text-gray-400 dark:text-gray-500' }}">{{ $label }}</span>
                    @endforeach
                </div>
            </div>

            <!-- Main Content -->
            <div class="bg-white/70 dark:bg-gray-700/70 rounded-2xl shadow-xl p-8">
                @if (session('error'))
                    <div
                        class="mb-6 p-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-xl">
                        <p class="text-red-600 dark:text-red-400">{{ session('error') }}</p>
                    </div>
                @endif

                {{ $slot }}
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('.installer-form');
            forms.forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML =
                            '<i class="fas fa-spinner fa-spin mr-2"></i> Caricamento...';
                    }
                    // Lascia la normale submission POST gestita dal controller
                });
            });
        });

        function testDatabase() {
            const btn = document.getElementById('testBtn');
            const result = document.getElementById('testResult');

            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Test...';

            const formData = new FormData();
            ['host', 'port', 'database', 'username', 'password'].forEach(id => formData.append(id, document.getElementById(
                id).value));

            fetch('{{ route('installer.test-database') }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-plug mr-2"></i> Test Connessione';
                    result.innerHTML =
                        `<div class="mt-3 p-3 ${data.success ? 'bg-green-50 dark:bg-green-900/30 border-green-200 dark:border-green-800' : 'bg-red-50 dark:bg-red-900/30 border-red-200 dark:border-red-800'} rounded-lg"><p class="${data.success ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'}"><i class="fas ${data.success ? 'fa-check-circle' : 'fa-times-circle'} mr-2"></i>${data.message}</p></div>`;
                })
                .catch(err => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-plug mr-2"></i> Test Connessione';
                    result.innerHTML =
                        '<div class="mt-3 p-3 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-lg"><p class="text-red-600 dark:text-red-400">Errore di connessione</p></div>';
                });
        }

        function runInstall() {
            const btn = document.getElementById('installBtn');
            const status = document.getElementById('installStatus');
            const progress = document.getElementById('installProgress');

            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Installazione in corso...';
            progress.classList.remove('hidden');

            fetch('{{ route('installer.install') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    progress.classList.add('hidden');
                    if (data.success) {
                        status.innerHTML =
                            `<div class="bg-green-100 dark:bg-green-900/30 border border-green-400 text-green-700 dark:text-green-300 px-4 py-3 rounded-xl"><i class="fas fa-check-circle mr-2"></i>${data.message}</div>`;
                        setTimeout(() => {
                            window.location.href = '{{ route('installer.complete') }}';
                        }, 1500);
                    } else {
                        status.innerHTML =
                            `<div class="bg-red-100 dark:bg-red-900/30 border border-red-400 text-red-700 dark:text-red-300 px-4 py-3 rounded-xl"><i class="fas fa-exclamation-circle mr-2"></i>${data.message}</div>`;
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fas fa-play mr-2"></i> Installa Ora';
                    }
                })
                .catch(err => {
                    progress.classList.add('hidden');
                    status.innerHTML =
                        `<div class="bg-red-100 dark:bg-red-900/30 border border-red-400 text-red-700 dark:text-red-300 px-4 py-3 rounded-xl"><i class="fas fa-exclamation-circle mr-2"></i> Errore: ${err.message}</div>`;
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-play mr-2"></i> Installa Ora';
                });
        }
    </script>
    <script>
        function hideAppLoader() {
            const loader = document.getElementById('app-loader');
            if (!loader || loader.classList.contains('app-loader--hide')) return;
            loader.classList.add('app-loader--hide');
            setTimeout(() => loader.remove(), 450);
        }

        if (document.readyState === 'complete') {
            hideAppLoader();
        } else {
            window.addEventListener('load', hideAppLoader, {
                once: true
            });
            setTimeout(hideAppLoader, 2500);
        }
    </script>
</body>

</html>
