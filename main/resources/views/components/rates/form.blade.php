@props([
    'method' => 'POST',
    'action',
    'rate' => null,
    'currencies',
    'users',
    'cancelUrl' => '#'
])
<x-shared.form
                                :action="$action"
                                :method="$method"
                                enctype="multipart/form-data"
                            >
                            <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group form-group-sm">
                                            <x-shared.select-input
                                                name="user_id"
                                                label="User"
                                                :options="$users"
                                                id="user_id"/>
                                        </div>
                                    </div>
                                    
                                </div>
                                <br/><br/>	
                                <div class="row">
                                    <div class="col-md-7">
                                        <div class="form-group form-group-sm">
                                            <x-shared.select-input
                                                name="currency_id"
                                                :required="true"
                                                label="Currency Code"
                                                :options="$currencies"
                                                id="currency_id"/>
                                        </div>
                                    </div>
                                    <div class="col-md-5" id = "income_commission"  style = "display:none">
                                        <div class="form-group form-group-sm">
                                            <x-shared.text-input
                                                name="rate"
                                                :value="old('rate', $rate->rate ?? '')"
                                                label="Rate,  £1 = "
                                                type="text"
                                                id="rate"/>
                                        </div>
                                    </div>
                                    
                                </div>
                                <p/><p/>
                                <div id = "income_profit" class="row" style = "display:none">
                                    <div class="col-md-6">
                                        <div class="form-group form-group-sm">
                                        <x-shared.text-input
                                            name="bou_rate"
                                            :value="0"
                                            label="BouRate"
                                            type="text"
                                            id="bou_rate"/>
                                            
                                        </div>
                                    </div>
                                    <div class="col-md-6">	
                                        <div class="form-group form-group-sm">
                                        <x-shared.text-input
                                            name="sold_rate"
                                            :value="0"
                                            label="SoldRate"
                                            type="text"
                                            id="sold_rate"/>
                                            
                                        </div>
                                    </div>
                                    
                                </div>
                                <p></p>
                                    
                                <p>	</p>
                                <div class="row">
                                     
                                    <x-shared.submit-button 
                                        label="Submit" 
                                        class="btn btn-danger col-md-12 btn-block"/>
                                        
                                    
    
                            </x-shared.form>