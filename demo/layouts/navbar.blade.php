@extends('demo.layouts.app')
@section('main')

    <div class="min-h-screen app-main">
        <header class="app-panel border-b sticky top-0 z-50" style="border-color: var(--border);">
            <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-black dark:bg-white rounded-lg flex items-center justify-center">
                        <i data-lucide="bot" class="w-5 h-5 text-white dark:text-black"></i>
                    </div>
                    <h1 class="text-xl font-bold" style="color: var(--text-primary);">Ang TEMPLATE</h1>
                </div>
                <div class="flex items-center gap-3">
                    <button id="theme-toggle" class="p-2 rounded-lg hover:bg-[var(--bg-hover)] border transition-colors" style="color: var(--text-secondary); border-color: var(--border);">
                        <span id="theme-icon-container" style="opacity: 0;"><i data-lucide="moon" class="w-4 h-4"></i></span>
                    </button>
                    <a href="{{ url('/admin') }}" class="btn btn-secondary btn-sm">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </header>

        <div class="main-content max-w-7xl mx-auto px-6 py-4">
            @yield('content')
        </div>
    </div>

@endsection