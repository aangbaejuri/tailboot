@extends('demo.documentation.docside', ['title' => 'Form Control'])
@section('content')

    <div class="row">
        <div class="col-md-12">
            <h1 class="text-2xl font-bold tracking-tight mb-0">Form Control</h1>
            <p class="mb-3">
                Styling form dasar untuk input teks, email, password, dan lainnya.
            </p>

            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title mb-0">Basic Inputs</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Text Input</label>
                            <input type="text" class="form-control" placeholder="Enter text...">
                            <div class="form-text">Helper text untuk memberikan petunjuk tambahan</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email Input</label>
                            <input type="email" class="form-control" placeholder="name@example.com">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">URL Input</label>
                            <input type="url" class="form-control" placeholder="https://example.com">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Password Input</label>
                            <input type="password" class="form-control" value="password123">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Number Input</label>
                            <input type="number" class="form-control" placeholder="0" min="0">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Readonly Input</label>
                            <input type="text" class="form-control" value="Readonly value" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Disabled Input</label>
                            <input type="text" class="form-control" value="Disabled value" disabled>
                        </div>

                        <div class="col-md-12"><hr class="mt-2"></div>

                        <div class="col-12">
                            <label class="form-label">Input SM</label>
                            <input type="text" class="form-control form-control-sm" placeholder="Enter text...">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Input LG</label>
                            <input type="text" class="form-control form-control-lg" placeholder="Enter text...">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title mb-0">Textarea</h3>
                </div>
                <div class="card-body">
                    <div>
                        <label class="form-label">Example Textarea</label>
                        <textarea class="form-control" rows="3" placeholder="Tulis deskripsi..."></textarea>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title mb-0">File Input</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Upload File</label>
                            <input type="file" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Multiple Files</label>
                            <input type="file" class="form-control" multiple>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Disabled File Input</label>
                            <input type="file" class="form-control" disabled>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title mb-0">Color Picker</h3>
                </div>
                <div class="card-body">
                    <div>
                        <label class="form-label">Color Input</label>
                        <div class="flex items-center gap-3">
                            <input type="color" class="form-control w-12 h-10 p-1 cursor-pointer flex-none" value="#2E7DF6">
                            <input type="text" class="form-control" value="#2E7DF6" readonly>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection