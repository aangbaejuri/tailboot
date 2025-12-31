@extends('demo.documentation.docside', ['title' => 'Checks & Radios'])
@section('content')

    <div class="row">
        <div class="col-md-12">
            <h1 class="text-2xl font-bold tracking-tight mb-0">Checks & Radios</h1>
            <p class="mb-3">
                Komponen form untuk checkbox, radio button, dan switches.
            </p>
        </div>
        
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Checks & Radios</h3>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">Checkbox</label>
                            <div class="space-y-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                    <label class="form-check-label" for="flexCheckDefault">
                                        Default checkbox
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked" checked>
                                    <label class="form-check-label" for="flexCheckChecked">
                                        Checked checkbox
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDisabled" disabled>
                                    <label class="form-check-label" for="flexCheckDisabled">
                                        Disabled checkbox
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDisabledChecked" checked disabled>
                                    <label class="form-check-label" for="flexCheckDisabledChecked">
                                        Disabled checked checkbox
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Radio</label>
                            <div class="space-y-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        Default radio
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2" checked>
                                    <label class="form-check-label" for="flexRadioDefault2">
                                        Default checked radio
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDisabled" id="flexRadioDisabled" disabled>
                                    <label class="form-check-label" for="flexRadioDisabled">
                                        Disabled radio
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDisabledChecked" id="flexRadioDisabledChecked" checked disabled>
                                    <label class="form-check-label" for="flexRadioDisabledChecked">
                                        Disabled checked radio
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Switches</h3>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">Basic Switches</label>
                            <div class="space-y-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault">
                                    <label class="form-check-label ms-2" for="flexSwitchCheckDefault">Default switch checkbox input</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckChecked" checked>
                                    <label class="form-check-label ms-2" for="flexSwitchCheckChecked">Checked switch checkbox input</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDisabled" disabled>
                                    <label class="form-check-label ms-2" for="flexSwitchCheckDisabled">Disabled switch checkbox input</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDisabledChecked" checked disabled>
                                    <label class="form-check-label ms-2" for="flexSwitchCheckDisabledChecked">Disabled checked switch checkbox input</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Color Variants</h3>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <label class="form-label">Checkbox Colors</label>
                            <div class="space-y-2">
                                <div class="form-check">
                                    <input class="form-check-input form-check-input-success" type="checkbox" value="" id="checkSuccess" checked>
                                    <label class="form-check-label" for="checkSuccess">Success</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input form-check-input-danger" type="checkbox" value="" id="checkDanger" checked>
                                    <label class="form-check-label" for="checkDanger">Danger</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input form-check-input-warning" type="checkbox" value="" id="checkWarning" checked>
                                    <label class="form-check-label" for="checkWarning">Warning</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input form-check-input-info" type="checkbox" value="" id="checkInfo" checked>
                                    <label class="form-check-label" for="checkInfo">Info</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Radio Colors</label>
                            <div class="space-y-2">
                                <div class="form-check">
                                    <input class="form-check-input form-check-input-success" type="radio" name="radioSuccess" id="radioSuccess" checked>
                                    <label class="form-check-label" for="radioSuccess">Success</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input form-check-input-danger" type="radio" name="radioDanger" id="radioDanger" checked>
                                    <label class="form-check-label" for="radioDanger">Danger</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input form-check-input-warning" type="radio" name="radioWarning" id="radioWarning" checked>
                                    <label class="form-check-label" for="radioWarning">Warning</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input form-check-input-info" type="radio" name="radioInfo" id="radioInfo" checked>
                                    <label class="form-check-label" for="radioInfo">Info</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Switch Colors</label>
                            <div class="space-y-2">
                                <div class="form-check form-switch">
                                    <input class="form-check-input form-check-input-success" type="checkbox" role="switch" id="switchSuccess" checked>
                                    <label class="form-check-label ms-2" for="switchSuccess">Success</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input form-check-input-danger" type="checkbox" role="switch" id="switchDanger" checked>
                                    <label class="form-check-label ms-2" for="switchDanger">Danger</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input form-check-input-warning" type="checkbox" role="switch" id="switchWarning" checked>
                                    <label class="form-check-label ms-2" for="switchWarning">Warning</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input form-check-input-info" type="checkbox" role="switch" id="switchInfo" checked>
                                    <label class="form-check-label ms-2" for="switchInfo">Info</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Range</h3>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-12">
                            <label for="customRange1" class="form-label">Default range</label>
                            <input type="range" class="form-range" id="customRange1">
                        </div>
                        <div class="col-12">
                            <hr>
                        </div>
                        <div class="col-md-6">
                            <label for="rangePrimary" class="form-label">Primary range</label>
                            <input type="range" class="form-range form-range-primary" id="rangePrimary" value="50">
                        </div>
                        <div class="col-md-6">
                            <label for="rangeSuccess" class="form-label">Success range</label>
                            <input type="range" class="form-range form-range-success" id="rangeSuccess" value="60">
                        </div>
                        <div class="col-md-6">
                            <label for="rangeDanger" class="form-label">Danger range</label>
                            <input type="range" class="form-range form-range-danger" id="rangeDanger" value="70">
                        </div>
                        <div class="col-md-6">
                            <label for="rangeWarning" class="form-label">Warning range</label>
                            <input type="range" class="form-range form-range-warning" id="rangeWarning" value="80">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection