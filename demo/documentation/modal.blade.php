@extends('demo.documentation.docside', ['title' => 'Modals'])
@section('content')

@php
    $sizes = [
        'sm' => 'Small Modal',
        'lg' => 'Large Modal',
        'xl' => 'Extra Large Modal'
    ];
@endphp

    <div class="row">
        <div class="col-md-12">
            <h1 class="text-2xl font-bold tracking-tight mb-0">Modal</h1>
            <p class="mb-3">
                Menambahkan dialog ke situs Anda untuk kotak cahaya, notifikasi pengguna, atau konten yang sepenuhnya dipersonalisasi.
            </p>
        </div>

        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Live Demo</h3>
                </div>
                <div class="card-body">
                    <button type="button" class="btn btn-primary" onclick="showModal('#exampleModal')">
                        Launch demo modal
                    </button>

                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                                    <button type="button" class="modal-close" data-bs-dismiss="modal" aria-label="Close">
                                        <i data-lucide="x" class="w-5 h-5"></i>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    Woohoo, you're reading this text in a modal!
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary">Save changes</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Static Backdrop</h3>
                </div>
                <div class="card-body">
                    <button type="button" class="btn btn-primary" onclick="showModal('#staticBackdrop')">
                        Launch static backdrop modal
                    </button>

                    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="staticBackdropLabel">Modal title</h5>
                                    <button type="button" class="modal-close" data-bs-dismiss="modal" aria-label="Close">
                                        <i data-lucide="x" class="w-5 h-5"></i>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    I will not close if you click outside me. Don't even try to press escape key.
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary">Understood</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Vertically Centered</h3>
                </div>
                <div class="card-body">
                    <button type="button" class="btn btn-primary" onclick="showModal('#centeredModal')">
                        Vertically Centered
                    </button>

                    <div class="modal fade" id="centeredModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Vertically Centered</h5>
                                    <button type="button" class="modal-close" data-bs-dismiss="modal" aria-label="Close">
                                        <i data-lucide="x" class="w-5 h-5"></i>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    This is a vertically centered modal.
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary">Save</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Modal Sizes</h3>
                </div>
                <div class="card-body">
                    <div class="flex flex-wrap gap-2">
                        @foreach($sizes as $size => $label)
                            <button type="button" class="btn btn-primary" onclick="showModal('#modal-{{ $size }}')">
                                {{ $label }}
                            </button>

                            <div class="modal fade" id="modal-{{ $size }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-{{ $size }}">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">{{ $label }}</h5>
                                            <button type="button" class="modal-close" data-bs-dismiss="modal" aria-label="Close">
                                                <i data-lucide="x" class="w-5 h-5"></i>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            This is a {{ $size }} modal example.
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <button type="button" class="btn btn-primary" onclick="showModal('#modal-fullscreen')">
                            Fullscreen Modal
                        </button>
                        <div class="modal fade" id="modal-fullscreen" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-fullscreen">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Fullscreen Modal</h5>
                                        <button type="button" class="modal-close" data-bs-dismiss="modal" aria-label="Close">
                                            <i data-lucide="x" class="w-5 h-5"></i>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        This is a fullscreen modal.
                                    </div>
                                    <!-- Footer removed as per request (Header close button is sufficient) -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Universal Modal (AJAX) -->
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Universal Modal (AJAX)</h3>
                </div>
                <div class="card-body">
                    <p class="mb-3">
                        Gunakan fungsi <code>openModal(url, title, size, variation)</code>. Default size adalah <code>lg</code>.
                        <br>
                        <strong>Variation:</strong> <code>centered</code>, <code>scrollable</code>, <code>static</code> (bisa digabung dengan spasi).
                    </p>

                    <div class="flex flex-col gap-4">
                        <!-- Sizes -->
                        <div>
                            <h6 class="font-bold mb-2">Sizes</h6>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" class="btn btn-success" onclick="openModal('{{ url('/docs/test') }}', 'Modal Small', 'sm')">
                                    Small (sm)
                                </button>
                                <button type="button" class="btn btn-success" onclick="openModal('{{ url('/docs/test') }}', 'Modal Medium', 'md')">
                                    Medium (md)
                                </button>
                                <button type="button" class="btn btn-primary" onclick="openModal('{{ url('/docs/test') }}', 'Modal Default (lg)', 'lg')">
                                    Default (lg)
                                </button>
                                <button type="button" class="btn btn-success" onclick="openModal('{{ url('/docs/test') }}', 'Modal Extra Large', 'xl')">
                                    Extra Large (xl)
                                </button>
                                <button type="button" class="btn btn-success" onclick="openModal('{{ url('/docs/test') }}', 'Modal Fullscreen', 'fullscreen')">
                                    Fullscreen
                                </button>
                            </div>
                        </div>

                        <!-- Variations -->
                        <div>
                            <h6 class="font-bold mb-2">Variations</h6>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" class="btn btn-soft-primary" onclick="openModal('{{ url('/docs/test') }}', 'Vertically Centered', 'md', 'centered')">
                                    <i data-lucide="align-center-vertical" class="w-4 h-4 me-1"></i> Centered
                                </button>
                                <button type="button" class="btn btn-soft-success" onclick="openModal('{{ url('/docs/test') }}', 'Static Backdrop (Cannot Click Outside)', 'md', 'centered static')">
                                    <i data-lucide="lock" class="w-4 h-4 me-1"></i> Static & Centered
                                </button>
                                <button type="button" class="btn btn-soft-info" onclick="openModal('{{ url('/docs/test') }}', 'Scrollable Content', 'md', 'scrollable')">
                                    <i data-lucide="scroll-text" class="w-4 h-4 me-1"></i> Scrollable
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection