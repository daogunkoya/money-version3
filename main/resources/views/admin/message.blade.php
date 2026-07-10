@extends('layouts.layout')
@section('content')
	 <div class="col-md-9 col-md-offset-1">
		<div class="panel panel-default">
			<div class=" panel-headingt">
				<h4>Member Message</h4>
			</div>
		<div class=" panel-body">
		<x-shared.form :action="route('message.store')" :method="'POST'" enctype="multipart/form-data">
			<x-shared.hidden-field name="mobile" value="{{$member->mobile}}" />
			<x-shared.hidden-field name="email" value="{{$member->email}}" />
			<x-shared.hidden-field name="receiver" value="{{$member->name}}" />

				<div class="row">
					<div class="col-md-12">
<!--Member Name--><div class="form-group">	
						<x-shared.text-input
							name="name"
							label="Member"
							type="text"
							id="no"
							value="{{$member->name}}"
							:readonly = "true"/>
						
						</div>
					</div>
				</div>
				<div class="row">
						<div class="col-md-12">
	<!--is Active--><div class="form-group">
							<x-shared.select-input
								name="type"
								label="Message Type"
								:options="['EMAIL' =>'EMAIL','SMS'=>'SMS']"
								id="Status"/>	
							
							</div>
						</div>
				</div>
				<div class="form-group">
							<x-shared.text-input
							name="subject"
							label="Subject"
							type="text"
							id="subject"
							:readonly = "false"/>
							
				</div>
				<div class="form-group">
							<x-shared.text-input
							name="body"
							label="Message"
							type="textarea"
							/>	
							
							
				</div>
				<hr>

				
				<div class="row">
				<x-shared.submit-button 
					label="Submit" 
					class="btn btn-primary col-md-12 btn-block" />
							
				</div>
			</x-shared.form>

		</div>
		</div>
	</div>
@endsection