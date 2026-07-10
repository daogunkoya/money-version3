<x-layout>
    @section('content')
        <div class="row">
            <div class="col-md-4">
                <small class="essential">Areas Marked with * are important</small>
            </div>

        </div>
        <h3>Transaction Setup</h3>
        <!-- Form -->

        <x-shared.form 
            :action="route('setup-transaction.update', [$transaction->id])" 
            :method="'PATCH'" 
            enctype="multipart/form-data">

            <x-shared.hidden-field 
                name="photo_id" 
                value="" />

            <x-shared.hidden-field
                name="address_id"
                value="" />
            
            <div class="panel panel-default">
                <div class="panel-heading">

                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-5 col-md-offset-1 ">
                            <div class="form-group form-group-sm">
                                    <x-shared.checkbox
                                        name="allow_credit"
                                        label="Allow Credit"
                                        id="allow_credit"
                                        value="1"
                                        required="true"
                                        checked="{{ $transaction->allow_credit === 1 ? 'checked' : '' }}"
                                    />

                            </div>
                        </div>

                        <div class="col-md-5">
                            <div class="form-group">
                                    <x-shared.checkbox
                                        name="send_sms"
                                        label="Send Email"
                                        id="send_sms"
                                        value="1"
                                        required="true"
                                        checked="{{ $transaction->send_sms === 1 ? 'checked' : '' }}"
                                    />

                            </div>
                        </div>
                    </div>
                    <p />
                    <div class="row">
                        <div class="col-md-5 col-md-offset-1 ">
                            <div class="form-group form-group-sm">
                                <x-shared.checkbox
                                    name="cap_transaction"
                                    label="Cap Transaction"
                                    id="cap_transaction"
                                    value="1"
                                    required="true"
                                    checked="{{ $transaction->cap_transaction === 1 ? 'checked' : '' }}"
                                />
                                <x-shared.text-input
                                    name="max_transaction"
                                    label=""
                                    type="text"
                                    id="max_transaction"
                                    value="{{ old('max_transaction', $transaction->max_transaction ?? '') }}"
                                    class="form-control"
                                    placeholder="Enter max transaction amount"
                                />
                            </div>
                        </div>

                        <div class="col-md-5">
                            <div class="form-group">
                                    <x-shared.checkbox
                                        name="agentname_onreceipt"
                                        label="Agent Name on Receipt"
                                        id="agentname_onreceipt"
                                        value="1"
                                        required="true"
                                        checked="{{ $transaction->agentname_onreceipt === 1 ? 'checked' : '' }}"
                                    />

                            </div>
                        </div>
                    </div>
                    <p />
                    <div class="row">
                        <div class="col-md-5 col-md-offset-1 ">
                            <div class="form-group form-group-sm">
                                <x-shared.checkbox
                                    name="allow_sms"
                                    label="Allow SMS"
                                    id="allow_sms"
                                    value="1"
                                    required="true"
                                    checked="{{ $transaction->allow_sms === 1 ? 'checked' : '' }}"
                                />
                                <x-shared.text-input
                                    name="sms_email"
                                    label=""
                                    type="text"
                                    required=
                                    id="sms_email"
                                    value="{{ old('sms_email', $transaction->sms_email ?? '') }}"
                                    class="form-control"
                                    placeholder="Enter email"
                                />

                            </div>
                        </div>

                        <div class="col-md-5">
                            <div class="form-group" id = "sms_hash">
                                <x-shared.text-input
                                    name="sms_hash"
                                    label="SMS Hash"
                                    required="true"
                                    type="text"
                                    id="sms_hash"
                                    value="{{ old('sms_hash', $transaction->sms_hash ?? '') }}"
                                    class="form-control"
                                    placeholder="Enter hash"
                                />
                                

                            </div>
                        </div>
                    </div>
                    <p />
                    <div class="row">
                        <div class="col-md-5 col-md-offset-1 ">
                            <div class="form-group form-group-sm">
                                    <x-shared.checkbox
                                        name="two_copies"
                                        label="Two Receipt Copies"
                                        id="two_copies"
                                        value="1"
                                        required="true"
                                        checked="{{ $transaction->two_copies === 1 ? 'checked' : '' }}"
                                    />

                            </div>
                        </div>
                        <div class="col-md-5 col-md-offset-1 ">
                            <div class="form-group form-group-sm">

                                <x-shared.checkbox
                                    name="allow_payment"
                                    label="Allow Payment"
                                    id="allow_payment"
                                    value="1"
                                    required="true"
                                    checked="{{ $transaction->allow_payment === 1 ? 'checked' : '' }}"                                    
                                />
                                <x-shared.text-input
                                    name="max_payment"
                                    label=""
                                    type="text"
                                    id="max_payment"
                                    value="{{ old('max_payment', $transaction->max_payment ?? '') }}"
                                    class="form-control"
                                    placeholder="Enter max payment amount"

                            </div>
                        </div>


                    </div>
                    <p />

                    <p />
                    <div class="col-md-12">
                        <div class="form-group form-group-sm">
                            <x-shared.submit-button
                                label="Submit"
                                type="submit"
                                class="btn btn-primary col-md-12 btn-block"
                            />


                        </div>
                    </div>
                </div>

                </x-shared.form>

                <br /><br />





            </div>
        @endsection

        @section('script')
            $('#max_transaction').hide()
            $(function(){
            $('#cap_transaction').change(function() {
            $('#max_transaction').toggle()
            })


            $('#sms_email').hide()
            $('#sms_hash').hide()
            $('#allow_sms').change(function() {
            $('#sms_email').toggle()
            $('#sms_hash').toggle()

            })


            $('#max_payment').hide()
            $('#allow_payment').change(function() {

            $('#max_payment').toggle()

            })

            })
        @endsection

        </x-layout>
