@extends('demo.documentation.docside', ['title' => 'Form Validation'])
@section('content')

    <div class="row">
        <div class="col-md-12">
            <h1 class="text-2xl font-bold tracking-tight mb-0">Validation</h1>
            <p class="mb-3">
                Provide valuable, actionable feedback to your users with HTML5 form validation.
            </p>
        </div>

        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Supported Elements</h3>
                </div>
                <div class="card-body">
                    <form class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Input Text (Valid + Icon)</label>
                            <input type="text" class="form-control is-valid" value="Mark" required>
                            <div class="valid-feedback">
                                Looks good!
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Input Text (Invalid)</label>
                            <input type="text" class="form-control is-invalid" required>
                            <div class="invalid-feedback">
                                Please choose a username.
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Input Text (Warning)</label>
                            <input type="text" class="form-control is-warning" value="Weak Password">
                            <div class="warning-feedback">
                                Password strength is weak.
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Input Text (Info)</label>
                            <input type="text" class="form-control is-info" value="Checking...">
                            <div class="info-feedback">
                                Checking availability...
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Textarea (Invalid)</label>
                            <textarea class="form-control is-invalid" placeholder="Required example textarea" required></textarea>
                            <div class="invalid-feedback">
                                Please enter a message in the textarea.
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Select (Invalid)</label>
                            <select class="form-select is-invalid" required>
                                <option selected disabled value="">Choose...</option>
                                <option>Contoh 1</option>
                            </select>
                            <div class="invalid-feedback">
                                Please select a valid state.
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Checks (Invalid)</label>
                            <div class="form-check">
                                <input class="form-check-input is-invalid" type="checkbox" value="" id="invalidCheck3" required>
                                <label class="form-check-label" for="invalidCheck3">
                                    Agree to terms and conditions
                                </label>
                                <div class="invalid-feedback">
                                    You must agree before submitting.
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Radios (Valid)</label>
                            <div class="form-check">
                                <input class="form-check-input is-valid" type="radio" name="radio-stacked" required>
                                <label class="form-check-label">Toggle this radio</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input is-valid" type="radio" name="radio-stacked" required>
                                <label class="form-check-label">Or toggle this other radio</label>
                                <div class="valid-feedback">More example invalid feedback text</div>
                            </div>
                        </div>

                        <div class="col-md-12"><hr></div>

                        <div class="col-md-6">
                            <label class="form-label">Input Text (Valid + Icon)</label>
                            <input type="text" class="form-control is-valid has-validation-icon" value="Mark" required>
                            <div class="valid-feedback">
                                Looks good!
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Input Text (Invalid + Icon)</label>
                            <input type="text" class="form-control is-invalid has-validation-icon" value="" required>
                            <div class="invalid-feedback">
                                Please choose a username.
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Input Text (Warning + Icon)</label>
                            <input type="text" class="form-control is-warning has-validation-icon" value="Weak Password">
                            <div class="warning-feedback">
                                Password strength is weak.
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Input Text (Info + Icon)</label>
                            <input type="text" class="form-control is-info has-validation-icon" value="Checking...">
                            <div class="info-feedback">
                                Checking availability...
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Input Groups</h3>
                </div>
                <div class="card-body">
                    <form class="row g-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text">@</span>
                                <input type="text" class="form-control is-invalid" placeholder="Username" required>
                                <div class="invalid-feedback">
                                    Please choose a unique and valid username.
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="text" class="form-control is-valid" placeholder="Username" required>
                                <span class="input-group-text">@example.com</span>
                                <div class="valid-feedback">
                                    Domain available!
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="input-group">
                                <button class="btn btn-outline-secondary" type="button">Button</button>
                                <input type="text" class="form-control is-warning" placeholder="" aria-label="Example text with button addon">
                                <div class="warning-feedback">
                                    Proceed with caution.
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection