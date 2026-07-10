@extends('layouts.layout')
@section('content')
    <div class="row">
        <div class="col-md-4">
            <small class="essential">Fields Marked with [*] are mandatory</small>
        </div>
        <div class="col-md-4">
            <ol class="breadcrumb">
                <li><a href={{ route('members.home') }}>Home</a></li>
                <li><a href={{ route('senders.index') }}>Senders</a></li>
                <li class="active">New Senders</li>
            </ol>
        </div>
    </div>
    <h4>Register New Sender</h4>
    <!-- Form -->
    <form method="POST" action="{{ action([App\Http\Controllers\AgentCustomerController::class, 'store']) }}"
        enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="user_id" id="user_id" value="{{ auth()->id() }}">
        <!-- Other form fields here -->
   


    <div class="panel panel-default">
        <div class="panel-heading">

        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-md-5 col-md-offset-1">
                    <div class="form-group form-group-sm">
                        <label for="title">Title:</label>
                        <select name="title" id="title" class="form-control">
                            <option value="">-- Select Title --</option>
                            <option value="mr" {{ old('title') == 'mr' ? 'selected' : '' }}>Mr</option>
                            <option value="miss" {{ old('title') == 'miss' ? 'selected' : '' }}>Miss</option>
                            <option value="mrs" {{ old('title') == 'mrs' ? 'selected' : '' }}>Mrs</option>
                        </select>
                    </div>
                </div>


                <div class="col-md-5">
                    <div class="form-group form-group-sm">
                        <label for="currency_id">Country Destination</label>
                        <select name="currency_id" id="currency_id" class="form-control" required>
                            <option value="">-- Select Country --</option>
                            @foreach ($currencies as $id => $currency)
                                <option value="{{ $id }}" {{ old('currency_id') == $id ? 'selected' : '' }}>
                                    {{ $currency }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>


            </div>
            <div class="row">
                <div class="col-md-5 col-md-offset-1 ">
                    <div class="form-group form-group-sm">
                        <span class="essential">*</span>
                        <label for="fname">First Name</label>
                        <input type="text" name="fname" id="fname" class="form-control"
                            value="{{ old('fname') }}">

                    </div>
                </div>

                <div class="col-md-5">
                    <div class="form-group">

                        <label for="mname">Middle Name</label>
                        <input type="text" name="mname" id="mname" class="form-control"
                            value="{{ old('mname') }}">

                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-5 col-md-offset-1">
                    <div class="form-group form-group-sm">
                        <span class="essential">*</span>
                        <label for="lname">Last Name</label>
                        <input type="text" name="lname" id="lname" class="form-control"
                            value="{{ old('lname') }}" required>

                    </div>
                </div>

                <div class="col-md-5">
                    <label for="dob" class="form-label">Date of Birth</label>
                    <span class="essential">*</span>
                    <div class="form-group input-group form-group-sm">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        <input type="date" name="dob" id="dob"
                            class="form-control @error('dob') is-invalid @enderror" value="{{ old('dob', '2015-04-09') }}"
                            min="1900-01-01" max="{{ now()->format('Y-m-d') }}" required>
                        @error('dob')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="row">

                <div class="title_header">Contact Information</div>

            </div>
            <div class="row">
                <div class="col-md-5 col-md-offset-1">
                    <div class="form-group form-group-sm">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" name="phone" id="phone" class="form-control form-control-sm"
                            value="{{ old('phone') }}">

                    </div>
                </div>

                <div class="col-md-5">
                    <div class="form-group form-group-sm">
                        <span class="essential">*</span>
                        <label for="mobile" class="form-label">
                        <span class="text-danger">*</span> Mobile Number
                        </label>
                        <input type="tel" name="mobile" id="mobile" class="form-control form-control-sm"
                            value="{{ old('mobile') }}" required>

                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-5 col-md-offset-1">
                    <div class="form-group form-group-sm">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control form-control-sm"
                            value="{{ old('email') }}">

                    </div>
                </div>
                <div class="col-md-5">
                    <div class="form-group form-group-sm">
                        <label for="cemail" class="form-label">Confirm Email</label>
                        <input type="email" name="cemail" id="cemail" class="form-control form-control-sm"
                            value="{{ old('cemail') }}">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="title_header">Address</div>
                <div class="col-md-7 col-md-offset-2">
                    <label for="address_postcode">Address / Postcode</label><span class="essential">*</span>
                </div>
                <div class="col-md-7 col-md-offset-2">
                    <div class="form-group form-group-sm">
                        <input name = "search" type=text required name=postcode id="autocomplete" class="form-control"
                            onFocus="geolocate()">
                    </div>

                </div>
            </div>


            <br /><br />
            <div class="row">
                <div class="col-md-2 col-md-offset-2">
                    <div class="form-group form-group-sm">
                        <label for="street_number">Number</label>
                        <input type="text" name="number" id="street_number" class="form-control"
                            value="{{ old('number') }}" required>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="form-group form-group-sm">
                        <label for="route">Address</label>
                        <input type="text" name="address" id="route" class="form-control"
                            value="{{ old('address') }}" readonly>
                    </div>
                </div>


            </div>
            <div class="row">
                <div class="col-md-5 col-md-offset-1 ">
                    <div class="form-group form-group-sm">
                        <label for="postal_code">Post Code</label>
                        <input type="text" name="postcode" id="postal_code" class="form-control"
                            value="{{ old('postcode') }}" readonly>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="form-group form-group-sm">
                        <label for="locality">Town</label>
                        <input type="text" name="town" id="locality" class="form-control"
                            value="{{ old('town') }}" readonly>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-5 col-md-offset-1">
                    <div class="form-group form-group-sm">
                        <label for="administrative_area_level_1">County</label>
                        <input type="text" name="county" id="administrative_area_level_1" class="form-control"
                            value="{{ old('county') }}" readonly>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="form-group form-group-sm">
                        <label for="country">Country</label>
                        <input type="text" name="country" id="country" class="form-control"
                            value="{{ old('country') }}" readonly>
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
                    <input type="submit" name = "submit" value="Submit" class="btn btn-primary w-100">
                      
                </div>
            </div>
        </div>
        </form>
    @endsection
