@extends('demo.documentation.docside', ['title' => 'Navbar'])
@section('content')

    <div class="row">
        <div class="col-md-12">
            <h1 class="text-2xl font-bold tracking-tight mb-0">Navbar</h1>
            <p class="mb-3">
                Contoh untuk header navigasi responsif yang kuat dari Ang Template.
            </p>
        </div>

        <div class="col-md-12">
            <div class="card mb-3">
                <div class="card-body p-3">
                    <h3 class="fw-bold tracking-tight mb-0">Glassmorphism <span class="badge bg-primary-subtle text-primary text-xs align-top ms-2">Exclusive</span></h3>
                    <p class="text-secondary mb-0">Gunakan <code>.navbar-glass</code> untuk efek blur/frosted glass yang modern. Sangat cocok diletakkan di atas konten bergambar.</p>
                </div>
            </div>

            <div class="card border shadow-sm mb-5 overflow-hidden">
                <!-- Background Image -->
                <div class="p-5 position-relative" style="background: url('https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=2564&auto=format&fit=crop') center/cover no-repeat; min-height: 400px;">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-10"></div>

                    <!-- Glass Navbar -->
                    <nav class="navbar navbar-expand-lg navbar-glass rounded border-0 shadow-lg px-4 py-3 position-relative z-1 mb-5">
                        <div class="container-fluid">
                            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="#">
                                <div class="bg-white bg-opacity-25 p-1 rounded-circle d-flex align-items-center justify-content-center backdrop-blur text-primary">
                                    <i data-lucide="layers" class="w-5 h-5"></i>
                                </div>
                                <span class="text-dark">GlassNav</span>
                            </a>
                            <button class="navbar-toggler" type="button" data-target="#navGlassDemo">
                                <i data-lucide="menu" class="w-6 h-6"></i>
                            </button>
                            <div class="collapse navbar-collapse" id="navGlassDemo">
                                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-medium">
                                    <li class="nav-item"><a class="nav-link active text-primary fw-bold" href="#">Overview</a></li>
                                    <li class="nav-item"><a class="nav-link text-dark" href="#">Products</a></li>
                                    <li class="nav-item"><a class="nav-link text-dark" href="#">Solutions</a></li>
                                </ul>
                                <a href="#" class="btn btn-dark rounded-pill px-4 shadow-sm">Get Started</a>
                            </div>
                        </div>
                    </nav>

                    <div class="text-center text-white position-relative z-1 mt-5">
                        <h1 class="display-4 fw-bolder mb-3">Beautiful Translucency</h1>
                        <p class="lead opacity-90">Content slides seamlessly behind the navigation bar.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection