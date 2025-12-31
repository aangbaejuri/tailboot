@extends('demo.documentation.docside', ['title' => 'Input Group'])
@section('content')

    <div class="row">
        <div class="col-md-12">
            <h1 class="text-2xl font-bold tracking-tight mb-0">Input Group</h1>
            <p class="mb-3">
                Mudah extend form controls dengan menambahkan text, buttons, atau button groups pada kedua sisi input.
            </p>
        </div>

        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Basic Example</h3>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">Username</label>
                            <div class="input-group">
                                <span class="input-group-text" id="basic-addon1">@</span>
                                <input type="text" class="form-control" placeholder="Username" aria-label="Username">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Recipient's Username</label>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Recipient's username" aria-label="Recipient's username">
                                <span class="input-group-text" id="basic-addon2">@example.com</span>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Your Vanity URL</label>
                            <div class="input-group">
                                <span class="input-group-text">https://example.com/users/</span>
                                <input type="text" class="form-control" id="basic-url" aria-describedby="basic-addon3">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Amount</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="text" class="form-control" aria-label="Amount (to the nearest dollar)">
                                <span class="input-group-text">.00</span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">With Textarea</label>
                            <div class="input-group">
                                <span class="input-group-text">With textarea</span>
                                <textarea class="form-control" aria-label="With textarea"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Button Addons</h3>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">Button on left</label>
                            <div class="input-group">
                                <button class="btn btn-secondary" type="button" id="button-addon1">Button</button>
                                <input type="text" class="form-control" placeholder="" aria-label="Example text with button addon" aria-describedby="button-addon1">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Button on right</label>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Recipient's username" aria-label="Recipient's username" aria-describedby="button-addon2">
                                <button class="btn btn-secondary" type="button" id="button-addon2">Button</button>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Double Buttons</label>
                            <div class="input-group">
                                <button class="btn btn-outline-secondary" type="button">Button</button>
                                <button class="btn btn-outline-secondary" type="button">Button</button>
                                <input type="text" class="form-control" placeholder="" aria-label="Example text with two button addons">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">With Icons</h3>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">Icon Left</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i data-lucide="user" class="w-4 h-4"></i>
                                </span>
                                <input type="text" class="form-control" placeholder="Username">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Icon Right (Password)</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i data-lucide="lock" class="w-4 h-4"></i>
                                </span>
                                <input type="password" class="form-control" placeholder="Password">
                                <button class="btn btn-outline-secondary" type="button">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection