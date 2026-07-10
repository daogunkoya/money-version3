<x-layout>
    @section('content')
        <div class="container row">
            <div class="col-md-8 panel panel-warning">
                <!--Edit Transactions-->    
                <div class="row">
                    <div class="col-md-12">
                        <h4>Sender Info</h4>
                    </div>
                </div>
                <hr>
                
                <x-shared.form 
                    method="POST" 
                    :action="route('transactions.update', $transaction->id)" 
                    enctype="multipart/form-data"
                >
                    @method('PATCH')
                    <x-shared.hidden-field name="receiver_id" :value="$transaction->receiver_id ?? ''" />
            
                    <div class="row">
                        <!--Sender-->    
                        <div class="col-md-6">
                            <div class="form-group form-group-sm">
                                <x-shared.text-input 
                                    label="Sender Name"
                                    name="sender_name" 
                                    :required="false" 
                                    :value="old('sender_name', $transaction->sender->fname ?? '')" 
                                    :readonly="true"
                                />
                            </div>
                            <div class="form-group form-group-sm">
                                <x-shared.text-input 
                                    label="Address"
                                    name="address"
                                    :required="false"
                                    :value="old('address', $transaction->sender->address ?? '')"
                                    :readonly="true"
                                />
                            </div>

                            <div class="form-group col-xs-6">
                                <x-shared.text-input 
                                    label="Post Code"
                                    name="postcode"
                                    :required="false"
                                    :value="old('postcode', $transaction->sender->postcode ?? '')"
                                    :readonly="true"
                                />
                            </div>
                            <div class="form-group col-xs-6">
                                <x-shared.text-input
                                    label="Country"
                                    name="country"
                                    :required="false"
                                    :value="old('country', $transaction->sender->country ?? '')"
                                    :readonly="true"
                                />
                            </div>
                            <div class="form-group form-group-sm">
                                <x-shared.text-input
                                    label="Phone"
                                    name="phone"
                                    :required="false"
                                    :value="old('phone', $transaction->sender->phone ?? '')"
                                    :readonly="true"
                                />
                            </div>
                        </div>
                        <!--Receiver-->    
                        <div class="col-md-6">
                            <div class="form-group form-group-sm">
                                <x-shared.select-input
                                    name="receiver_id"
                                    label="Receiver Name"
                                    id="receiver_id"
                                    :required="false"
                                    :options="$transaction->senderReceivers()"
                                    :selected="old('receiver_id', $transaction->receiver_id ?? '')"
                                />
                            </div>
                            <div class="form-group form-group-sm">
                                <x-shared.text-input
                                    label="Receiver Phone"
                                    name="receiver_phone"
                                    :required="false"
                                    :value="old('receiver_phone', $transaction->receiver->phone ?? '')"
                                    :readonly="true"
                                />
                            </div>
                            <div class="form-group form-group-sm">
                                <x-shared.text-input
                                    label="Destination"
                                    name="destination"
                                    :required="false"
                                    :value="old('destination', $transaction->receiver->country ?? '')"
                                    :readonly="true"
                                />
                            </div>
                        </div>
                    </div>
                
                    <!--Transactions-->    
                    <div class="row">
                        <div class="col-md-8 col-md-offset-1">
                            <h4>Transactions</h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group form-group-sm">
                                <x-shared.text-input
                                    name="amount"
                                    label="Amount Sending"
                                    :required="false"
                                    :value="old('amount', $transaction->amount ?? '')"
                                    :readonly="true"
                                />
                            </div>
                                
                            <div class="form-group form-group-sm">
                                <x-shared.text-input
                                    label="Naira Equivalence"
                                    name="local_payment"
                                    :required="false"
                                    :value="old('local_payment', $transaction->local_payment ?? '')"
                                    :readonly="true"
                                />
                            </div>
                            <div class="form-group form-group-sm">
                                <x-shared.text-input
                                    name="commission"
                                    label="Commission"
                                    :required="false"
                                    :value="old('commission', $transaction->commission ?? '')"
                                    :readonly="true"
                                />
                            </div>
                            <div class="form-group form-group-sm">
                                <x-shared.text-input
                                    name="total"
                                    label="Total Payment"
                                    :required="false"
                                    :value="old('total', $transaction->total ?? '')"
                                    :readonly="true"
                                />
                            </div>
                            <div class="form-group form-group-sm">
                                <x-shared.text-input
                                    name="receipt_number"
                                    label="Transfer Code"
                                    :required="false"
                                    :value="old('receipt_number', $transaction->receipt_number ?? '')"
                                    :readonly="true"
                                />
                            </div>        
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group form-group-sm">
                                <x-shared.text-input
                                    name="exchange_rate"
                                    label="Todays Rate"
                                    :required="false"
                                    :value="old('exchange_rate', $transaction->exchange_rate ?? '')"
                                    :readonly="true"
                                />
                            </div>
                                
                            <div class="form-group form-group-sm">
                                <x-shared.select-input
                                    name="transfer_type"
                                    label="Transfer Mode"
                                    :required="false"
                                    :options="['Bank Account'=>'Bank Account','Pick up'=>'Pick up']"
                                    :selected="old('transfer_type', $transaction->receiver->transfer_type ?? '')"
                                    :readonly="true"
                                />
                            </div>
                                
                            <div class="form-group form-group-sm">
                                <x-shared.text-input
                                    name="bank"
                                    label="Bank"
                                    :required="false"
                                    :value="old('bank', $transaction->receiver->bank ?? '')"
                                    :readonly="true"
                                />
                            </div>
                            <div class="form-group form-group-sm">
                                <x-shared.text-input
                                    name="identity"
                                    label="Mode Of Identity"
                                    :required="false"
                                    :value="old('identity', $transaction->receiver->identity_type ?? '')"
                                    :readonly="true"
                                />
                            </div>
                            <div class="form-group form-group-sm">
                                <x-shared.text-input
                                    name="account_number"
                                    label="Account Number"
                                    :required="false"
                                    :value="old('account_number', $transaction->receiver->account_number ?? '')"
                                    :readonly="true"
                                />
                            </div>
                            <div class="form-group form-group-sm">
                                <x-shared.submit-button 
                                    label="Submit" 
                                    class="btn btn-primary w-100" 
                                />
                            </div>
                        </div>
                    </div>
                </x-shared.form>
            </div>
        </div>
    @endsection
</x-layout>