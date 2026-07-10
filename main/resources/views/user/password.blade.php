<x-layout>
		@section('content')
		<div class="row">
				<div class="col-sm-9 col-sm-offset-1">
					<div class="panel panel-primary">
						<div class="panel-heading">
								<h3>Modify Password</h3>
						</div>
					<div class=" panel-body">
						<x-shared.form 
							:action="route('members.password_update', auth()->user() )"
							:method="'PATCH'" 
							enctype="multipart/form-data">

							<x-shared.hidden-field name="user_id" value={{auth()->user()->id}} />
						<div class="row">
							<div class="col-md-8 col-md-offset-2">
								<x-shared.text-input
									name="password"
									label="Existing Password"
									type="password"
									id="password"/>
										</div>
						</div>
						<div class="row">
							<div class="col-md-8 col-md-offset-2">
								<x-shared.text-input
									name="new_password"
									label="New Password"
									type="password"
									id="new_password"/>
										</div>

										</div>
						</div>
						<div class="row">
							<div class="col-md-8 col-md-offset-2"><p></p>
								<x-shared.submit-button
									label="Submit"
									type="submit"
									class="btn btn-primary btn-block" />
							</div>
						</div>
								</x-shared.form>
						</div>
					</div>
			</div>
		</div>
					
			

@endsection

</x-layout>