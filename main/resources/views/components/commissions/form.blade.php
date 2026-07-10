@props([
    'method' => 'POST',
    'action',
    'commission' => null,
    'commissions' => null,
    'currencies',
    'users',
    'cancelUrl' => '#'
])

<x-shared.form 
:action="$action"
:method="$method"
enctype="multipart/form-data">
<div class="row">
    <div class="col-md-12">
        <div class="form-group form-group-sm">
            <x-shared.select-input
                name="user_id"
                label="Users"
                :options="$users"
                />
        </div>
    </div>
    
</div>
<br/>
<div class="row">
<div class="col-md-12">
        <div class="form-group form-group-sm">
            <x-shared.select-input
                name="currency_id"
                label="Currency Code"
                :options="$currencies"
                :required="true"
                id="currency_id"
                />
        </div>
    </div>
</div>
<br/>
<div class="row">
    <div class="col-md-6">
        <div class="form-group form-group-sm">
            <x-shared.text-input
                name="start_from"
                :value="old('start_from', $commission->start_from ?? '')"
                label="Amount From"
                :required="true"
                />
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group form-group-sm">
            <x-shared.text-input
                name="end_at"
                :value="old('end_at', $commission->end_at ?? '')"
                label="Amount To"
                :required="true"
                />
        </div>
    </div>
</div>
<p></p>
<div class="row">
    <div class="col-md-6">
        <div class="form-group form-group-sm">
            <x-shared.text-input
                name="value"
                :value="old('value', $commission->value ?? '')"
                label="Commission"
                :required="true"
                />
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group form-group-sm">
            <x-shared.text-input
                name="agent_quota"
                :value="old('agent_quota', $commission->agent_quota ?? '')"
                label="% For Agent"
                :required="true"
                />
        </div>
    </div>
</div>	
<p>	</p>
<div class="row">
    <x-shared.submit-button
         label="Submit" 
         type="submit"
         class="btn btn-primary col-md-12 btn-block"/>
</div>

</x-shared.form>