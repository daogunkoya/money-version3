<x-layout>
@section('content')
			<div class="panel panel-default">
				<div class="panel-heading">
					<h4 style="display:inline-block;text-transform:uppercase;"></h4>
				</div>
			<div class="panel-body">
				<div class="panel-resize">
			  <div class="row">
				<div class="col-md-7 col-md-offset-2">
						<ol class="breadcrumb">
						<li><a href="index.php">Home</a></li>
						<li><a href="sendersReceivers.php"> Sender</a></li>
						<li class="active">Create New Receiver</li>
						
						</ol>
					</div>
				<div class="col-md-3">
					<h3>N2UK</h3>
				</div>
					
				</div>
				
						
				{{-- {!! Form::open(['method'=>'POST', 'action'=> 'N2UK\ReceiversController@store', 'files'=>true]) !!} --}}
				<x-shared.form
					:method="'POST'"
					:action="route('receivers_n2uk.store')"
					enctype="multipart/form-data">
			
				{{-- {!! Form::hidden('user_id', Auth::id(), ['class'=>'form-control'])!!} --}}
				<x-shared.hidden-field name="user_id" value="{{Auth::id()}}"/>
				{{-- {!! Form::hidden('sender_id', $customer->id, ['class'=>'form-control'])!!} --}}
				<x-shared.hidden-field name="sender_id" value="{{$customer->id}}" id="sender_id"/>
				<div class="row">
							<div class="col-md-5 ">
								<div class="form-group form-group-sm">
									<span class="text-danger">*</span>
									{{-- {!! Form::label('fname', 'First Name')!!}
									{!! Form::text('fname', null, ['class'=>'form-control'])!!} --}}
									<x-shared.text-input
											name="fname"
											label="First Name"
											:required="true"
											:value="old('fname')"
										/>
								</div>
							</div>
							
							<div class="col-md-5 ">
								<div class="form-group form-group-sm">
									<span class="text-danger">*</span>
									{{-- {!! Form::label('lname', 'Last Name')!!}
									{!! Form::text('lname', null, ['class'=>'form-control'])!!} --}}
									<x-shared.text-input
											name="lname"
											label="Last Name"
											:required="true"
											:value="old('lname')"
										/>
								</div>
							</div>
				</div>		
				<div class="row">	
							<div class="col-md-5">
								<div class="form-group form-group-sm">
									{{-- {!! Form::label('transfer_type', 'Transfer Type:') !!}
							         {!! Form::select('transfer_type', ['Pick Up'=>'Pick Up','Pick'=>'Bank Account'] , null, ['class'=>'form-control'])!!} --}}
									<x-shared.select-input
											name="transfer_type"
											label="Transfer Type:"
											:required="true"
											:value="old('transfer_type')"
											:options="['Pick Up'=>'Pick Up','Pick'=>'Bank Account']"
										/>
									</div>
							</div>

							<div class="col-md-5">
								<div class="form-group form-group-sm">
									{{-- {!! Form::label('phone', 'Phone')!!}
									{!! Form::text('phone', null, ['class'=>'form-control'])!!} --}}
									<x-shared.text-input
											name="phone"
											label="Phone"
											:required="true"
											:value="old('phone')"
										/>
								</div>
							</div>
				</div>

				<div class="row" id="modeId" >	
				<div class="col-md-5 col-md-offset-3">
						<div class="form-group form-group-sm">
							{{-- {!! Form::label('Identity', 'Identity') !!}
							 {!! Form::select('identity_type', ['National ID'=>'National ID','Intl Passport'=>'Intl Passport','Drivers Lincence'=>'Drivers Lincence','Any type of ID' => 'Any type of ID'] , null, ['class'=>'form-control'])!!}	
								</div> --}}
								<x-shared.select-input
											name="identity_type"
											label="Identity"
											:required="true"
											:value="old('identity_type')"
											:options="['National ID'=>'National ID','Intl Passport'=>'Intl Passport','Drivers Lincence'=>'Drivers Lincence','Any type of ID' => 'Any type of ID']"
										/>
							</div>
			</div>
						
<!-- Uk BANK -->							
			<div class="row">
					<div class="col-md-4">
						
								{{-- {!! Form::label('UK Bank', 'UK Bank') !!}
							    {!! Form::select('uk_bank', [$bank_uk] , null, ['class'=>'form-control'])!!} --}}
								<x-shared.select-input
											name="uk_bank"
											label="UK Bank"
											:required="true"
											:value="old('uk_bank')"
											:options="$bank_uk"
										/>
									
							
							</div>

					
						<div class="col-md-4" >
							
									{{-- {!! Form::label('UK Sort Code', 'UK Sort Code')!!}
									{!! Form::text('uk_sort_code', null, ['class'=>'form-control'])!!} --}}
									<x-shared.text-input
											name="uk_sort_code"
											label="UK Sort Code"
											:required="true"
											:value="old('uk_sort_code')"
										/>
								
							</div>
							<div class="col-md-4" >
								
										{{-- {!! Form::label('uk_account_no', 'UK Account No')!!}
										{!! Form::text('uk_account_no', null, ['class'=>'form-control'])!!} --}}
										<x-shared.text-input
												name="uk_account_no"
												label="UK Account No"
												:required="true"
												:value="old('uk_account_no')"
											/>
									
							</div>
			</div>
			<p>
<!-- NG BANK -->
			<div class="row">
					<div class="col-md-4">
						
								{{-- {!! Form::label('NG Bank', 'NG Bank') !!}
							    {!! Form::select('ng_bank', [$bank_ng] , null, ['class'=>'form-control'])!!} --}}
								<x-shared.select-input
											name="ng_bank"
											label="NG Bank"
											:required="true"
											:value="old('ng_bank')"
											:options="$bank_ng"
											/>
									
							
							</div>

					
						<div class="col-md-4" >
							
									{{-- {!! Form::label('NG Account No', 'NG Account No')!!}
									{!! Form::text('ng_account_no', null, ['class'=>'form-control'])!!} --}}
									<x-shared.text-input
											name="ng_account_no"
											label="NG Account No"
											:required="true"
											:value="old('ng_account_no')"
										/>
								
							</div>
							<div class="col-md-4" >
							
									{{-- {!! Form::label('NG Account Name', 'NG Account Name')!!}
									{!! Form::text('ng_account_name', null, ['class'=>'form-control'])!!} --}}

									<x-shared.text-input
											name="ng_account_name"
											label="NG Account Name"
											:required="true"
											:value="old('ng_account_name')"
											/>
								
							</div>
			</div>
			
						
			<div class="row">
				<div class="col-md-12">
					<div class="form-group form-group-sm">
						<br/><br/>
						{{-- {!! Form::submit('Submit', ['class'=>'btn btn-primary btn-block'])!!} --}}
						<x-shared.submit-button
								label="Submit"
								type="submit"
								class="btn btn-primary btn-block"
								/>
								</div>
							</div>
			</div>
			</x-shared.form>

				</div>
			</div>
		</div>

@endsection

</x-layout>