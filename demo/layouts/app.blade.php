<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title . ' | Ang TEMPLATE' : 'Ang TEMPLATE | By Aang Baejuri' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('bot-light.svg') }}" id="app-favicon">
    <script>
        window.faviconPaths = {
            light: "{{ asset('bot-light.svg') }}",
            dark: "{{ asset('bot-dark.svg') }}"
        };

        const favicon = document.getElementById('app-favicon');
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
            favicon.href = window.faviconPaths.dark;
        } else {
            document.documentElement.classList.remove('dark');
            favicon.href = window.faviconPaths.light;
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('style')
</head>
<body class="antialiased min-h-screen relative">

    <div id="toastContainer" class="fixed top-5 right-5 z-[110] flex flex-col gap-3"></div>

    @yield('main')

    <div class="modal fade" id="universalModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog" id="universalModalDialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"></h5>
                    <button type="button" class="modal-close" onclick="closeUniversalModal()">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <div class="modal-body" id="modalBody"></div>
            </div>
        </div>
    </div>

    <div id="modalBackdrop" class="modal-backdrop fade" style="display: none;"></div>

    <div class="offcanvas" id="universalOffcanvas" tabindex="-1">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasTitle"></h5>
            <button type="button" class="offcanvas-close" onclick="closeUniversalOffcanvas()">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <div class="offcanvas-body" id="offcanvasBody"></div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @include('demo.layouts.toast')
    @stack('script')

</body>
</html>