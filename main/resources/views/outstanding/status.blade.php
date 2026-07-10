<x-layout>
	
		@section('content')
			<div class="col-md-7 col-md-offset-2">
				<div class="panel panel-default">
					<div class=" panel-headingt">
						<h4>Outstanding {{$type}} Update</h4>
					</div>
				<div class=" panel-body">
					<x-shared.form 
						action="{{ route('outstandings.update', $outstanding->id) }}"
						:method="'PATCH'"
						enctype="multipart/form-data">
					{{-- {!! Form::model($outstanding,['method'=>'PATCH','action'=>[$controller,$outstanding->id],'file'=>true]) !!} --}}


						<div class="row">
							<div class="col-md-12">
		<!--sender details--><div class="form-group">
								<x-shared.text-input
									name="sender_name"
									label="Sender"
									placeholder="Receipt Number"
									:required="false"
									:value="old('sender_name', $outstanding->sender_name ?? '')"
									:readonly="true"
								/>
								{{-- {!! Form::label('Sender','Sender') !!}
								{!! Form::text('sender_name',$outstanding->transaction->sender_name,['id'=>'no', 'class'=>'form-control','placeholder'=>'Receipt Number','readonly'=>'readonly']) !!} --}}
								</div>
							</div>
						</div>
						<div class="row">
								<div class="col-md-12">
			<!--sender details--><div class="form-group">	

									<x-shared.text-input
										name="receipt_number"
										label="Receipt"
										placeholder="No of Transactions"
										:required="false"
										:value="old('receipt_number', $outstanding->transaction->receipt_number ?? '')"
										:readonly="true"
									/>
									{{-- {!! Form::label('Receipt','Receipt') !!}
									{!! Form::text('receipt_number',$outstanding->transaction->receipt_number,['id'=>'no', 'class'=>'form-control','placeholder'=>'No of Transactions','readonly'=>'readonly']) !!} --}}
									</div>
								</div>
						</div>
						<div class="row">
								<div class="col-md-12">
			<!--sender details--><div class="form-group">	
									<x-shared.text-input
										name="amount"
										label="Amount"
										:required="false"
										:value="old('amount', $outstanding->transaction->amount ?? '')"
										:readonly="true"
									/>
									{{-- {!! Form::label('Amount','Amount') !!}
									{!! Form::text('amount',null,['id'=>'no', 'class'=>'form-control','readonly'=>'readonly']) !!} --}}
									</div>
								</div>
						</div>
						<div class="form-group">
									<x-shared.select-input
										name="status"
										label="Status"
										:options="['1' =>'Paid','0'=>'UnPaid']"
										:value="old('status', $outstanding->status ?? '')"
										placeholder="outstanding->status"
										id="Status"
										:required="true"
										/>
									{{-- {!! Form::label('Status','Status') !!}<span class="essential">*</span>
									{!! Form::select('status',['1' =>'Paid','0'=>'UnPaid'],null,['class'=>'form-control','placeholder'=>$outstanding->status,'id'=>'Status']) !!} --}}
									
						</div>

						<hr>

						<div class="row">
								<div class="col-md-12">
			<p></p>
			<!--Authenticate--><div class="form-group text-center">	
									<x-shared.text-input
										name="password"
										label="Password"
										:required="true"
										id="no"
										type="password"
									/>
									{{-- {!! Form::label('Password','Password') !!}<span class="essential">*</span>
									{!! Form::password('password',['id'=>'no', 'class'=>'form-control']) !!} --}}
									</div>
								</div>
						</div>
						<div class="row">
							<x-shared.submit-button
									label="Submit"
									type="submit"
									class="btn btn-primary col-md-12 btn-block"
									/>
									{{-- {!! Form::submit('Submit',['class'=>'btn btn-primary col-md-12 btn-block']) !!} --}}
						</div>
					</x-shared.form>
					{{-- {!! Form::close() !!} --}}

				</div>
				</div>
			</div>
		@endsection

</x-layout>