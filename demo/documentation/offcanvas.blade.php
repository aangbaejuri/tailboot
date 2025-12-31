@extends('demo.documentation.docside', ['title' => 'Offcanvas'])
@section('content')

@php
    $positions = [
        'start' => 'Left',
        'end' => 'Right',
        'top' => 'Top',
        'bottom' => 'Bottom'
    ];
    $sizes = [
        'sm' => 'Small',
        'md' => 'Medium',
        'lg' => 'Large (Default)',
        'xl' => 'Extra Large',
        'fullscreen' => 'Fullscreen'
    ];
@endphp

    <div class="row">
        <div class="col-md-12">
            <h1 class="text-2xl font-bold tracking-tight mb-0">Offcanvas</h1>
            <p class="mb-3">
                Panel tersembunyi yang muncul dari sisi layar untuk navigasi, keranjang belanja, atau menu filter.
            </p>
        </div>
        
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Static Offcanvas (Click Trigger)</h3>
                </div>
                <div class="card-body">
                    <p class="mb-3">
                        Gunakan <code>data-toggle="offcanvas"</code> dan <code>data-target="#id"</code>.
                        Class posisi: <code>offcanvas-start</code>, <code>offcanvas-end</code>, <code>offcanvas-top</code>, <code>offcanvas-bottom</code>.
                    </p>

                    <button class="btn btn-primary" type="button" data-toggle="offcanvas" data-target="#offcanvasRight">
                        Toggle Right Offcanvas
                    </button>

                    <div class="offcanvas offcanvas-end" id="offcanvasRight" tabindex="-1">
                        <div class="offcanvas-header">
                            <h5 class="offcanvas-title">Offcanvas Right</h5>
                            <button type="button" class="offcanvas-close" onclick="closeAllOffcanvas()">
                                <i data-lucide="x" class="w-5 h-5"></i>
                            </button>
                        </div>
                        <div class="offcanvas-body">
                            Try scrolling the rest of the page to see this option in action.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Universal offcanvas (AJAX) -->
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Universal AJAX Offcanvas</h3>
                </div>
                <div class="card-body">
                    <p class="mb-3">
                        Fungsi JS: <code>openOffcanvas(url, title, size, position)</code>.
                        <br>
                        <strong>Size:</strong> <code>sm</code>, <code>md</code>, <code>lg</code> (default), <code>xl</code>, <code>fullscreen</code>.
                        <br>
                        <strong>Position:</strong> <code>start</code> (left), <code>end</code> (right, default), <code>top</code>, <code>bottom</code>.
                    </p>

                    <div class="flex flex-col gap-4">
                        <!-- Positions -->
                        <div>
                            <h6 class="font-bold mb-2">Positions (Default Size: lg)</h6>
                            <div class="flex flex-wrap gap-2">
                                @foreach($positions as $pos => $label)
                                <button class="btn btn-soft-primary" onclick="openOffcanvas('{{ url('/docs/test') }}', 'Offcanvas {{ $label }}', 'lg', '{{ $pos }}')">
                                    {{ $label }}
                                </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Sizes -->
                        <div>
                            <h6 class="font-bold mb-2">Sizes (Right Position)</h6>
                            <div class="flex flex-wrap gap-2">
                                @foreach($sizes as $size => $label)
                                <button class="btn btn-soft-success" onclick="openOffcanvas('{{ url('/docs/test') }}', 'Size: {{ $label }}', '{{ $size }}', 'end')">
                                    {{ $label }}
                                </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection