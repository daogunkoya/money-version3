<!-- resources/views/components/receivers/form.blade.php -->
@props([
    'method' => 'POST',
    'action',
    'receiver' => null,
    'senders',
    'banks',
    'selectedSenderId' => null,
    'selectedBank' => null,
    'cancelUrl' => '#'
])

<x-shared.form :method="$method" :action="$action" enctype="multipart/form-data">
    <x-shared.auth-hidden-fields includeMyUrl="false"/>
    <x-shared.hidden-field name="myurl" value="{{ url('/') }}" />
    
    @isset($receiver->sender_id)
        <x-shared.hidden-field name="sender_id" :value="$receiver->sender_id" />
    @else
        <x-shared.hidden-field name="sender_id" :value="$selectedSenderId" />
    @endisset

    @if (auth()->user()->type === 'agent' && !isset($receiver))
        <div class="row">
            <div class="col-md-8">
                <div class="form-group form-group-sm">
                    <x-shared.select-input
                        name="sender_id"
                        label="Senders"
                        id="senders"
                        :options="$senders"
                        :selected="old('sender_id', $receiver->sender_id ?? $selectedSenderId ?? '')"
                        defaultOption="-- Select Sender --"
                        required="true"
                    />
                </div>
            </div>
        </div>
    @endif

    <!-- Name Fields -->
    <div class="row">
        <div class="col-md-5">
            <div class="form-group form-group-sm">
                <x-shared.text-input
                    name="fname"
                    label="First Name"
                    :value="old('fname', $receiver->fname ?? '')"
                    required="true"
                    minlength="2"
                    maxlength="50"
                />
            </div>
        </div>
        <div class="col-md-5">
            <div class="form-group form-group-sm">
                <x-shared.text-input
                    name="lname"
                    label="Last Name"
                    :value="old('lname', $receiver->lname ?? '')"
                    required="true"
                    minlength="2"
                    maxlength="50"
                />
            </div>
        </div>
    </div>

    <!-- Transfer and Contact Info -->
    <div class="row">
        <div class="col-md-5">
            <div class="form-group form-group-sm">
                <x-shared.select-input
                    name="transfer_type"
                    label="Transfer Type:"
                    :options="['Bank Account' => 'Bank Account', 'Pick Up' => 'Pick Up']"
                    :selected="old('transfer_type', $receiver->transfer_type ?? '')"
                    defaultOption="-- Select Transfer Type --"
                    required="true"
                />
            </div>
        </div>
        <div class="col-md-5">
            <div class="form-group form-group-sm">
                <x-shared.text-input
                    name="phone"
                    label="Phone"
                    :value="old('phone', $receiver->phone ?? '')"
                    required="true"
                />
            </div>
        </div>
    </div>

    <!-- Bank and Account Info -->
    <div class="row">
        <div class="col-md-5 col-md-offset-3">
            <div class="form-group form-group-sm">
                <x-shared.select-input
                    name="bank"
                    label="Bank"
                    :options="$banks"
                    :selected="old('bank', $receiver->bank ?? $selectedBank ?? '')"
                    defaultOption="-- Select Bank --"
                    required="true"
                />
            </div>
        </div>
    </div>

    <div class="row" id="actno">
        <div class="col-md-5 col-md-offset-3">
            <div class="form-group form-group-sm">
                <x-shared.text-input
                    name="account_number"
                    label="Account Number"
                    :value="old('account_number', $receiver->account_number ?? '')"
                    required="true"
                />
            </div>
        </div>
    </div>

    <!-- Identity Type -->
    <div class="row" id="modeId">
        <div class="col-md-5 col-md-offset-3">
            <div class="form-group form-group-sm">
                <x-shared.select-input
                    name="identity_type"
                    label="Identity"
                    :options="[
                        'National ID' => 'National ID', 
                        'Intl Passport' => 'International Passport',
                        'Drivers Licence' => 'Drivers Licence',
                        'Any type of ID' => 'Any type of ID'
                    ]"
                    :selected="old('identity_type', $receiver->identity_type ?? '')"
                    defaultOption="-- Select Identity Type --"
                    required="true"
                />
            </div>
        </div>
    </div>

    <!-- Form Actions -->
    <div class="row">
        <div class="col-md-3 text-center col-md-offset-3">
            <button type="submit" class="btn btn-primary w-100">
                {{ isset($receiver) ? 'Update' : 'Create' }}
            </button>
        </div>
        <div class="col-md-3 text-center">
            <a href="{{ $cancelUrl }}" class="btn btn-danger w-100">Cancel</a>
        </div>
    </div>
</x-shared.form>