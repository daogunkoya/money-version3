<x-layout>
@section('content')
	 <div class="col-md-9 col-md-offset-1">
		<div class="panel panel-default">
			<div class=" panel-headingt">
				<h4>Member Status Update</h4>
			</div>
		<div class=" panel-body">
			<x-shared.form 
				:action="route('member.updatestatus', 
				$member->id)" 
				:method="'PATCH'"
				enctype="multipart/form-data">
			

				<div class="row">
					<div class="col-md-12">
<!--Member Name--><div class="form-group">	
						
						<x-shared.text-input
							name="name"
							label="Member"
							type="text"
							id="no"
							:readonly = "true"/>
						</div>
					</div>
				</div>
				<div class="row">
						<div class="col-md-12">
	<!--is Active--><div class="form-group">
							<x-shared.select-input
								name="is_active"
								label="Status"
								:options="['0' =>'Suspended','1'=>'Active']"
								id="Status"/>
							</div>
						</div>
				</div>
				<div class="form-group">
							<x-shared.select-input
								name="type"
								label="Member Type"
								:options="['customer' =>'customer','agent'=>'agent','admin'=>'admin']"
								id="Status"/>
							
							
				</div>
				<div class="form-group">
							<x-shared.text-input
								name="body"
								label="Note"
								type="textarea"
								id="body"/>
							
							
				</div>
				<hr>

				<div class="row">
						<div class="col-md-12">
							<p></p>
	<!--Authenticate-->
							<div class="form-group text-center">	
								<x-shared.text-input
									name="pass"
									label="Password"
									type="password"
									required="true"
									id="no"/>
								</div>
						</div>
				</div>
				<div class="row">
					<x-shared.submit-button 
							label="Submit" 
							type="submit" 
							class="btn btn-primary col-md-12 btn-block"/>
							
				</div>
			</x-shared.form>

		</div>
		</div>
	</div>
		
		@if($notes)
<!-- Notes History-->
								
			<div class = "col-md-11 col-md-offset-1">
			<h4>{{$member->name}} Note History</h4>
			<table class="text-center table table-striped table-bordered tablesorter">
				<thead>
					<tr>
								<th>Date </th>
								<th>Notes </th>			
					</tr>
				</thead>
				<tbody>
						@foreach($notes as $key=>$note)
					<tr>
						<td>
								{{$note->created_at->format('d/m/Y')}}					
						</td>

						<td>
								{{$note->body}}					
						</td>
					</tr>
					@endforeach
			</tbody>
		</table>
									{{$notes->render()}}
			</div>
	
	@endif
@endsection

</x-layout>