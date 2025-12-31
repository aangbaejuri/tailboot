@extends('demo.documentation.docside', ['title' => 'Dropdowns & Tooltips'])
@section('content')

@php
    $colors = [
        'primary',
        'secondary',
        'success',
        'danger',
        'warning',
        'info',
        'dark'
    ];
@endphp

    <div class="row">
        <div class="col-md-12">
            <h1 class="text-2xl font-bold tracking-tight mb-0">Dropdowns & Tooltips</h1>
            <p>
                Menu kontekstual dan indikator informasi dengan dukungan multi-arah.
            </p>
        </div>

        <!-- Dropdown Directions -->
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h5 class="card-title mb-0">Dropdown Directions</h5>
                        <p class="text-sm text-secondary mb-0">Dukungan arah menu: Standard, Dropup, Dropstart, dan Dropend.</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="p-5 bg-light rounded d-flex flex-wrap gap-3 justify-content-center align-items-center">

                        <!-- Dropend (Right) -->
                        <div class="btn-group dropend">
                            <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown">
                                Dropend
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <h6 class="dropdown-header">Dropdown End</h6>
                                </li>
                                <li><a class="dropdown-item" href="#">Action</a></li>
                                <li><a class="dropdown-item" href="#">Another action</a></li>
                            </ul>
                        </div>

                        <!-- Dropup (Top) -->
                        <div class="btn-group dropup">
                            <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown">
                                Dropup
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <h6 class="dropdown-header">Dropdown Up</h6>
                                </li>
                                <li><a class="dropdown-item" href="#">Action</a></li>
                                <li><a class="dropdown-item" href="#">Another action</a></li>
                            </ul>
                        </div>

                        <!-- Dropdown (Bottom) -->
                        <div class="dropdown">
                            <button class="btn btn-secondary dropdown-toggle" type="button" data-toggle="dropdown">
                                Dropdown
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <h6 class="dropdown-header">Dropdown Down</h6>
                                </li>
                                <li><a class="dropdown-item" href="#">Action</a></li>
                                <li><a class="dropdown-item" href="#">Another action</a></li>
                            </ul>
                        </div>

                        <!-- Dropstart (Left) -->
                        <div class="btn-group dropstart">
                            <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown">
                                Dropstart
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <h6 class="dropdown-header">Dropdown Start</h6>
                                </li>
                                <li><a class="dropdown-item" href="#">Action</a></li>
                                <li><a class="dropdown-item" href="#">Another action</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dropdown Content Types -->
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-header">
                    <div>
                        <h5 class="card-title mb-0">Content Types</h5>
                        <p class="text-sm text-secondary mb-0">Header, Divider, Text, dan Forms.</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="dropdown w-100">
                        <button class="btn btn-white w-100 d-flex justify-content-between align-items-center dropdown-toggle" type="button" data-toggle="dropdown">
                            <span>Complex Menu</span>
                        </button>
                        <ul class="dropdown-menu w-100">
                            <li>
                                <h6 class="dropdown-header">Text Content</h6>
                            </li>
                            <li>
                                <div class="px-4 py-2 text-sm text-secondary">
                                    <p class="mb-0" style="white-space: normal; min-width: 200px;">
                                        Anda dapat menaruh teks bebas di dalam menu dropdown.
                                    </p>
                                </div>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <h6 class="dropdown-header">Interactive</h6>
                            </li>
                            <li><a class="dropdown-item active" href="#">Active Item</a></li>
                            <li><a class="dropdown-item disabled" href="#">Disabled Item</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li class="p-3">
                                <form>
                                    <div class="mb-3">
                                        <label class="form-label text-xs fw-bold text-uppercase text-secondary">Email address</label>
                                        <input type="email" class="form-control form-control-sm" placeholder="email@example.com">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label text-xs fw-bold text-uppercase text-secondary">Password</label>
                                        <input type="password" class="form-control form-control-sm" placeholder="Password">
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm w-100">Sign in</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dropdown Styles -->
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-header">
                    <div>
                        <h5 class="card-title mb-0">Styles & Icons</h5>
                        <p class="text-sm text-secondary mb-0">Dark mode dan integrasi Icon.</p>
                    </div>
                </div>
                <div class="card-body d-flex flex-column gap-3">

                    <!-- Icon Menu -->
                    <div class="dropdown w-100">
                        <button class="btn btn-dark w-100 d-flex justify-content-between align-items-center dropdown-toggle" type="button" data-toggle="dropdown">
                            <span><i data-lucide="moon" class="w-4 h-4 d-inline me-1"></i> Dark Menu</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-dark w-100">
                            <li><a class="dropdown-item active" href="#">Active</a></li>
                            <li><a class="dropdown-item" href="#">Another action</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#"><i data-lucide="trash-2" class="w-4 h-4 me-2"></i> Delete</a></li>
                        </ul>
                    </div>

                    <!-- Custom Width -->
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-toggle="dropdown">
                            Custom Width & Alignment
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" style="min-width: 250px;">
                            <li><a class="dropdown-item" href="#">Menu is right-aligned</a></li>
                            <li><a class="dropdown-item" href="#">Fixed min-width: 250px</a></li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>

        <!-- Tooltip Directions (Interactive) -->
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h5 class="card-title mb-0">Tooltip Directions</h5>
                        <p class="text-sm text-secondary mb-0">Arah bantuan kontekstual (Hover tombol di bawah).</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="p-5 bg-light rounded d-flex flex-wrap justify-content-center gap-4">
                        <button class="btn btn-outline-secondary" data-toggle="tooltip" data-placement="top" title="Tooltip on Top">
                            Tooltip Top
                        </button>
                        <button class="btn btn-outline-secondary" data-toggle="tooltip" data-placement="right" title="Tooltip on Right">
                            Tooltip Right
                        </button>
                        <button class="btn btn-outline-secondary" data-toggle="tooltip" data-placement="bottom" title="Tooltip on Bottom">
                            Tooltip Bottom
                        </button>
                        <button class="btn btn-outline-secondary" data-toggle="tooltip" data-placement="left" title="Tooltip on Left">
                            Tooltip Left
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tooltip Colors -->
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h5 class="card-title mb-0">Tooltip Colors</h5>
                        <p class="text-sm text-secondary mb-0">Varian warna semantik untuk tooltip.</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-center gap-4">
                        @foreach($colors as $color)
                            <div class="tooltip-wrapper">
                                <button class="btn btn-{{ $color }}">{{ ucfirst($color) }}</button>
                                <div class="tooltip tooltip-top tooltip-{{ $color }} show">{{ ucfirst($color) }} Tooltip</div>
                            </div>
                        @endforeach
                        <div class="tooltip-wrapper">
                            <button class="btn btn-white border">Light</button>
                            <div class="tooltip tooltip-top tooltip-light show">Light Tooltip</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection