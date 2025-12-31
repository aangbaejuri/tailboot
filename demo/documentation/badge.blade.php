@extends('demo.documentation.docside', ['title' => 'Badges'])
@section('content')

@php
    $colors = [
        'primary' => 'Primary',
        'secondary' => 'Secondary',
        'success' => 'Success',
        'danger' => 'Danger',
        'warning' => 'Warning',
        'info' => 'Info',
        'light' => 'Light',
        'dark' => 'Dark'
    ];
@endphp

    <div class="row">
        <div class="col-md-12">
            <h1 class="text-2xl font-bold tracking-tight mb-0">Badges</h1>
            <p class="mb-3">
                Dokumentasi dan contoh lencana (badge), label indikator kecil kami.
            </p>
        </div>

        <!-- Soft Badges (Default) -->
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Soft Badges (Default)</h3>
                </div>
                <div class="card-body">
                    <div class="space-x-1 space-y-1">
                        @foreach($colors as $color => $label)
                            <span class="badge badge-{{ $color }}">{{ $label }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Solid Badges -->
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Solid Badges</h3>
                </div>
                <div class="card-body">
                    <div class="space-x-1 space-y-1">
                        @foreach($colors as $color => $label)
                            <span class="badge badge-solid-{{ $color }}">{{ $label }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Outline Badges -->
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Outline Badges</h3>
                </div>
                <div class="card-body">
                    <div class="space-x-1 space-y-1">
                        @foreach($colors as $color => $label)
                            <span class="badge badge-outline-{{ $color }}">{{ $label }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Outline Dashed Badges -->
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Outline Dashed Badges</h3>
                </div>
                <div class="card-body">
                    <div class="space-x-1 space-y-1">
                        @foreach($colors as $color => $label)
                            <span class="badge badge-outline-{{ $color }} badge-dashed">{{ $label }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Soft Dashed Badges -->
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Soft Dashed Badges</h3>
                </div>
                <div class="card-body">
                    <div class="space-x-1 space-y-1">
                        @foreach($colors as $color => $label)
                            <span class="badge badge-{{ $color }} border-{{ $color }} badge-dashed">{{ $label }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Pill Badges -->
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Pill Badges</h3>
                </div>
                <div class="card-body">
                    <div class="space-x-1 space-y-1">
                        <span class="badge badge-pill badge-primary">Primary</span>
                        <span class="badge badge-pill badge-solid-secondary">Solid Sec</span>
                        <span class="badge badge-pill badge-outline-success">Outline Success</span>
                        <span class="badge badge-pill badge-outline-danger badge-dashed">Dashed Danger</span>
                        <span class="badge badge-pill badge-warning border-warning badge-dashed">Soft Dashed</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dot Badges -->
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Dot Badges (Status)</h3>
                </div>
                <div class="card-body">
                    <div class="flex gap-4">
                        <div class="flex items-center gap-2">
                            <span class="badge-dot badge-success"></span>
                            <span class="text-sm">Online</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="badge-dot badge-warning"></span>
                            <span class="text-sm">Away</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="badge-dot badge-danger"></span>
                            <span class="text-sm">Busy</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="badge-dot badge-secondary"></span>
                            <span class="text-sm">Offline</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection