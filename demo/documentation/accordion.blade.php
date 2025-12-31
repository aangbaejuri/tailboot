@extends('demo.documentation.docside', ['title' => 'Accordion'])
@section('content')

    <div class="row">
        <div class="col-md-12">
            <h1 class="text-2xl font-bold tracking-tight mb-0">Accordion</h1>
            <p class="text-lg text-secondary">
                Bangun accordion yang dapat diciutkan secara vertikal bersama dengan komponen collapse kami.
            </p>
        </div>

        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h5 class="card-title mb-0">Basic Example</h5>
                        <p class="text-sm text-secondary mb-0">Accordion standar dengan gaya card terpisah.</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="accordion" id="accordionBasic">
                        <div class="accordion-item active">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button">
                                    <span>Accordion Item #1</span>
                                    <i data-lucide="chevron-down" class="accordion-icon"></i>
                                </button>
                            </h2>
                            <div class="accordion-collapse show" data-bs-parent="#accordionBasic">
                                <div class="accordion-body">
                                    <div class="accordion-content">
                                        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button">
                                    <span>Accordion Item #2</span>
                                    <i data-lucide="chevron-down" class="accordion-icon"></i>
                                </button>
                            </h2>
                            <div class="accordion-collapse" data-bs-parent="#accordionBasic">
                                <div class="accordion-body">
                                    <div class="accordion-content">
                                        Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button">
                                    <span>Accordion Item #3</span>
                                    <i data-lucide="chevron-down" class="accordion-icon"></i>
                                </button>
                            </h2>
                            <div class="accordion-collapse" data-bs-parent="#accordionBasic">
                                <div class="accordion-body">
                                    <div class="accordion-content">
                                        Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <div>
                        <h5 class="card-title mb-0">Flush Variant</h5>
                        <p class="text-sm text-secondary mb-0">Desain menyatu tanpa border luar.</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="accordion accordion-flush" id="accordionFlush">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button">
                                    <span>Flush Item #1</span>
                                    <i data-lucide="chevron-down" class="accordion-icon"></i>
                                </button>
                            </h2>
                            <div class="accordion-collapse show" data-bs-parent="#accordionFlush">
                                <div class="accordion-body">
                                    <div class="accordion-content">
                                        Placeholder content for this accordion to demonstrate the flush class.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button">
                                    <span>Flush Item #2</span>
                                    <i data-lucide="chevron-down" class="accordion-icon"></i>
                                </button>
                            </h2>
                            <div class="accordion-collapse" data-bs-parent="#accordionFlush">
                                <div class="accordion-body">
                                    <div class="accordion-content">
                                        Another placeholder content for the second flush item.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <div>
                        <h5 class="card-title mb-0">Borderless Variant</h5>
                        <p class="text-sm text-secondary mb-0">Minimalis tanpa dekorasi border.</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="accordion accordion-borderless" id="accordionBorderless">
                        <div class="accordion-item active">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button">
                                    <span>Borderless Item #1</span>
                                    <i data-lucide="chevron-down" class="accordion-icon"></i>
                                </button>
                            </h2>
                            <div class="accordion-collapse show" data-bs-parent="#accordionBorderless">
                                <div class="accordion-body">
                                    <div class="accordion-content">
                                        <strong>Minimalist.</strong> Focuses purely on content hierarchy without visual noise.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button">
                                    <span>Borderless Item #2</span>
                                    <i data-lucide="chevron-down" class="accordion-icon"></i>
                                </button>
                            </h2>
                            <div class="accordion-collapse" data-bs-parent="#accordionBorderless">
                                <div class="accordion-body">
                                    <div class="accordion-content">
                                        <strong>Clean.</strong> Perfect for FAQs or simple text-based expandable sections.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <div>
                        <h5 class="card-title mb-0">Joined Accordion</h5>
                        <p class="text-sm text-secondary mb-0">Varian menyatu tanpa jarak antar item (Gapless).</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="accordion accordion-joined" id="accordionJoined">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button">
                                    <span>Joined Item #1</span>
                                    <i data-lucide="chevron-down" class="accordion-icon"></i>
                                </button>
                            </h2>
                            <div class="accordion-collapse show" data-bs-parent="#accordionJoined">
                                <div class="accordion-body">
                                    <div class="accordion-content">
                                        Items are stacked directly on top of each other with collapsed borders. Radius is applied only to the container.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button">
                                    <span>Joined Item #2</span>
                                    <i data-lucide="chevron-down" class="accordion-icon"></i>
                                </button>
                            </h2>
                            <div class="accordion-collapse" data-bs-parent="#accordionJoined">
                                <div class="accordion-body">
                                    <div class="accordion-content">
                                        Perfect for distinct lists that function as a single unit or panel.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button">
                                    <span>Joined Item #3</span>
                                    <i data-lucide="chevron-down" class="accordion-icon"></i>
                                </button>
                            </h2>
                            <div class="accordion-collapse" data-bs-parent="#accordionJoined">
                                <div class="accordion-body">
                                    <div class="accordion-content">
                                        Last item gets the bottom radius.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <div>
                        <h5 class="card-title mb-0">Plus/Minus Icons</h5>
                        <p class="text-sm text-secondary mb-0">Menggunakan ikon tambah/kurang sebagai indikator.</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="accordion accordion-plus-minus" id="accordionPlusMinus">
                        <div class="accordion-item active">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button">
                                    <span>Plus/Minus Item #1</span>
                                    <div class="accordion-icon">
                                        <i data-lucide="plus" class="icon-plus"></i>
                                        <i data-lucide="minus" class="icon-minus"></i>
                                    </div>
                                </button>
                            </h2>
                            <div class="accordion-collapse show" data-bs-parent="#accordionPlusMinus">
                                <div class="accordion-body">
                                    <div class="accordion-content">
                                        Indikator berubah dari Plus (+) saat tertutup menjadi Minus (-) saat terbuka.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button">
                                    <span>Plus/Minus Item #2</span>
                                    <div class="accordion-icon">
                                        <i data-lucide="plus" class="icon-plus"></i>
                                        <i data-lucide="minus" class="icon-minus"></i>
                                    </div>
                                </button>
                            </h2>
                            <div class="accordion-collapse" data-bs-parent="#accordionPlusMinus">
                                <div class="accordion-body">
                                    <div class="accordion-content">
                                        Solusi alternatif selain Chevron untuk indikasi ekspansi konten.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection