@extends('demo.documentation.docside', ['title' => 'Alerts'])
@section('content')

@php
    $alerts = [
        'primary' => [
            'icon' => 'alert-circle',
            'msg' => 'Ini adalah alert primary.'
        ],
        'secondary' => [
            'icon' => 'info',
            'msg' => 'Ini adalah alert secondary.'
        ],
        'success' => [
            'icon' => 'check-circle',
            'msg' => 'Operasi berhasil dilakukan.'
        ],
        'danger' => [
            'icon' => 'alert-octagon',
            'msg' => 'Terjadi kesalahan sistem.'
        ],
        'warning' => [
            'icon' => 'alert-triangle',
            'msg' => 'Perhatikan peringatan ini.'
        ],
        'info' => [
            'icon' => 'info',
            'msg' => 'Informasi tambahan untuk user.'
        ],
        'light' => [
            'icon' => 'sun',
            'msg' => 'Mode terang diaktifkan.'
        ],
        'dark' => [
            'icon' => 'moon',
            'msg' => 'Mode gelap diaktifkan.'
        ]
    ];
@endphp

    <div class="row">
        <div class="col-md-12">
            <h1 class="text-2xl font-bold tracking-tight mb-0">Alerts</h1>
            <p class="mb-3">
                Layanan pesan umpan balik kontekstual untuk tindakan pengguna.
            </p>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Basic Alerts</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        @foreach($alerts as $type => $data)
                            <div class="alert alert-{{ $type }}" role="alert">
                                <div class="alert-icon">
                                    <i data-lucide="{{ $data['icon'] }}"></i>
                                </div>
                                <div class="alert-content">
                                    <div class="alert-title mb-0">{{ ucfirst($type) }} Alert</div>
                                    <div class="alert-text">{{ $data['msg'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Accent Border Alerts</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        @foreach($alerts as $type => $data)
                        @php
                            $varMap = ['light' => 'border', 'dark' => 'text-primary'];
                            $varName = $varMap[$type] ?? $type;
                            $borderClass = "border-start-$type";
                            if($type == 'light') $borderClass = "border-start-light";
                            if($type == 'dark') $borderClass = "border-start-dark";
                        @endphp
                            <div class="alert alert-{{ $type }} border-start border-4 border-top-0 border-end-0 border-bottom-0 {{ $borderClass }}" role="alert">
                                <div class="alert-icon">
                                    <i data-lucide="{{ $data['icon'] }}"></i>
                                </div>
                                <div class="alert-content">
                                    <div class="alert-title mb-0">{{ ucfirst($type) }} Accent</div>
                                    <div class="alert-text">{{ $data['msg'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Solid Alerts</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        @foreach($alerts as $type => $data)
                        @php
                            $solidClass = "bg-$type text-white border-0";
                            if($type == 'light') $solidClass = "bg-light text-dark border";
                            if($type == 'secondary') $solidClass = "bg-secondary text-dark border-0";
                        @endphp
                            <div class="alert {{ $solidClass }}" role="alert">
                                <div class="alert-icon">
                                    <i data-lucide="{{ $data['icon'] }}"></i>
                                </div>
                                <div class="alert-content">
                                    <div class="alert-title mb-0">{{ ucfirst($type) }} Solid</div>
                                    <div class="alert-text">{{ $data['msg'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Outline Alerts</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        @foreach($alerts as $type => $data)
                        @php
                            $textClass = "text-$type";
                            if($type == 'light') $textClass = "text-dark dark:text-light";
                        @endphp
                            <div class="alert bg-transparent border border-dashed border-{{ $type }} {{ $textClass }}" role="alert">
                                <div class="alert-icon">
                                    <i data-lucide="{{ $data['icon'] }}"></i>
                                </div>
                                <div class="alert-content">
                                    <div class="alert-title mb-0">{{ ucfirst($type) }} Outline</div>
                                    <div class="alert-text">{{ $data['msg'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Inline Alerts</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        @foreach($alerts as $type => $data)
                        <div class="alert alert-{{ $type }} alert-inline" role="alert">
                            <div class="alert-icon">
                                <i data-lucide="{{ $data['icon'] }}"></i>
                            </div>
                            <div class="alert-content">
                                <div class="alert-text">
                                    <strong>{{ ucfirst($type) }}:</strong> {{ $data['msg'] }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Dismissible Alerts</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-4">

                        <div class="alert alert-primary alert-dismissible border-start border-4 border-top-0 border-end-0 border-bottom-0 border-start-primary" role="alert">
                            <div class="alert-icon">
                                <i data-lucide="alert-circle"></i>
                            </div>
                            <div class="alert-content">
                                <div class="alert-title mb-0">Accent</div>
                                <div class="alert-text">Alert description text goes here.</div>
                            </div>
                            <button type="button" class="alert-close" aria-label="Close">
                                <i data-lucide="x"></i>
                            </button>
                        </div>
                        
                        <div class="alert alert-primary alert-dismissible" role="alert">
                            <div class="alert-icon">
                                <i data-lucide="alert-circle"></i>
                            </div>
                            <div class="alert-content">
                                <div class="alert-title mb-0">Basic</div>
                                <div class="alert-text">Alert description text goes here.</div>
                            </div>
                            <button type="button" class="alert-close" aria-label="Close">
                                <i data-lucide="x"></i>
                            </button>
                        </div>

                        <div class="alert bg-primary text-white border-0 alert-dismissible" role="alert">
                            <div class="alert-icon">
                                <i data-lucide="alert-circle"></i>
                            </div>
                            <div class="alert-content">
                                <div class="alert-title mb-0">Solid</div>
                                <div class="alert-text">Alert description text goes here.</div>
                            </div>
                            <button type="button" class="alert-close" aria-label="Close">
                                <i data-lucide="x"></i>
                            </button>
                        </div>

                        <div class="alert bg-transparent border border-dashed border-primary text-primary alert-dismissible" role="alert">
                            <div class="alert-icon">
                                <i data-lucide="alert-circle"></i>
                            </div>
                            <div class="alert-content">
                                <div class="alert-title mb-0">Outline</div>
                                <div class="alert-text">Alert description text goes here.</div>
                            </div>
                            <button type="button" class="alert-close" aria-label="Close">
                                <i data-lucide="x"></i>
                            </button>
                        </div>

                        <div class="alert alert-primary alert-inline alert-dismissible" role="alert">
                            <div class="alert-icon">
                                <i data-lucide="alert-circle"></i>
                            </div>
                            <div class="alert-content">
                                <div class="alert-text">
                                    <strong>Inline:</strong> Alert description text goes here.
                                </div>
                            </div>
                            <button type="button" class="alert-close" aria-label="Close">
                                <i data-lucide="x"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection