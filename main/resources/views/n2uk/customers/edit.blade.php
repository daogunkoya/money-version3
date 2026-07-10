<x-layout>
@section('content')

					<div class="row">
						<div class="col-md-4">
							<small class="essential">Areas Marked with * are important</small>
						</div>
						<div class="col-md-4">	
							<ol class="breadcrumb">
							  <li><a href="index.php">Home</a></li>
							  <li><a href="senders.php">Senders</a></li>
							  <li class="active">New Customer</li>
							</ol>
						</div>
					</div><h3 style = "background-color: grey">Register New Customer</h3>
<!-- Form -->
		{{-- {!! Form::open(['method'=>'POST', 'action'=> 'N2UK\CustomersController@store', 'files'=>true]) !!} --}}
		<x-shared.form
					:action="route('customers_n2uk.update', $customer->id)"
					:method="'PATCH'"
					enctype="multipart/form-data">
				
					 <div class="panel panel-default">
						<div class="panel-heading">
							
						</div>
					<div class="panel-body">
						<div class="row">
								<div class="col-md-3 col-md-offset-1">
										<div class="form-group form-group-sm">
											{{-- {!! Form::label('title', 'Title:') !!}
							                {!! Form::select('title', ['mr'=>'Mr','miss'=>'Miss','mrs'=>'Mrs'] , null, ['class'=>'form-control'])!!} --}}
											<x-shared.select-input
												name="title"
												label="Title"
												:required="true"
												:value="old('title', $customer->title ??  '-- Select Title --')"
												:options="['mr' => 'Mr', 'miss' => 'Miss', 'mrs' => 'Mrs']"
											/>


										</div>
								</div>														
						</div>
						
							<div class="row">																					
								<div class="col-md-5 col-md-offset-1 ">
									<div class="form-group form-group-sm">
										<span class="essential">*</span>
										<x-shared.text-input
											name="fname"
											label="First Name"
											:required="true"
											:value="old('fname', $customer->fname ?? '')"
										/>
										{{-- {!! Form::label('fname', 'First Name')!!}
										{!! Form::text('fname', null, ['class'=>'form-control'])!!} --}}
													
									</div>
								</div>
										
								<div class="col-md-5">
										<div class="form-group">
										{{-- <span class="essential">*</span>
										{!! Form::label('mname', 'Middle Name')!!}
										{!! Form::text('mname', null, ['class'=>'form-control'])!!} --}}
										<x-shared.text-input
											name="mname"
											label="Middle Name"
											:required="false"
											:value="old('mname', $customer->mname ?? '')"
										/>
													
									</div>
								</div>
							</div>
							
							<div class="row">																				
								<div class="col-md-5 col-md-offset-1">
										<div class="form-group form-group-sm">
											{{-- <span class="essential">*</span>
											{!! Form::label('lname', 'Last Name')!!}
											{!! Form::text('lname', null, ['class'=>'form-control'])!!} --}}
											<x-shared.text-input
												name="lname"
												label="Last Name"
												:required="true"
												:value="old('lname', $customer->lname ?? '')"
											/>
														
										</div>
								</div>
										
										<div class="col-md-5">
												{{-- {!! Form::label('dob', 'Date Of Birth')!!}
												<div class="form-group input-group form-group-sm">
													 <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
													{!! Form::date('dob', '09/04/2015', ['class'=>'form-control'])!!}

												</div> --}}
													<x-shared.text-input
														name="dob"
														icon="fa fa-calendar"
														label="Date Of Birth"
														type="date"
														:required="true"
														:value="old('dob', $customer->dob ?? '2015-04-09')"
													/>
										</div>
							</div>
							<div class="row">
							
									<div class="title_header">Contact Information</div>
									
							</div>
							<div class="row">	
								<div class="col-md-5 col-md-offset-1">
									<div class="form-group form-group-sm">
										{{-- <span class="essential">*</span>
										{!! Form::label('phone', 'Phone Number')!!}
										{!! Form::text('phone', null, ['class'=>'form-control'])!!} --}}
										<x-shared.text-input
											name="phone"
											label="Phone Number"
											:required="true"
											:value="old('phone', $customer->phone ?? '')"
										/>
														
									</div>
								</div>
										
								<div class="col-md-5">
									<div class="form-group form-group-sm">
										<span class="essential">*</span>
										{{-- {!! Form::label('mobile', 'Mobile Number')!!}
										{!! Form::text('mobile', null, ['class'=>'form-control'])!!} --}}
										<x-shared.text-input
											name="mobile"
											label="Mobile Number"
											:required="true"
											:value="old('mobile', $customer->mobile ?? '')"
										/>
														
									</div>
								</div>
							</div>
							
							<div class="row">													
								<div class="col-md-5 col-md-offset-1">
									<div class="form-group form-group-sm">
										{{-- <span class="essential">*</span>
										{!! Form::label('email', 'Email')!!}
										{!! Form::text('email', null, ['class'=>'form-control'])!!} --}}

										<x-shared.text-input
											name="email"
											label="Email"
											:required="true"
											:value="old('email', $customer->email ?? '')"
										/>
														
									</div>
								</div>
								<div class="col-md-5">
									<div class="form-group form-group-sm">
										{{-- <span class="essential">*</span>
										{!! Form::label('cemail', 'Confirm Email')!!}
										{!! Form::text('cemail', null, ['class'=>'form-control'])!!} --}}
										<x-shared.text-input
											name="cemail"
											label="Confirm Email"
											:required="true"
											:value="old('cemail', $customer->email ?? '')"
										/>
									</div>
								</div>
							</div>
							
							<div class="row">
											<div class="title_header">Residence</div>
										<div class="col-md-7 col-md-offset-2">
											{{-- {!! Form::label('Address Postocode', 'Address / Postcode')!!}<span class="essential">*</span> --}}
											<x-shared.label
												name="address Postcode"
												label="Address / Postcode"
												:required="true"
											/>
										</div>
										<div class="col-md-7 col-md-offset-2">
												<div class="form-group form-group-sm">
													<input name = "search" type=text required name=postcode id="autocomplete" class="form-control"  onFocus="geolocate()">
												</div>
												
   										 </div>
										 {{-- <x-shared.postcode-input
										 	name="postcode" 
											:required="true"
											 :value="old('postcode')" /> --}}
							</div>
											
								
							<br/><br/>
							<div class="row">
								<div class="col-md-2 col-md-offset-2">
									<div class="form-group form-group-sm">
										{{-- {!! Form::label('No', 'Number')!!}
										{!! Form::text('number', null, ['class'=>'form-control','id'=>'street_number', 'required'=>'required'])!!} --}}
										<x-shared.text-input
											name="number"
											label="Number"
											id="street_number"
											:required="true"
											:value="old('number')"
										/>
									</div>		
								</div>
								<div class="col-md-7">
									<div class="form-group form-group-sm">
										{{-- {!! Form::label('Address', 'Address')!!}
										{!! Form::text('address', null, ['class'=>'form-control','id'=>'route','readonly'=>'readonly'])!!} --}}
										<x-shared.text-input
											name="address"
											label="Address"
											id="route"
											:required="true"
											:value="old('address', $customer->address ?? '')"
										/>
									</div>		
								</div>
										
										
							</div>
							<div class="row">
										<div class="col-md-5 col-md-offset-1 ">
											<div class="form-group form-group-sm">
												{{-- {!! Form::label('postcode', 'Post Code')!!}
												{!! Form::text('postcode', null, ['class'=>'form-control','id'=>'postal_code','readonly'=>'readonly'])!!} --}}

												<x-shared.text-input
													name="postcode"
													label="Post Code"
													id="postal_code"
													:required="true"
													:value="old('postcode', $customer->postcode ?? '')"
												/>
											</div>
										</div>
										
										<div class="col-md-5">
												<div class="form-group form-group-sm">
												{{-- {!! Form::label('town', 'Town')!!}
												{!! Form::text('town', null, ['class'=>'form-control','id'=>'locality','readonly'=>'readonly'])!!} --}}
												<x-shared.text-input
													name="town"
													label="Town"
													id="locality"
													:required="true"
													:value="old('town')"
												/>
											</div>
										</div>
							</div>																		
							
							<div class="row">
										<div class="col-md-5 col-md-offset-1">
												<div class="form-group form-group-sm">
												{{-- {!! Form::label('county', 'County')!!}
												{!! Form::text('county', null, ['class'=>'form-control','id'=>'administrative_area_level_1','readonly'=>'readonly'])!!} --}}
												<x-shared.text-input
													name="county"
													id="administrative_area_level_1"
													label="County"
													:required="true"
													:value="old('county')"
												/>
											</div>
										</div>
										
											<div class="col-md-5">
												<div class="form-group form-group-sm">
												{{-- {!! Form::label('country', 'Country')!!}
												{!! Form::text('country', null, ['class'=>'form-control','id'=>'country','readonly'=>'readonly'])!!} --}}
												<x-shared.text-input
													name="country"
													id="country"
													label="Country"
													:required="true"
													:value="old('country')"
												/>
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
														<p><strong>Clicking the submit button you have read and accepted the <a href="terms.php">TERMS AND CONDITIONS</a> and Your information will be held securely 
														with our data protection and management policy?</strong><p>
												</div>																																
										
										</div>
									
										<div class="row">
												<div class="col-md-5 col-md-offset-3 ">
													{{-- {!! Form::submit('Submit', ['class'=>'btn btn-primary btn-block'])!!}	 --}}
													<x-shared.submit-button 
														label="Submit"
														type="submit"
														class="btn btn-primary col-md-12 btn-block"
														/>				
												</div>			
										</div>	
					</div>
			</x-shared.form>

@endsection

		</x-layout>