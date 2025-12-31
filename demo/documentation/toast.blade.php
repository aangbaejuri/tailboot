@extends('demo.documentation.docside', ['title' => 'Toasts'])
@section('content')

@php
    $toasts = [
        'success' => [
            'icon' => 'check-circle',
            'msg' => 'Data berhasil disimpan.'
        ],
        'danger' => [
            'icon' => 'alert-circle',
            'msg' => 'Gagal menghubungi server.'
        ],
        'warning' => [
            'icon' => 'alert-triangle',
            'msg' => 'Koneksi internet tidak stabil.'
        ],
        'info' => [
            'icon' => 'info',
            'msg' => 'Ada update sistem terbaru.'
        ]
    ];
@endphp

    <div class="row">
        <div class="col-md-12">
            <h1 class="text-2xl font-bold tracking-tight mb-0">Toasts</h1>
            <p class="mb-3">
                Notifikasi ringan yang muncul sementara untuk memberikan umpan balik aksi user.
            </p>
        </div>

        <!-- Live Demo -->
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Live Demo</h3>
                </div>
                <div class="card-body">
                    <p class="mb-4 text-secondary">
                        Klik tombol di bawah untuk memunculkan toast notifikasi. Toast disusun secara vertikal (stacking).
                    </p>
                    <div class="flex flex-wrap gap-2">
                        <button class="btn btn-success" onclick="showToast({title: 'Success Toast', message: 'Operasi berhasil!', type: 'success'})">Success Toast</button>
                        <button class="btn btn-danger" onclick="showToast({title: 'Danger Toast', message: 'Terjadi kesalahan!', type: 'danger'})">Error Toast</button>
                        <button class="btn btn-warning" onclick="showToast({title: 'Warning Toast', message: 'Perhatikan peringatan ini.', type: 'warning'})">Warning Toast</button>
                        <button class="btn btn-info" onclick="showToast({title: 'Info Toast', message: 'Informasi tambahan.', type: 'info'})">Info Toast</button>
                    </div>

                    <hr class="my-4">

                    <p class="mb-4 text-secondary">
                        Toast dapat dimunculkan di berbagai posisi layar. Default: <code>top-right</code>.
                    </p>
                    <div class="flex flex-wrap gap-2">
                        <button class="btn btn-outline-primary" onclick="showToast({title: 'Posisi Top Right', message: 'Notifikasi di posisi top right.', position: 'top-right', type: 'info'})">Top Right</button>
                        <button class="btn btn-outline-primary" onclick="showToast({title: 'Posisi Top Left', message: 'Notifikasi di posisi top left.', position: 'top-left', type: 'info'})">Top Left</button>
                        <button class="btn btn-outline-primary" onclick="showToast({title: 'Posisi Top Center', message: 'Notifikasi di posisi top center.', position: 'top-center', type: 'info'})">Top Center</button>
                        <button class="btn btn-outline-primary" onclick="showToast({title: 'Posisi Bottom Right', message: 'Notifikasi di posisi bottom right.', position: 'bottom-right', type: 'info'})">Bottom Right</button>
                        <button class="btn btn-outline-primary" onclick="showToast({title: 'Posisi Bottom Left', message: 'Notifikasi di posisi bottom left.', position: 'bottom-left', type: 'info'})">Bottom Left</button>
                        <button class="btn btn-outline-primary" onclick="showToast({title: 'Posisi Bottom Center', message: 'Notifikasi di posisi bottom center.', position: 'bottom-center', type: 'info'})">Bottom Center</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Basic Toasts</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        @foreach($toasts as $type => $data)
                            <div class="toast toast-{{ $type }} show" style="position: static; transform: none; opacity: 1; width: 100%;">
                                <div class="toast-icon">
                                    <i data-lucide="{{ $data['icon'] }}"></i>
                                </div>
                                <div class="toast-content">
                                    <div class="toast-title mb-0">{{ ucfirst($type) }} Toast</div>
                                    <div class="toast-message">{{ $data['msg'] }}</div>
                                </div>
                                <button type="button" class="toast-close">
                                    <i data-lucide="x" class="w-4 h-4"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Accent Border Toasts</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        @foreach($toasts as $type => $data)
                            <div class="toast toast-{{ $type }} border border-start-4 border-start-{{ $type }} show" style="position: static; transform: none; opacity: 1; width: 100%;">
                                <div class="toast-icon">
                                    <i data-lucide="{{ $data['icon'] }}"></i>
                                </div>
                                <div class="toast-content">
                                    <div class="toast-title mb-0">{{ ucfirst($type) }} Accent</div>
                                    <div class="toast-message">{{ $data['msg'] }}</div>
                                </div>
                                <button type="button" class="toast-close">
                                    <i data-lucide="x" class="w-4 h-4"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Solid Toasts</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        @foreach($toasts as $type => $data)
                            <div class="toast bg-{{ $type }} text-white border-0 show" style="position: static; transform: none; opacity: 1; width: 100%;">
                                <div class="toast-icon">
                                    <i data-lucide="{{ $data['icon'] }}"></i>
                                </div>
                                <div class="toast-content">
                                    <div class="toast-title mb-0">{{ ucfirst($type) }} Solid</div>
                                    <div class="toast-message">{{ $data['msg'] }}</div>
                                </div>
                                <button type="button" class="toast-close">
                                    <i data-lucide="x" class="w-4 h-4"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Outline Toasts</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        @foreach($toasts as $type => $data)
                            <div class="toast bg-white dark:bg-slate-800 border border-dashed border-{{ $type }} text-{{ $type }} show" style="position: static; transform: none; opacity: 1; width: 100%;">
                                <div class="toast-icon">
                                    <i data-lucide="{{ $data['icon'] }}"></i>
                                </div>
                                <div class="toast-content">
                                    <div class="toast-title mb-0">{{ ucfirst($type) }} Outline</div>
                                    <div class="toast-message">{{ $data['msg'] }}</div>
                                </div>
                                <button type="button" class="toast-close">
                                    <i data-lucide="x" class="w-4 h-4"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection