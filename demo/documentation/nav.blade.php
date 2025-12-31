@extends('demo.documentation.docside', ['title' => 'Navs & Tabs'])
@section('content')

@php
    $navs = [
        'tabs' => [
            'title' => 'Tabs',
            'desc' => 'Gaya tab standar dengan border bawah.',
            'class' => 'nav-tabs',
            'interactive' => true
        ],
        'pills' => [
            'title' => 'Pills',
            'desc' => 'Gaya pills dengan background solid pada state aktif.',
            'class' => 'nav-pills',
            'interactive' => true
        ],
        'underline' => [
            'title' => 'Underline',
            'desc' => 'Gaya minimalis dengan border bawah sebagai indikator aktif.',
            'class' => 'nav-underline',
            'interactive' => true
        ],
        'pills_soft' => [
            'title' => 'Soft Pills',
            'desc' => 'Variasi pills dengan warna background yang lebih lembut.',
            'class' => 'nav-pills nav-pills-soft',
            'interactive' => true
        ]
    ];
@endphp

    <div class="row">
        <div class="col-md-12">
            <h1 class="text-2xl font-bold tracking-tight mb-0">Navs & Tabs</h1>
            <p class="mb-3">
                Komponen navigasi untuk berpindah antar konten atau halaman.
            </p>
        </div>

        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3 class="card-title mb-0">Base Nav</h3>
                        <p class="text-sm text-secondary mb-0">Navigasi dasar dengan alignment horizontal.</p>
                    </div>
                </div>
                <div class="card-body">
                    <ul class="nav">
                        <li class="nav-item">
                            <a class="nav-link active" href="#">Active</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Link</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Link</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link disabled" href="#">Disabled</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        @foreach($navs as $key => $data)
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title mb-0">{{ $data['title'] }}</h3>
                            <p class="text-sm text-secondary mb-0">{{ $data['desc'] }}</p>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="nav {{ $data['class'] }} mb-3">
                            <li class="nav-item">
                                <button class="nav-link active" data-toggle="tab" data-target="#{{ $key }}-home">Home</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-toggle="tab" data-target="#{{ $key }}-profile">Profile</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-toggle="tab" data-target="#{{ $key }}-contact">Contact</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link disabled">Disabled</button>
                            </li>
                        </ul>
                        <div class="tab-content active" id="{{ $key }}-home">
                            <p>Ini adalah konten untuk tab <strong>Home</strong> pada varian {{ $data['title'] }}.</p>
                        </div>
                        <div class="tab-content" id="{{ $key }}-profile">
                            <p>Ini adalah konten untuk tab <strong>Profile</strong>. Konten dapat berupa teks, form, atau komponen lain.</p>
                        </div>
                        <div class="tab-content" id="{{ $key }}-contact">
                            <p>Ini adalah konten untuk tab <strong>Contact</strong>. Transisi perpindahan tab terjadi secara instan.</p>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3 class="card-title mb-0">Horizontal Alignment</h3>
                        <p class="text-sm text-secondary mb-0">Mengatur posisi item navigasi dengan utility flexbox.</p>
                    </div>
                </div>
                <div class="card-body">
                    <p class="mb-2 text-sm text-secondary">Center Alignment using <code>.justify-content-center</code></p>
                    <ul class="nav justify-content-center mb-4 border p-2 rounded">
                        <li class="nav-item">
                            <a class="nav-link active" href="#">Active</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Link</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Link</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link disabled" href="#">Disabled</a>
                        </li>
                    </ul>

                    <p class="mb-2 text-sm text-secondary">Right Alignment using <code>.justify-content-end</code></p>
                    <ul class="nav justify-content-end border p-2 rounded">
                        <li class="nav-item">
                            <a class="nav-link active" href="#">Active</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Link</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Link</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link disabled" href="#">Disabled</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3 class="card-title mb-0">Vertical Nav</h3>
                        <p class="text-sm text-secondary mb-0">Navigasi vertikal menggunakan <code>.nav-vertical</code>.</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <ul class="nav nav-vertical border p-2 rounded">
                                <li class="nav-item">
                                    <a class="nav-link active" href="#">Active</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#">Link</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#">Link</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link disabled" href="#">Disabled</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3 class="card-title mb-0">Fill & Justify</h3>
                        <p class="text-sm text-secondary mb-0">Mengatur item navigasi agar memenuhi lebar container.</p>
                    </div>
                </div>
                <div class="card-body">
                    <p class="mb-2 text-sm text-secondary"><code>.nav-fill</code>: Item didistribusikan secara proporsional.</p>
                    <ul class="nav nav-pills nav-fill mb-4 border p-2 rounded">
                        <li class="nav-item">
                            <a class="nav-link active" href="#">Active</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Much Longer Nav Link</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Link</a>
                        </li>
                    </ul>

                    <p class="mb-2 text-sm text-secondary"><code>.nav-justified</code>: Item memiliki lebar yang sama persis.</p>
                    <ul class="nav nav-pills nav-justified border p-2 rounded">
                        <li class="nav-item">
                            <a class="nav-link active" href="#">Active</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Much Longer Nav Link</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Link</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

@endsection