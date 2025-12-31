@extends('demo.layouts.app', ['title' => 'UI Components'])
@section('main')

    <div class="min-h-screen app-main">
        <header class="app-panel border-b sticky top-0 z-50" style="border-color: var(--border);">
            <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-black dark:bg-white rounded-lg flex items-center justify-center">
                        <i data-lucide="book-open" class="w-5 h-5 text-white dark:text-black"></i>
                    </div>
                    <h1 class="text-xl font-bold" style="color: var(--text-primary);">UI Components</h1>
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

        <div class="max-w-7xl mx-auto px-6 py-4">
            <nav class="mb-4">
                <div class="tabs overflow-x-auto p-0">
                    <button class="tab-item active" data-toggle="tab" data-target="#buttons">Buttons</button>
                    <button class="tab-item" data-toggle="tab" data-target="#badges">Badges</button>
                    <button class="tab-item" data-toggle="tab" data-target="#alerts">Alerts</button>
                    <button class="tab-item" data-toggle="tab" data-target="#cards">Cards</button>
                    <button class="tab-item" data-toggle="tab" data-target="#forms">Forms</button>
                    <button class="tab-item" data-toggle="tab" data-target="#tables">Tables</button>
                    <button class="tab-item" data-toggle="tab" data-target="#components">Components</button>
                    <button class="tab-item" data-toggle="tab" data-target="#utilities">Utilities</button>
                    <button class="tab-item" data-toggle="tab" data-target="#modal">Modal</button>
                </div>
            </nav>

            <div class="tabs-content">
                <div id="buttons" class="tab-content active">
                    @include('demo.documentation.button')
                </div>

                <div id="badges" class="tab-content">
                    @include('demo.documentation.badge')
                </div>

                <div id="alerts" class="tab-content">
                    @include('demo.documentation.alert')
                </div>

                <div id="cards" class="tab-content">
                    @include('demo.documentation.card')
                </div>

                <div id="forms" class="tab-content">
                    @include('demo.documentation.form')
                </div>

                <div id="tables" class="tab-content">
                    @include('demo.documentation.table')
                </div>

                <div id="components" class="tab-content">
                    @include('demo.documentation.component')
                </div>

                <div id="utilities" class="tab-content">
                    @include('demo.documentation.utilities')
                </div>

                <div id="modal" class="tab-content">
                    @include('demo.documentation.modal')
                </div>
            </div>
        </div>
    </div>

@endsection
@push('script')
    <script>
        initSelectSearch();
        initDropdowns();
        initTabs();
        initAccordion();
        initOffcanvas();
        initPopover();
        lucide.createIcons();
    </script>
@endpush