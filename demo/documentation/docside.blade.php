@extends('demo.layouts.app')
@section('main')

    <div class="wrapper">
        <aside id="sidebar">
            <div class="sidebar-header shrink-0 mb-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-dark rounded-lg flex items-center justify-center shrink-0 shadow-sm">
                        <i data-lucide="bot" class="w-5 h-5"></i>
                    </div>
                    <span class="logo-text font-bold text-xl tracking-tight text-gray-900 dark:text-white">Ang TEMPLATE</span>
                </div>

                <button id="sidebar-close-mobile" class="mobile-close-btn p-2 ms-3 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-800 text-gray-500 transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <nav class="flex-1 px-4 overflow-y-auto">
                <a href="{{ url('/docs/layout') }}" class="sidebar-link">
                    <i data-lucide="grid" class="w-5 h-5 shrink-0"></i>
                    <span class="sidebar-label ml-3 text-sm font-bold">Grid & Container</span>
                </a>

                <div class="nav-section-title">Content</div>

                <a href="{{ url('/docs/typography') }}" class="sidebar-link">
                    <i data-lucide="type" class="w-5 h-5 shrink-0"></i>
                    <span class="sidebar-label ml-3 text-sm font-bold">Typography</span>
                </a>
                <a href="{{ url('/docs/tables') }}" class="sidebar-link">
                    <i data-lucide="table" class="w-5 h-5 shrink-0"></i>
                    <span class="sidebar-label ml-3 text-sm font-bold">Tables</span>
                </a>

                <div class="nav-section-title">Forms</div>

                <a href="{{ url('/docs/form-control') }}" class="sidebar-link">
                    <i data-lucide="text-cursor-input" class="w-5 h-5 shrink-0"></i>
                    <span class="sidebar-label ml-3 text-sm font-bold">Form Control</span>
                </a>
                <a href="{{ url('/docs/select') }}" class="sidebar-link">
                    <i data-lucide="list" class="w-5 h-5 shrink-0"></i>
                    <span class="sidebar-label ml-3 text-sm font-bold">Select</span>
                </a>
                <a href="{{ url('/docs/checks-radios') }}" class="sidebar-link">
                    <i data-lucide="check-square" class="w-5 h-5 shrink-0"></i>
                    <span class="sidebar-label ml-3 text-sm font-bold">Checks & Radios</span>
                </a>
                <a href="{{ url('/docs/input-group') }}" class="sidebar-link">
                    <i data-lucide="group" class="w-5 h-5 shrink-0"></i>
                    <span class="sidebar-label ml-3 text-sm font-bold">Input Group</span>
                </a>
                <a href="{{ url('/docs/validation') }}" class="sidebar-link">
                    <i data-lucide="alert-circle" class="w-5 h-5 shrink-0"></i>
                    <span class="sidebar-label ml-3 text-sm font-bold">Validation</span>
                </a>

                <div class="nav-section-title">Components</div>

                <a href="{{ url('/docs/alerts') }}" class="sidebar-link {{ request()->is('docs/alerts') ? 'active' : '' }}">
                    <i data-lucide="bell" class="w-5 h-5 shrink-0"></i>
                    <span class="sidebar-label ml-3 text-sm font-bold">Alerts</span>
                </a>
                <a href="{{ url('/docs/toasts') }}" class="sidebar-link {{ request()->is('docs/toasts') ? 'active' : '' }}">
                    <i data-lucide="message-square" class="w-5 h-5 shrink-0"></i>
                    <span class="sidebar-label ml-3 text-sm font-bold">Toasts</span>
                </a>
                <a href="{{ url('/docs/badges') }}" class="sidebar-link">
                    <i data-lucide="tag" class="w-5 h-5 shrink-0"></i>
                    <span class="sidebar-label ml-3 text-sm font-bold">Badges</span>
                </a>
                <a href="{{ url('/docs/buttons') }}" class="sidebar-link">
                    <i data-lucide="mouse-pointer-2" class="w-5 h-5 shrink-0"></i>
                    <span class="sidebar-label ml-3 text-sm font-bold">Buttons</span>
                </a>
                <a href="{{ url('/docs/cards') }}" class="sidebar-link">
                    <i data-lucide="square" class="w-5 h-5 shrink-0"></i>
                    <span class="sidebar-label ml-3 text-sm font-bold">Cards</span>
                </a>
                <a href="{{ url('/docs/modals') }}" class="sidebar-link">
                    <i data-lucide="app-window" class="w-5 h-5 shrink-0"></i>
                    <span class="sidebar-label ml-3 text-sm font-bold">Modals</span>
                </a>
                <a href="{{ url('/docs/offcanvas') }}" class="sidebar-link">
                    <i data-lucide="panel-right" class="w-5 h-5 shrink-0"></i>
                    <span class="sidebar-label ml-3 text-sm font-bold">Offcanvas</span>
                </a>
                <a href="{{ url('/docs/navs') }}" class="sidebar-link">
                    <i data-lucide="navigation" class="w-5 h-5 shrink-0"></i>
                    <span class="sidebar-label ml-3 text-sm font-bold">Navs & Tabs</span>
                </a>
                <a href="{{ url('/docs/navbar') }}" class="sidebar-link">
                    <i data-lucide="layout-template" class="w-5 h-5 shrink-0"></i>
                    <span class="sidebar-label ml-3 text-sm font-bold">Navbar</span>
                </a>
                <a href="{{ url('/docs/drop_tool') }}" class="sidebar-link">
                    <i data-lucide="chevron-down-square" class="w-5 h-5 shrink-0"></i>
                    <span class="sidebar-label ml-3 text-sm font-bold">Dropdown & Tooltip</span>
                </a>
                <a href="{{ url('/docs/accordion') }}" class="sidebar-link">
                    <i data-lucide="list-minus" class="w-5 h-5 shrink-0"></i>
                    <span class="sidebar-label ml-3 text-sm font-bold">Accordion</span>
                </a>

                <div class="nav-section-title">Utilities</div>

                <a href="{{ url('/docs/utilities') }}" class="sidebar-link">
                    <i data-lucide="wrench" class="w-5 h-5 shrink-0"></i>
                    <span class="sidebar-label ml-3 text-sm font-bold">Utilities</span>
                </a>
            </nav>

            <div class="px-4 border-t border-gray-200 dark:border-slate-800 shrink-0 mt-2">
                <div class="flex items-center gap-2 sidebar-link cursor-pointer hover:bg-gray-50 dark:hover:bg-slate-800 !mb-0 !bg-transparent">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 bg-dark">
                        <span class="text-xs font-bold">AB</span>
                    </div>
                    <div class="sidebar-label overflow-hidden">
                        <p class="text-sm font-bold truncate mb-0">Aang Baejuri</p>
                        <p class="text-xs truncate mb-0">aangbaejuri@gmail.com</p>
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
                        <button type="submit" class="btn btn-soft-danger">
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