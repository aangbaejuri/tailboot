@extends('demo.documentation.docside', ['title' => 'Buttons'])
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
            <h1 class="text-2xl font-bold tracking-tight mb-0">Buttons</h1>
            <p class="mb-3">
                Gunakan style tombol Bootstrap yang diperbarui untuk aksi dalam form, dialog, dan lainnya.
            </p>
        </div>
        
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Solid Buttons</h3>
                </div>
                <div class="card-body">
                    <div class="flex flex-wrap items-center gap-2">
                        @foreach($colors as $color => $label)
                            <button type="button" class="btn btn-{{ $color }}">{{ $label }}</button>
                        @endforeach
                        <button type="button" class="btn btn-link">Link</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Soft Buttons</h3>
                </div>
                <div class="card-body">
                    <div class="flex flex-wrap items-center gap-2">
                        @foreach($colors as $color => $label)
                            <button type="button" class="btn btn-soft-{{ $color }}">{{ $label }}</button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Outline Buttons</h3>
                </div>
                <div class="card-body">
                    <div class="flex flex-wrap items-center gap-2">
                        @foreach($colors as $color => $label)
                            <button type="button" class="btn btn-outline-{{ $color }}">{{ $label }}</button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Ghost Buttons</h3>
                </div>
                <div class="card-body">
                    <div class="flex flex-wrap items-center gap-2">
                        @foreach($colors as $color => $label)
                            <button type="button" class="btn btn-ghost-{{ $color }}">{{ $label }}</button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Sizes & States</h3>
                </div>
                <div class="card-body">
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" class="btn btn-primary btn-sm">Small Button</button>
                        <button type="button" class="btn btn-primary">Default Button</button>
                        <button type="button" class="btn btn-primary btn-lg">Large Button</button>

                        <div class="w-px h-8 bg-gray-200 mx-2"></div>

                        <button type="button" class="btn btn-primary" disabled>Disabled</button>
                        <button type="button" class="btn btn-secondary" disabled>Disabled</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Icon Buttons (Complete)</h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-sm font-medium w-24">Left Icon:</span>
                            <button type="button" class="btn btn-primary">
                                <i data-lucide="plus" class="w-4 h-4"></i> Add New
                            </button>
                            <button type="button" class="btn btn-soft-danger">
                                <i data-lucide="trash" class="w-4 h-4"></i> Delete
                            </button>
                            <button type="button" class="btn btn-outline-secondary">
                                <i data-lucide="printer" class="w-4 h-4"></i> Print
                            </button>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-sm font-medium w-24">Right Icon:</span>
                            <button type="button" class="btn btn-primary">
                                Next Step <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </button>
                            <button type="button" class="btn btn-success">
                                Complete <i data-lucide="check" class="w-4 h-4"></i>
                            </button>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-sm font-medium w-24">Icon Only:</span>
                            <button type="button" class="btn btn-primary btn-icon-only">
                                <i data-lucide="search" class="w-4 h-4"></i>
                            </button>
                            <button type="button" class="btn btn-soft-warning btn-icon-only">
                                <i data-lucide="bell" class="w-4 h-4"></i>
                            </button>
                            <button type="button" class="btn btn-outline-info btn-icon-only">
                                <i data-lucide="info" class="w-4 h-4"></i>
                            </button>
                            <button type="button" class="btn btn-ghost-danger btn-icon-only">
                                <i data-lucide="heart" class="w-4 h-4"></i>
                            </button>

                            <div class="w-px h-6 bg-gray-200 mx-2"></div>

                            <button type="button" class="btn btn-primary btn-circle">
                                <i data-lucide="user" class="w-4 h-4"></i>
                            </button>
                            <button type="button" class="btn btn-soft-success btn-circle">
                                <i data-lucide="check" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Button Groups</h3>
                </div>
                <div class="card-body">
                    <div class="flex flex-wrap gap-4">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-primary">Left</button>
                            <button type="button" class="btn btn-primary">Middle</button>
                            <button type="button" class="btn btn-primary">Right</button>
                        </div>

                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-secondary">Years</button>
                            <button type="button" class="btn btn-outline-secondary">Months</button>
                            <button type="button" class="btn btn-outline-secondary">Days</button>
                        </div>

                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-soft-danger btn-icon-only"><i data-lucide="align-left" class="w-4 h-4"></i></button>
                            <button type="button" class="btn btn-soft-danger btn-icon-only"><i data-lucide="align-center" class="w-4 h-4"></i></button>
                            <button type="button" class="btn btn-soft-danger btn-icon-only"><i data-lucide="align-right" class="w-4 h-4"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Loading & Badges</h3>
                </div>
                <div class="card-body">
                    <div class="flex flex-wrap gap-4">
                        <div class="flex items-center gap-2">
                            <button class="btn btn-primary btn-loading">Loading...</button>
                            <button class="btn btn-outline-secondary btn-loading">Processing</button>
                            <button class="btn btn-success btn-loading">Memuat</button>
                            <div class="w-px h-8 bg-gray-200 mx-2"></div>
                            <button class="btn btn-primary btn-loading btn-loading-pure p-3"></button>
                            <button class="btn btn-soft-danger btn-icon-only btn-loading btn-loading-pure">
                                <i data-lucide="trash" class="w-4 h-4"></i> <!-- Icon hidden by pure mode -->
                            </button>
                        </div>

                        <div class="w-px h-8 bg-gray-200 mx-2"></div>

                        <div class="flex items-center gap-2">
                            <button type="button" class="btn btn-primary relative">
                                Notifications <span class="badge badge-circle bg-danger text-white ms-2">4</span>
                            </button>

                            <button type="button" class="btn btn-soft-secondary relative">
                                Messages
                                <span class="absolute -top-1 -right-1 flex h-3 w-3">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Pagination</h3>
                </div>
                <div class="card-body">
                    <nav aria-label="Page navigation example">
                        <ul class="pagination">
                            <li class="page-item disabled">
                                <a class="page-link" href="#" aria-label="Previous">
                                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                                </a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item"><span class="page-link">...</span></li>
                            <li class="page-item"><a class="page-link" href="#">10</a></li>
                            <li class="page-item">
                                <a class="page-link" href="#" aria-label="Next">
                                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Block Buttons</h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary" type="button">Block Button</button>
                        <button class="btn btn-soft-secondary" type="button">Block Button</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection