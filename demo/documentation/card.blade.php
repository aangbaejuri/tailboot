@extends('demo.documentation.docside', ['title' => 'Cards'])
@section('content')

@php
    $variants = [
        'primary' => 'Primary',
        'secondary' => 'Secondary',
        'success' => 'Success',
        'danger' => 'Danger',
        'warning' => 'Warning',
        'info' => 'Info',
        'dark' => 'Dark'
    ];
@endphp

    <div class="row">
        <div class="col-md-12">
            <h1 class="text-2xl font-bold tracking-tight mb-0">Cards</h1>
            <p class="mb-3">
                Container konten fleksibel dan extensible dengan berbagai opsi header, footer, gambar, dan variasi warna.
            </p>
        </div>

        <div class="col-md-12 mb-3">
            <h3 class="text-lg font-bold mb-3">Basic Examples</h3>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <img src="https://placehold.co/600x400/e2e8f0/1e293b?text=Card+Image" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Card Title</h5>
                            <p class="card-text text-secondary mb-3">Ini adalah contoh teks konten kartu. Anda bisa menaruh deskripsi singkat di sini untuk menjelaskan detailnya.</p>
                            <a href="#" class="btn btn-primary">Go somewhere</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header">
                            Featured
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Special title treatment</h5>
                            <p class="card-text text-secondary mb-3">With supporting text below as a natural lead-in to additional content.</p>
                            <a href="#" class="btn btn-primary">Go somewhere</a>
                        </div>
                        <div class="card-footer text-muted">
                            Last updated 3 mins ago
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Card title</h5>
                            <h6 class="card-subtitle mb-2">Card subtitle</h6>
                            <p class="card-text text-secondary mb-3">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                            <a href="#" class="card-link text-primary hover:underline">Card link</a>
                            <a href="#" class="card-link text-primary hover:underline">Another link</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-3">
            <h3 class="text-lg font-bold mb-3">Horizontal & Overlay</h3>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card card-horizontal h-100">
                        <img src="https://placehold.co/200x300/e2e8f0/1e293b?text=Image" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Horizontal Card</h5>
                            <p class="card-text text-secondary">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                            <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="card h-100 text-white">
                        <img src="https://placehold.co/800x400/1e293b/ffffff?text=Overlay+BG" class="card-img" alt="...">
                        <div class="card-img-overlay">
                            <h5 class="card-title text-white">Card title</h5>
                            <p class="card-text text-white">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                            <p class="card-text text-white">Last updated 3 mins ago</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-12 mb-3">
            <h3 class="text-lg font-bold mb-3">Background Variants</h3>
            <div class="row">
                @foreach($variants as $variant => $label)
                    <div class="col-md-4 mb-4">
                        <div class="card card-{{ $variant }} h-100">
                            <div class="card-header">Header</div>
                            <div class="card-body">
                                <h5 class="card-title">{{ $label }} Card</h5>
                                <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        
        <div class="col-md-12 mb-3">
            <h3 class="text-lg font-bold mb-3">Card Groups</h3>
            <div class="row">
                <div class="col-12">
                    <div class="card-group gap-3">
                        <div class="card">
                            <img src="https://placehold.co/400x200/e2e8f0/1e293b?text=1" class="card-img-top" alt="...">
                            <div class="card-body">
                                <h5 class="card-title">Card title</h5>
                                <p class="card-text text-secondary">This is a wider card with supporting text below as a natural lead-in to additional content.</p>
                            </div>
                            <div class="card-footer">
                                <small class="text-muted">Last updated 3 mins ago</small>
                            </div>
                        </div>
                        <div class="card">
                            <img src="https://placehold.co/400x200/cbd5e1/1e293b?text=2" class="card-img-top" alt="...">
                            <div class="card-body">
                                <h5 class="card-title">Card title</h5>
                                <p class="card-text text-secondary">This card has supporting text below as a natural lead-in to additional content.</p>
                            </div>
                            <div class="card-footer">
                                <small class="text-muted">Last updated 3 mins ago</small>
                            </div>
                        </div>
                        <div class="card">
                            <img src="https://placehold.co/400x200/94a3b8/1e293b?text=3" class="card-img-top" alt="...">
                            <div class="card-body">
                                <h5 class="card-title">Card title</h5>
                                <p class="card-text text-secondary">This is a wider card with supporting text below as a natural lead-in to additional content.</p>
                            </div>
                            <div class="card-footer">
                                <small class="text-muted">Last updated 3 mins ago</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection