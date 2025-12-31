@extends('demo.documentation.docside', ['title' => 'Grid & Container'])
@section('content')

@php
    $sections = [
        [
            'title' => 'Grid Basics',
            'type' => 'basics',
            'desc' => 'Grid system menggunakan container, row, dan col untuk mengatur layout dan alignment konten. Ini dibangun dengan flexbox dan sepenuhnya responsif.'
        ],
        [
            'title' => 'Grid Options',
            'type' => 'options',
            'desc' => 'Bootstrap grid system dapat beradaptasi di enam default breakpoints.'
        ],
        [
            'title' => 'Column Widths',
            'type' => 'widths'
        ],
        [
            'title' => 'Containers',
            'type' => 'containers',
            'desc' => 'Grid system membutuhkan container element. Gunakan .container untuk fixed-width atau .container-fluid untuk width 100%.'
        ],
        [
            'title' => 'Column Offsets',
            'type' => 'offsets',
            'desc' => 'Gunakan class .offset-md-* untuk menggeser kolom ke kanan.'
        ],
        [
            'title' => 'Gutters',
            'type' => 'gutters',
            'desc' => 'Gutters adalah padding antara kolom, digunakan untuk mengatur jarak dan perataan konten. Kelas .g-*, .gx-*, dan .gy-* dapat digunakan.'
        ],
        [
            'title' => 'Utilities Layout',
            'type' => 'utilities',
            'desc' => 'Untuk perubahan layout & display yang lebih cepat/responsif, gunakan utilities kami.'
        ],
        [
            'title' => 'Z-Index Helpers',
            'type' => 'zindex'
        ],
        [
            'title' => 'CSS Grid Helper',
            'type' => 'cssgrid',
            'desc' => 'Gunakan .d-grid untuk membuat element block-level grid. Sangat berguna untuk full-width buttons.'
        ],
    ];
@endphp

    <div class="row">
        <div class="col-md-12">
            <h1 class="text-2xl font-bold tracking-tight mb-0">Grid System</h1>
            <p class="mb-3">
                Gunakan grid system fleksibel kami untuk membangun layout semua bentuk dan ukuran. Sepenuhnya responsif.
            </p>
        </div>

        @foreach($sections as $section)
            <div class="col-md-12 mb-4">
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title mb-0">{{ $section['title'] }}</h3>
                            @if(isset($section['desc']))
                            <p class="text-sm text-secondary mb-0">{{ $section['desc'] }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        @if($section['type'] === 'basics')
                        <div class="row g-3">
                            <div class="col-sm">
                                <div class="p-3 bg-light text-dark border rounded">
                                    One of three columns
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="p-3 bg-light text-dark border rounded">
                                    One of three columns
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="p-3 bg-light text-dark border rounded">
                                    One of three columns
                                </div>
                            </div>
                        </div>
            <pre class="bg-dark text-white p-4 rounded-lg overflow-x-auto text-sm mt-4"><code>&lt;div class="container"&gt;
    &lt;div class="row"&gt;
        &lt;div class="col-sm"&gt;
            One of three columns
        &lt;/div&gt;
        &lt;div class="col-sm"&gt;
            One of three columns
        &lt;/div&gt;
        &lt;div class="col-sm"&gt;
            One of three columns
        &lt;/div&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>

                    @elseif($section['type'] === 'options')
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Breakpoint</th>
                                        <th>Class infix</th>
                                        <th>Dimensions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Extra small</td>
                                        <td>None</td>
                                        <td>&lt; 576px</td>
                                    </tr>
                                    <tr>
                                        <td>Small</td>
                                        <td><code>sm</code></td>
                                        <td>&ge; 576px</td>
                                    </tr>
                                    <tr>
                                        <td>Medium</td>
                                        <td><code>md</code></td>
                                        <td>&ge; 768px</td>
                                    </tr>
                                    <tr>
                                        <td>Large</td>
                                        <td><code>lg</code></td>
                                        <td>&ge; 992px</td>
                                    </tr>
                                    <tr>
                                        <td>Extra large</td>
                                        <td><code>xl</code></td>
                                        <td>&ge; 1200px</td>
                                    </tr>
                                    <tr>
                                        <td>Extra extra large</td>
                                        <td><code>xxl</code></td>
                                        <td>&ge; 1400px</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    @elseif($section['type'] === 'widths')
                        <div class="row g-3 text-center">
                            <div class="col-6">
                                <div class="p-3 bg-primary text-white rounded">.col-6</div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-primary text-white rounded">.col-6</div>
                            </div>
                            <div class="col-4">
                                <div class="p-3 bg-success text-white rounded">.col-4</div>
                            </div>
                            <div class="col-4">
                                <div class="p-3 bg-success text-white rounded">.col-4</div>
                            </div>
                            <div class="col-4">
                                <div class="p-3 bg-success text-white rounded">.col-4</div>
                            </div>
                        </div>
                    @elseif($section['type'] === 'containers')
                        <h5 class="mt-4 mb-2">Default Container</h5>
                        <div class="container p-3 bg-light border rounded mb-3 text-center">
                            .container (max-width changes at breakpoints)
                        </div>
                        <h5 class="mt-4 mb-2">Fluid Container</h5>
                        <div class="container-fluid p-3 bg-info text-white rounded text-center">
                            .container-fluid (width: 100% at all breakpoints)
                        </div>
                    @elseif($section['type'] === 'offsets')
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <div class="p-3 bg-light border rounded">.col-md-4</div>
                            </div>
                            <div class="col-md-4 offset-md-4">
                                <div class="p-3 bg-light border rounded">.col-md-4 .offset-md-4</div>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-3 offset-md-3">
                                <div class="p-3 bg-light border rounded">.col-md-3 .offset-md-3</div>
                            </div>
                            <div class="col-md-3 offset-md-3">
                                <div class="p-3 bg-light border rounded">.col-md-3 .offset-md-3</div>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 offset-md-3">
                                <div class="p-3 bg-light border rounded">.col-md-6 .offset-md-3</div>
                            </div>
                        </div>
                    @elseif($section['type'] === 'gutters')
                        <div class="row g-2 mb-3 text-center text-white">
                            <div class="col-6">
                                <div class="p-3 bg-primary rounded">.g-2</div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-primary rounded">.g-2</div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-primary rounded">.g-2</div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-primary rounded">.g-2</div>
                            </div>
                        </div>
                        <p>Horizontal Gutters (<code>.gx-5</code>)</p>
                        <div class="container overflow-hidden text-center mb-3">
                            <div class="row gx-5 gy-3">
                                <div class="col-6">
                                    <div class="p-3 bg-light border rounded">Custom Gap</div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 bg-light border rounded">Custom Gap</div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 bg-light border rounded">Custom Gap</div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 bg-light border rounded">Custom Gap</div>
                                </div>
                            </div>
                        </div>
                    @elseif($section['type'] === 'utilities')
                        <ul>
                            <li><code>.d-{value}</code> untuk display property.</li>
                            <li><code>.position-{value}</code> untuk positioning.</li>
                            <li><code>.overflow-{value}</code> untuk overflow behavior.</li>
                        </ul>
                        <div class="d-flex p-2 bg-light border mb-2 rounded mb-3">I'm a flexbox container! (d-flex)</div>
                        <div class="d-inline p-2 bg-primary text-white rounded mb-3 me-2">d-inline</div>
                        <div class="d-inline p-2 bg-dark text-white rounded mb-3">d-inline</div>
                    @elseif($section['type'] === 'zindex')
                        <div class="position-relative p-5 bg-light border rounded">
                            <div class="z-3 position-absolute p-3 rounded bg-primary" style="top: 20px; left: 20px;">z-3</div>
                            <div class="z-2 position-absolute p-3 rounded bg-success" style="top: 55px; left: 40px;">z-2</div>
                            <div class="z-1 position-absolute p-3 rounded bg-warning" style="top: 75px; left: 60px;">z-1</div>
                            <div class="z-0 position-absolute p-3 rounded bg-secondary" style="top: 95px; left: 80px;">z-0</div>
                            <div class="z-n1 position-absolute p-3 rounded bg-dark" style="top: 115px; left: 100px;">z-n1</div>
                        </div>
                    @elseif($section['type'] === 'cssgrid')
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary" type="button">Button Block</button>
                            <button class="btn btn-success" type="button">Button Block</button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

@endsection