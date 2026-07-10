<x-layout>
@section('content')

					<div class="row">
						<div class="col-md-4">
							<small class="essential">Areas Marked with * are important</small>
						</div>
					
					</div><h3>Business Setup</h3>
<!-- Form -->
		<x-shared.form
				:action="route('setup-business.update',[$business->id])"
				:values="$business"
				:method="'PATCH'"
				enctype="multipart/form-data"
				>
		</x-shared.hidden-field name="photo_id" value="" />
		</x-shared.hidden-field name="address_id" value="" />

					 <div class="panel panel-default">
						<div class="panel-heading">
							
						</div>
					<div class="panel-body">
					<div class="row">																					
								<div class="col-md-5 col-md-offset-1 ">
									<div class="form-group form-group-sm">
										<span class="essential">*</span>
										<x-shared.text-input
											name="name"
											:value="old('name', $business->name ?? '')"
											label="Name"
											placeholder="Enter Business Name"
											/>
													
									</div>
								</div>
										
								<div class="col-md-5">
										<div class="form-group">
										<span class="essential">*</span>
										<x-shared.text-input
											name="abbreviation"
											:value="old('abbreviation', $business->abbreviation ?? '')"
											label="Abbreviation"
											placeholder="Enter Abbreviation"
											/>			
									</div>
								</div>
							</div>
						<div class="row">																					
								<div class="col-md-5 col-md-offset-1 ">
									<div class="form-group form-group-sm">
										<span class="essential">*</span>
										<x-shared.text-input
											name="slogan"
											:value="old('slogan', $business->slogan ?? '')"
											label="Slogan"
											placeholder="Enter Slogan"
											/>
													
									</div>
								</div>
								<div class="col-md-5 col-md-offset-1 ">
									<div class="form-group form-group-sm">
										<span class="essential">*</span>
										<x-shared.text-input
											name="activity_notice"
											type="checkbox"
											:value="old('activity_notice', $business->activity_notice ?? '')"
											label="Activity Notice"
											placeholder="Enter Activity Notice"
											/>
										
									
													
									</div>
								</div>
						</div>
						
							<div class="row">																					
								<div class="col-md-5 col-md-offset-1 ">
									<div class="form-group form-group-sm">
										<span class="essential">*</span>
										<x-shared.text-input
											name="email"
											:value="old('email', $business->email ?? '')"
											label="Email"
											placeholder="Enter Email"
											/>
													
									</div>
								</div>
										
								<div class="col-md-5">
										<div class="form-group">
										<span class="essential">*</span>
										<x-shared.text-input
											name="email2"
											:value="old('email2', $business->email2 ?? '')"
											label="Email 2"
											placeholder="Enter Email 2"
											/>
													
									</div>
								</div>
							</div>
							<p/>
							<div class="row">																				
								<div class="col-md-5 col-md-offset-1">
										<div class="form-group form-group-sm">
											<span class="essential">*</span>
											<x-shared.text-input
											name="phone"
											:value="old('phone', $business->phone ?? '')"
											label="Phone"
											placeholder="Enter Website"
											/>
														
										</div>
								</div>
										
										<div class="col-md-5">
											<span class="essential">*</span>
											<x-shared.text-input
											name="mobile"
											:value="old('mobile', $business->mobile ?? '')"
											label="Mobile"
											placeholder="Enter Mobile"
											/>
												
										</div>
							</div>
							<p/>
							<div class="row">	
								<div class="col-md-5 col-md-offset-1">
									<div class="form-group form-group-sm">
										
										<span class="essential">*</span>
										<x-shared.text-input
											name="address"
											:value="old('address', $business->address ?? '')"
											label="Address"
											placeholder="Enter Address"
											/>
														
									</div>
								</div>
										
								<div class="col-md-5">
									<div class="form-group form-group-sm">
										
										<span class="essential">*</span>
										<x-shared.text-input
											name="postcode"
											:value="old('postcode', $business->postcode ?? '')"
											label="Postcode"
											placeholder="Enter Postcode"
											/>
														
									</div>
								</div>
							</div>
							<p/>
							<div class="row">													
								<div class="col-md-5 col-md-offset-1">
									<div class="form-group form-group-sm">
										<span class="essential">*</span>
										<x-shared.text-input
											name="website"
											:value="old('website', $business->website ?? '')"
											label="Website"
											placeholder="Enter Website"
											/>
										
														
									</div>
								</div>
								<div class="col-md-5">
									<div class="form-group form-group-sm">
										<span class="essential">*</span>
										<x-shared.select-input
											name="type"
											:options="['full'=>'full','agent'=>'agent','customers'=>'customers']"
											label="Type"
											placeholder="Enter Type"
											/>
										
										
									</div>
								</div>
								<p/>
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
								
							<br/><br/>
							
							
										
										
										
					</div>
			

@endsection

</x-layout>