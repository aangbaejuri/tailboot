@extends('demo.documentation.docside', ['title' => 'Select'])
@section('content')

    <div class="row">
        <div class="col-md-12">
            <h1 class="text-2xl font-bold tracking-tight mb-0">Select</h1>
            <p class="mb-3">
                Komponen select form native dan kustom.
            </p>
        </div>

        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Default Select</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Default Select</label>
                            <select class="form-select">
                                <option selected disabled>Silakan pilih...</option>
                                <option value="1">One</option>
                                <option value="2">Two</option>
                                <option value="3">Three</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Large Select</label>
                            <select class="form-select form-select-lg">
                                <option selected disabled>Large select</option>
                                <option value="1">One</option>
                                <option value="2">Two</option>
                                <option value="3">Three</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Small Select</label>
                            <select class="form-select form-select-sm">
                                <option selected disabled>Small select</option>
                                <option value="1">One</option>
                                <option value="2">Two</option>
                                <option value="3">Three</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Disabled Select</label>
                            <select class="form-select" disabled>
                                <option selected disabled>Silakan pilih...</option>
                                <option value="1">One</option>
                                <option value="2">Two</option>
                                <option value="3">Three</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12">
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title mb-0">Select Options</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Single Select</label>
                            <select class="form-select">
                                <option selected disabled>Silakan pilih...</option>
                                <option value="0">Zero</option>
                                <option value="1">One</option>
                                <option value="2">Two</option>
                                <option value="3">Three</option>
                                <option value="4">Four</option>
                                <option value="5">Five</option>
                                <option value="6">Six</option>
                                <option value="7">Seven</option>
                                <option value="8">Eight</option>
                                <option value="9">Nine</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Search Select</label>
                            <select class="select-search">
                                <option selected disabled>Silakan pilih...</option>
                                <option value="0">Zero</option>
                                <option value="1">One</option>
                                <option value="2">Two</option>
                                <option value="3">Three</option>
                                <option value="4">Four</option>
                                <option value="5">Five</option>
                                <option value="6">Six</option>
                                <option value="7">Seven</option>
                                <option value="8">Eight</option>
                                <option value="9">Nine</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Multiple Select</label>
                            <select class="select-search" multiple>
                                <option value="0" selected>Zero</option>
                                <option value="1" selected>One</option>
                                <option value="2">Two</option>
                                <option value="3">Three</option>
                                <option value="4">Four</option>
                                <option value="5">Five</option>
                                <option value="6">Six</option>
                                <option value="7">Seven</option>
                                <option value="8">Eight</option>
                                <option value="9">Nine</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
