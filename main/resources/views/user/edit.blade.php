<x-layout>
	@dump($user->address_id)
			@section('content')

								<div class="row">
									<div class="col-md-4">
										<small class="essential">Areas Marked with * are important</small>
									</div>
									<div class="col-md-4">	
										<ol class="breadcrumb">
										<li><a href="index.php">Home</a></li>
										<li><a href="senders.php">Senders</a></li>
										<li class="active">New Senders</li>
										</ol>
									</div>
								</div><h3>Register New Sender</h3>
			<!-- Form -->
					<x-shared.form 
								:action="route('members.update', $user)"
								:user="$user"
								:method="'PATCH'" 
								enctype="multipart/form-data">

								<x-shared.hidden-field name="photo_id" value= "$user->photo_id" />
								<x-shared.hidden-field name="address_id" value={{$user->address_id}} />
					
								<div class="panel panel-default">
									<div class="panel-heading">
										
									</div>
								<div class="panel-body">
									<div class="row">
											<div class="col-md-3 col-md-offset-1">
													<div class="form-group form-group-sm">
														<x-shared.select-input
															name="title"
															label="Title"
															:options="['mr' => 'Mr', 'miss' => 'Miss', 'mrs' => 'Mrs']"
															:selected="old('title', $user->title ??  '-- Select Title --')"
															defaultOption="-- Select Title --"
															required="true"
														/>
													</div>
											</div>
									@if(Auth::user()->isAdmin())
											<div class="col-md-4 ">
														<div class="form-group form-group-sm">
															<x-shared.select-input
															name="type"
															label="Type"
															:options="['customer' => 'Customer', 'agent' => 'Agent', 'manager' => 'Manager', 'admin' => 'Admin']"
															:selected="old('type', $user->type ?? '-- Select Type --')"
															defaultOption="-- Select Type --"
															required="true"
														/>
																		
														</div>
											</div>

											<div class="col-md-4 ">
														<div class="form-group form-group-sm">
															<x-shared.select-input
																name="is_active"
																label="Status"
																:options="['1' => 'Active', '0' => 'Suspended']"
																:selected="old('is_active', $user->is_active ?? '-- Select Status --')"
																defaultOption="-- Select Status --"
																required="true"
																		
														</div>
											</div>
									@endif
									</div>														
									</div>
									<div class="row">
										<div class="col-md-5 col-md-offset-1">
												<div class="form-group form-group-sm">
													<x-shared.select-input
														name="country_id"
														label="Current Code"
														:options="$currencies"
														:selected="old('country_id', $user->country_id ?? '-- Select Country --')"
														defaultOption="-- Select Country --"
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
														:value="old('email', $user->fname ?? '')"
														required="true"
														minlength="2"
														maxlength="50"
													/>			
												</div>
											</div>
													
											<div class="col-md-5">
													<div class="form-group">
													<x-shared.text-input
														name="mname"
														label="Middle Name"
														:value="old('mname', $user->mname ?? '')"
														:required="false"
														minlength="2"
														maxlength="50"
													/>		
												</div>
											</div>
										</div>
										
										<div class="row">																				
											<div class="col-md-5 col-md-offset-1">
													<div class="form-group form-group-sm">
														<x-shared.text-input
															name="lname"
															label="Last Name"
															:value="old('lname', $user->lname ?? '')"
															required="true"
															minlength="2"
															maxlength="50"
														/>		
													</div>
											</div>
													
													<div class="col-md-5">
															<x-shared.label 
																label="Date of Birth"
															/>
															<div class="form-group input-group form-group-sm">
																<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
																<x-shared.text-input
																	name="dob"
																	label=""
																	type="date"
																	id="date1"
																	:value="old('dob', $user->dob ?? '')"
																	required="true"
																/>
															</div>
													</div>
										</div>
										<div class="row">
										
												<div class="title_header col-md-12">Contact Information</div>
												
										</div>
										<div class="row">	
											<div class="col-md-5 col-md-offset-1">
												<div class="form-group form-group-sm">
													<x-shared.text-input
														name="phone"
														label="Phone Number"
														:value="old('phone', $user->phone ?? '')"
														required="false"
														minlength="2"
														maxlength="50"
													/>
																	
												</div>
											</div>
													
											<div class="col-md-5">
												<div class="form-group form-group-sm">
													<span class="essential">*</span>
													<x-shared.label 
														label="Mobile Number"
													/>
														@if($user->validPhone->is_valid)
														<i class ='fa fa-check text-success'></i>
														@else
															@if($user->validPhone->code )
																<i><a href="#" data-toggle="modal" data-target="#validate"  class="text-danger" style="font-size:12px;">Please enter code </a></i>
															@else
																<i><a href = "{{route('message.validate_mobile',['user',$user->id])}}" class="text-danger" style="font-size:12px;">Please click to confirm with sms </a></i>
															@endif
														@endif
														<x-shared.text-input
															name="mobile"
															label=""
															:value="old('mobile', $user->mobile ?? '')"	
															required="true"
															minlength="2"
															maxlength="50"
														/>
																	
												</div>
											</div>
										</div>
										
										<div class="row">													
											<div class="col-md-5 col-md-offset-1">
												<div class="form-group form-group-sm">
													<x-shared.text-input
														name="email"
														label="Email"
														:value="old('email', $user->email ?? '')"
														required="true"
														minlength="2"
														maxlength="50"
													/>
												</div>
											</div>
											<div class="col-md-5">
												<div class="form-group form-group-sm">
													<x-shared.text-input
														name="cemail"
														label="Confirm Email"
														:value="old('cemail', $user->email ?? '')"
														required="true"
														minlength="2"
														maxlength="50"
													/>
												</div>
											</div>
										</div>
										<div class ="row">
											<div class="col-md-4 col-md-offset-2">
												<div class="form-group">
													<x-shared.file-upload
														name="identity_proof"
														label="Upload Identity"
														:value="$user->photo->identity_proof ?? null"
													/>
													<br/>
													<img height="50" src="{{$user->photo ? asset('images').'/'.$user->photo->identity_proof : 'http://placehold.it/400x400' }} " alt="">
												</div>
											</div>
													
											<div class="col-md-6">
												<div class="form-group">
													<x-shared.file-upload
														name="address_proof"
														label="Upload Proof Of Address"
														:value="$user->photo->address_proof ?? null"
													/>
													<br/>
													<img height="50" src="{{$user->photo ? asset('images').'/'.$user->photo->address_proof : 'http://placehold.it/400x400' }} " alt="">
												</div>
											</div>
										</div>
										
										<div class="row">
														<div class="title_header">Residence</div>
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
														
											
										<br/><br/>
										<div class="row">
											<div class="col-md-2 col-md-offset-2">
												<div class="form-group form-group-sm">
													 <x-shared.text-input
														name="number"
														id="street_number"
														label="Number"
														:required="false"
														:value="old('number', $user->address->address?explode(' ',$user->address->address)[0]:'-')"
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
														:value="old('address', $user->address->address?explode(' ',$user->address->address)[1]:'-')"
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
																:value="old('postcode', $user->address->postcode ?? '')"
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
																:value="old('town', $user->address->town ?? '')"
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
																:value="old('town', $user->address->county ?? '')"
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
																	:value="old('country', $user->address->country ?? '')"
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
																	<p><strong>Clicking the submit button you have  read and accepted the <a href="terms.php">TERMS AND CONDITIONS</a> and Your information will be held securely 
																	with our data protection and management policy?</strong><p>
															</div>																																
													
													</div>
												
													<div class="row">
															<div class="col-md-6">	
																<x-shared.submit-button
																	lable="Update"
																	type="submit"
																	class="btn btn-primary col-md-12" />						
															
															</div>

														</x-shared.form>	
															<div class="col-md-6">
																<x-shared.form 
																	:action="route('members.destroy', $user)"
																	:user="$user"
																	:method="'DELETE'" 
																	enctype="multipart/form-data">

																			<x-shared.submit-button
																				label="Delete"
																				type="submit"
																				class="btn btn-danger col-md-12" />	

															</x-shared.form>				
															</div>
																
													</div>	
								</div>

						
			<!-- Validation code -->
			<div class="modal fade" id="validate" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title" id="myModalLabel">Enter Validation Code</h4>
				</div>
				<div class="modal-body">
					<x-shared.form
						:action="route('message.confirm_code')"
						:user="$user"
						:method="'POST'" 
						enctype="multipart/form-data">

						<x-shared.hidden-field name="type" value="user" />
						<x-shared.hidden-field name="id" :value="$user->id" />
							<x-shared.text-input
								name="code"
								id="code"
								label="Code"
								:required="true"
								:value="old('code')"
								placeholder="Enter Code fom sms"
								:readonly="false" />
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					<x-shared.submit-button
						label="Submit"
						type="submit"
						class="btn btn-primary" />
						
				</div>
				</x-shared.form>
				</div>
			</div>
			</div>
						

			@endsection

</x-layout>