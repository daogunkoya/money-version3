@props([
    'method' => 'POST',
    'action',
    'bank' => null,
    'cancelUrl' => '#'
])

<x-shared.form 
    :action="$action"
    :method="$method"
    enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-3 col-md-offset-2">
                    <div class="form-group">
                        <x-shared.radio-button
                            name="type"
                            label="Bank"
                            :checked="true"
                            id="bank"
                            :value="old('type', $bank->type ?? 'b')"
                        />
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <x-shared.radio-button
                            name="type"
                            label="Pick Up"
                            id="pickup"
                            :value="old('type', $bank->type ?? 'p')"
                        />
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-7 col-md-offset-2">
                    <div class="form-group form-group-sm">
                        <x-shared.text-input
                            name="name"
                            :value="old('name', $bank->name ?? '')"
                            label="New Bank"
                            :required="true"
                        />
                    </div>
                </div>
            </div>
            <p></p>
            <div class="row">
                <x-shared.submit-button
                    label="Submit"
                    type="submit"
                    class="btn btn-primary col-md-12 btn-block"
                />
            </div>

</x-shared.form>