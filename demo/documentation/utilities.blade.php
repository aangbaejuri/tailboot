@extends('demo.documentation.docside', ['title' => 'Utilities'])
@section('content')

    <div class="row">
        <div class="col-md-12">
            <h1 class="text-2xl font-bold tracking-tight mb-0">Utilities</h1>
            <p class="text-lg text-secondary">
                Kumpulan kelas utilitas untuk mempercepat pengembangan UI, mencakup spacing, warna, tipografi, dan efek.
            </p>
        </div>

        <!-- Typography -->
        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h5 class="card-title mb-0">Typography</h5>
                        <p class="text-sm text-secondary mb-0">Helper untuk ukuran teks, bobot, dan alignment.</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light">
                                <p class="display-6">Display 6</p>
                                <p class="lead">Lead Paragraph</p>
                                <p class="small text-secondary">Small text description.</p>
                                <p class="mark">Highlighted text.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex flex-column gap-2">
                                <div class="fw-light">Light Weight</div>
                                <div class="fw-normal">Normal Weight</div>
                                <div class="fw-medium">Medium Weight</div>
                                <div class="fw-semibold">Semibold Weight</div>
                                <div class="fw-bold">Bold Weight</div>
                                <div class="fst-italic">Italic Text</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Colors & Backgrounds -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <div>
                        <h5 class="card-title mb-0">Colors & Backgrounds</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <div class="p-2 bg-primary text-white rounded">.bg-primary</div>
                        <div class="p-2 bg-secondary text-white rounded">.bg-secondary</div>
                        <div class="p-2 bg-success text-white rounded">.bg-success</div>
                        <div class="p-2 bg-danger text-white rounded">.bg-danger</div>
                        <div class="p-2 bg-warning text-white rounded">.bg-warning</div>
                        <div class="p-2 bg-info text-white rounded">.bg-info</div>
                        <div class="p-2 bg-dark text-white rounded">.bg-dark</div>
                        <div class="p-2 bg-light text-dark rounded border">.bg-light</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Borders -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <div>
                        <h5 class="card-title mb-0">Borders</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <div class="p-3 border bg-light">Default</div>
                        <div class="p-3 border border-primary bg-light">Primary</div>
                        <div class="p-3 border border-danger bg-light">Danger</div>
                        <div class="p-3 border border-dashed bg-light">Dashed</div>
                    </div>

                    <h6 class="text-xs font-bold uppercase text-secondary mb-2">Border Width</h6>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="p-3 border border-1">1px</div>
                        <div class="p-3 border border-2">2px</div>
                        <div class="p-3 border border-3">3px</div>
                        <div class="p-3 border border-4">4px</div>
                        <div class="p-3 border border-5">5px</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Spacing -->
        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h5 class="card-title mb-0">Spacing</h5>
                        <p class="text-sm text-secondary mb-0">Menggunakan skala standar Bootstrap (0-5).</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <div class="bg-primary-subtle border border-primary p-0">p-0</div>
                        <div class="bg-primary-subtle border border-primary p-1">p-1</div>
                        <div class="bg-primary-subtle border border-primary p-2">p-2</div>
                        <div class="bg-primary-subtle border border-primary p-3">p-3</div>
                        <div class="bg-primary-subtle border border-primary p-4">p-4</div>
                        <div class="bg-primary-subtle border border-primary p-5">p-5</div>
                    </div>

                    <div class="mt-4">
                        <p class="text-sm mb-2">Example Margin & Gap:</p>
                        <div class="d-flex gap-3 bg-light p-3 border rounded">
                            <div class="p-2 bg-white border shadow-sm">Item 1</div>
                            <div class="p-2 bg-white border shadow-sm">Item 2</div>
                            <div class="p-2 bg-white border shadow-sm">Item 3</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Special Effects -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <div>
                        <h5 class="card-title mb-0">Effects & Animations</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6 class="text-xs font-bold uppercase text-secondary mb-2">Animations</h6>
                        <div class="d-flex gap-3">
                            <div class="p-3 bg-primary text-white rounded animate-wave">Wave</div>
                            <div class="p-3 bg-success text-white rounded fade-in-up">Fade Up</div>
                        </div>
                    </div>

                    <div>
                        <h6 class="text-xs font-bold uppercase text-secondary mb-2">Mask Gradient</h6>
                        <div class="p-4 bg-dark text-white rounded mask-image-gradient">
                            Content with gradient mask fade-out at bottom.
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Helpers -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <div>
                        <h5 class="card-title mb-0">Helpers</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6 class="text-xs font-bold uppercase text-secondary mb-2">Placeholder Image</h6>
                        <div class="bg-placeholder-img rounded" style="height: 150px; width: 100%;"></div>
                    </div>

                    <div>
                        <h6 class="text-xs font-bold uppercase text-secondary mb-2">Image Overlay</h6>
                        <div class="position-relative rounded overflow-hidden" style="height: 100px;">
                            <div class="bg-dark w-100 h-100 position-absolute top-0 start-0 opacity-50"></div>
                            <div class="position-absolute top-50 start-50 translate-middle text-white fw-bold">
                                Overlay Text
                            </div>
                            <div class="bg-primary w-100 h-100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection