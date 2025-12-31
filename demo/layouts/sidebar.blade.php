@extends('demo.layouts.app')
@section('main')

    <div class="wrapper">
        <aside id="sidebar">
            <div class="sidebar-header shrink-0 mb-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-black dark:bg-white text-white dark:text-black rounded-lg flex items-center justify-center shrink-0 shadow-sm">
                        <i data-lucide="bot" class="w-5 h-5"></i>
                    </div>
                    <span class="logo-text font-bold text-xl tracking-tight text-gray-900 dark:text-white">Ang TEMPLATE</span>
                </div>

                <button id="sidebar-close-mobile" class="mobile-close-btn p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-800 text-gray-500 transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <nav class="flex-1 px-4 overflow-y-auto">
                <a href="{{ url('/dashboard') }}" class="sidebar-link">
                    <i data-lucide="layout-dashboard" class="w-5 h-5 shrink-0"></i>
                    <span class="sidebar-label ml-3 text-sm font-medium">Dashboard</span>
                </a>

                <div class="nav-section-title">Menu</div>

                <a href="{{ url('/menu1') }}" class="sidebar-link">
                    <i data-lucide="folder" class="w-5 h-5 shrink-0"></i>
                    <span class="sidebar-label ml-3 text-sm font-medium">Menu 1</span>
                </a>
            </nav>

            <div class="px-4 border-t border-gray-200 dark:border-slate-800 shrink-0 mt-2">
                <div class="flex items-center gap-3 sidebar-link cursor-pointer hover:bg-gray-50 dark:hover:bg-slate-800 !mb-0 !bg-transparent">
                    <div class="w-10 h-10 rounded-full bg-gray-200 dark:bg-slate-800 flex items-center justify-center shrink-0 text-gray-600 dark:text-gray-300 border border-gray-200 dark:border-slate-700">
                        <span class="text-xs font-bold">AB</span>
                    </div>
                    <div class="sidebar-label overflow-hidden">
                        <p class="text-sm font-bold text-gray-900 dark:text-white truncate">Aang Baejuri</p>
                        <p class="text-xs text-gray-500 truncate">aangbaejuri@gmail.com</p>
                    </div>
                </div>
            </div>
        </aside>

        <div id="sidebar-overlay"></div>

        <main id="main-content" class="app-main">
            <header class="h-16 flex items-center justify-between px-6 border-b app-panel sticky top-0 z-50" style="border-color: var(--border);">
                <div class="flex items-center gap-4">
                    <button id="sidebar-toggle" class="p-2 -ml-2 rounded-lg hover:bg-[var(--bg-hover)] text-[var(--text-secondary)] hidden lg:block transition-colors">
                        <i data-lucide="panel-left" class="w-5 h-5"></i>
                    </button>
                    <button id="sidebar-toggle-mobile" class="p-2 -ml-2 rounded-lg hover:bg-[var(--bg-hover)] text-[var(--text-secondary)] block lg:hidden transition-colors">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                </div>

                <div class="flex items-center gap-3">
                    <button id="theme-toggle" class="p-2 rounded-lg hover:bg-[var(--bg-hover)] text-[var(--text-secondary)] border transition-colors" style="border-color: var(--border);">
                        <span id="theme-icon-container" class="flex items-center justify-center" style="opacity: 0;">
                            <i data-lucide="moon" class="w-4 h-4"></i>
                        </span>
                    </button>
                    <form action="" method="POST">
                        <button type="submit" class="btn btn-danger">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </header>

            <div class="content-wrapper p-8 w-full max-w-7xl mx-auto">
                @yield('content')
            </div>
        </main>
    </div>

@endsection