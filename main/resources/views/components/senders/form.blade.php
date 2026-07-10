@props([
    'method' => 'POST',
    'action',
    'sender',
    'currencies',
    'user_id',
    'selectedSenderId' => null,
    'selectedBank' => null,
    'cancelUrl' => '#'
])
    <!-- Form -->
    <x-shared.form :method="$method" :action="$action" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="user_id" id="user_id" value="{{ $user_id }}">
        <x-shared.hidden-field name="user_id" value="{{ auth()->id() }}" />
        <!-- Other form fields here -->
   


    <div class="panel panel-default">
        <div class="panel-heading">

        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-md-5 col-md-offset-1">
                    <div class="form-group form-group-sm">
                        <x-shared.select-input
                            label="Title"
                            name="title"
                            id="title"
                            :options="['mr' => 'Mr', 'miss' => 'Miss', 'mrs' => 'Mrs']"
                            :selected="old('title', $sender->title ??  '-- Select Title --')"
                            defaultOption="-- Select Title --"
                            required="true"
                        />  
                    </div>
                </div>


                <div class="col-md-5">
                    <div class="form-group form-group-sm">
                        <x-shared.select-input
                            label="Currency Code"
                            name="currency_id"
                            id="currency_id"
                            :options="$currencies"
                            :selected="old('currency_id', $sender->currency_id ?? $selectedCurrencyId ?? '')"
                            defaultOption="-- Select Country --"
                             :selected="old('currency_id', $sender->currency_id ?? $selectedCurrencyId ?? '')"
                            required="true"
                        />
                    </div>
                </div>


            </div>
            <div class="row">
                <div class="col-md-5 col-md-offset-1 ">
                    <div class="form-group form-group-sm">
                    <x-shared.text-input
                        name="fname" 
                        label="First Name" 
                        :required="true"
                        :value="old('fname', $sender->fname ?? '')" />
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="form-group">
                    <x-shared.text-input
                        name="mname" 
                        label="Middle Name" 
                        :required="false"
                        :value="old('mname', $sender->mname ?? '')" />

                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-5 col-md-offset-1">
                    <div class="form-group form-group-sm">
                        <x-shared.text-input
                            name="lname"
                            label="Last Name"
                            :required="true"
                            :value="old('lname', $sender->lname ?? '')" />
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="form-group input-group form-group-sm">
                    <x-shared.text-input
                            name="dob"
                            type="date"
                            label="Date of Birth"
                            :required="true"
                            :value="old('dob', $sender->dob ?? '2015-04-09')" />
                        
                    </div>
                </div>
            </div>
            <div class="row">

                <div class="title_header">Contact Information</div>

            </div>
            <div class="row">
                <div class="col-md-5 col-md-offset-1">
                    <div class="form-group form-group-sm">
                        <x-shared.text-input
                            name="phone"
                            label="Phone"
                            :required="false"
                            :value="old('phone', $sender->phone ?? '')" />
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="form-group form-group-sm">
                    <x-shared.text-input
                        name="mobile"
                        label="Mobile"
                        :required="false"
                        :value="old('mobile', $sender->mobile ?? '')" />
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-5 col-md-offset-1">
                    <div class="form-group form-group-sm">
                    <x-shared.text-input
                        name="email"
                        label="Email"
                        :required="false"
                        :value="old('email', $sender->email ?? '')" />
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="form-group form-group-sm">
                    <x-shared.text-input
                        name="cemail"
                        label="Confirm Email"
                        :required="false"
                        :value="old('cemail', $sender->email ?? '')" />
                    </div>
                </div>
            </div>
            @if(isset($sender))
                <div class="row">
                <div class="col-md-4 offset-md-2">
                    <x-shared.file-upload
                        name="identity_proof"
                        label="Upload Identity"
                        :value="$sender->photo->identity_proof ?? null"
                    />
                </div>
    
                <div class="col-md-6">
                    <x-shared.file-upload
                        name="address_proof"
                        label="Upload Proof Of Address"
                        :value="$sender->photo->address_proof ?? null"
                    />
                </div>
                    </div>
            @endif

            <div class="row">
                <div class="title_header">Address</div>
                <div class="col-md-7 col-md-offset-2">
                    <label for="address_postcode">Address / Postcode</label><span class="essential">*</span>
                </div>
                <div class="col-md-7 col-md-offset-2">
                    <div class="form-group form-group-sm">
                             <x-shared.text-input
                                name="search"
                                id="autocomplete"
                                label="Address / Postcode"
                                :required="false"
                                :value="old('address', $sender->address ?? '')"
                                onFocus="geolocate()"   
                                :readonly="false" />
                    </div>

                </div>
            </div>


            <br /><br />
            <div class="row">
                <div class="col-md-2 col-md-offset-2">
                    <div class="form-group form-group-sm">
                            <x-shared.text-input
                                name="number"
                                id="street_number"
                                label="Number"
                                :required="false"
                                :value="old('number')"
                                :readonly="true" />
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="form-group form-group-sm">
                              <x-shared.text-input
                                name="address"
                                id="route"
                                label="Address"
                                :required="false"
                                :value="old('address')"
                                :readonly="true" />
                    </div>
                </div>


            </div>
            <div class="row">
                <div class="col-md-5 col-md-offset-1 ">
                    <div class="form-group form-group-sm">
                     <x-shared.text-input
                                name="postcode"
                                id="postal_code"
                                label="Post Code"
                                :required="false"
                                :value="old('postcode', $sender->postcode ?? '')"
                                :readonly="true" />
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="form-group form-group-sm">
                    <x-shared.text-input
                                name="town"
                                id="locality"
                                label="Town"
                                :required="false"
                                :value="old('town')"
                                :readonly="true" />
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-5 col-md-offset-1">
                    <div class="form-group form-group-sm">
                     <x-shared.text-input
                                name="county"
                                id="administrative_area_level_1"
                                label="County"
                                :required="false"
                                :value="old('town')"
                                :readonly="true" />
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="form-group form-group-sm">
                     <x-shared.text-input
                                name="country"
                                id="country"
                                label="Country"
                                :required="false"
                                :value="old('country')"
                                :readonly="true" />
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-5 col-md-offset-1">
                    <div class="title_header"><span class="essential">*</span>Terms And Conditions</div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <p><strong>Clicking the submit button you have read and accepted the <a href="terms.php">TERMS AND
                                CONDITIONS</a> and Your information will be held securely
                            with our data protection and management policy?</strong>
                    <p>
                </div>

            </div>

            <div class="row">
                <div class="col-md-5 col-md-offset-3 ">
                <x-shared.submit-button label="Submit" class="btn btn-primary w-100"> Submit</x-shared.submit-button>
                   
                      
                </div>
            </div>
        </div>
      </x-shared.form>
 
