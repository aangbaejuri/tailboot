@extends('demo.documentation.docside', ['title' => 'Typography'])
@section('content')

    <div class="row">
        <div class="col-md-12">
            <h1 class="text-2xl font-bold tracking-tight mb-0">Typography</h1>
            <p class="mb-3">
                Dokumentasi untuk heading, body text, lists, dan helper tipografi lainnya.
            </p>

            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title mb-0">Headings</h3>
                </div>
                <div class="card-body">
                    <div class="border-bottom pb-4 mb-3">
                        <h1>h1. heading</h1>
                        <h2>h2. heading</h2>
                        <h3>h3. heading</h3>
                        <h4>h4. heading</h4>
                        <h5>h5. heading</h5>
                        <h6>h6. heading</h6>
                    </div>

                    <p class="text-secondary mb-0">
                        Class <code>.h1</code> sampai <code>.h6</code> juga tersedia jika ingin mengubah font-size saja.
                    </p>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title mb-0">Display Headings</h3>
                </div>
                <div class="card-body">
                    <h1 class="display-1">Display 1</h1>
                    <h1 class="display-2">Display 2</h1>
                    <h1 class="display-3">Display 3</h1>
                    <h1 class="display-4">Display 4</h1>
                    <h1 class="display-5">Display 5</h1>
                    <h1 class="display-6">Display 6</h1>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title mb-0">Body Text & Helpers</h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <p class="lead">
                            Vivamus sagittis lacus vel augue laoreet rutrum faucibus dolor auctor. Duis mollis, est non commodo luctus.
                        </p>
                        <pre class="bg-dark text-white rounded-lg overflow-x-auto text-sm"><code class="d-block p-3">&lt;p class="lead"&gt;...&lt;/p&gt;</code></pre>
                    </div>

                    <hr class="my-4">

                    <div class="v-stack gap-2">
                        <p>You can use the mark tag to <mark>highlight</mark> text.</p>
                        <p><del>This line of text is meant to be treated as deleted text.</del></p>
                        <p><s>This line of text is meant to be treated as no longer accurate.</s></p>
                        <p><ins>This line of text is meant to be treated as an addition to the document.</ins></p>
                        <p><u>This line of text will render as underlined.</u></p>
                        <p><small>This line of text is meant to be treated as fine print.</small></p>
                        <p><strong>This line rendered as bold text.</strong></p>
                        <p><em>This line rendered as italicized text.</em></p>
                        <p class="text-muted">This line rendered as muted text.</p>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title mb-0">Alignment</h3>
                </div>
                <div class="card-body">
                    <p class="text-start bg-light p-2 border rounded mb-2">Start aligned text on all viewport sizes.</p>
                    <p class="text-center bg-light p-2 border rounded mb-2">Center aligned text on all viewport sizes.</p>
                    <p class="text-end bg-light p-2 border rounded mb-2">End aligned text on all viewport sizes.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title mb-0">Images</h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="bg-placeholder-img rounded img-fluid" style="height: 200px; width: 100%;"></div>
                        <p class="text-secondary mt-2 small"><code>.bg-placeholder-img</code> (Utility Class)</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title mb-0">Figures</h3>
                </div>
                <div class="card-body">
                    <figure class="figure w-100">
                        <div class="bg-placeholder-img figure-img img-fluid rounded" style="height: 300px; width: 100%;"></div>
                        <figcaption class="figure-caption mt-2">A caption for the above image.</figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </div>

@endsection