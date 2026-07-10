<x-layout>
@section('content')
	 <div class="col-md-9 col-md-offset-1">
		<div class="panel panel-default">
			<div class=" panel-headingt">
				<h4>Transaction Status</h4>
			</div>
		<div class=" panel-body">
			<x-shared.form
				:action="route('transactions.updatestatus', $transaction->id)"
				:method="'PATCH'"
				enctype="multipart/form-data"
			>
			{{-- {!! Form::model($transaction,['method'=>'PATCH','action'=>['TransactionsController@updatestatus',$transaction->id],'file'=>true]) !!} --}}


				<div class="row">
					<div class="col-md-12">
<!--sender details--><div class="form-group">	
						<x-shared.text-input
							name="sender_name"
							id="sender_name"
							label="Sender"
							placeholder="Receipt Number"
							:required="true"
							:value="old('sender_name', $transaction->sender->fname ?? '')"
							:readonly="true"
						/>
						{{-- {!! Form::label('Sender','Sender') !!}
						{!! Form::text('sender_name',null,['id'=>'no', 'class'=>'form-control','placeholder'=>'Receipt Number','readonly'=>'readonly']) !!} --}}
						</div>
					</div>
				</div>
				<div class="row">
						<div class="col-md-12">
	<!--sender details--><div class="form-group">	
							<x-shared.text-input
								name="receipt_number"
								id="no"
								label="Receipt"
								placeholder="Receipt Number"
								:required="true"
								:value="old('receiver_name', $transaction->receiver->fname ?? '')"
								:readonly="true"
							/>
							{{-- {!! Form::label('Receipt','Receipt') !!}
							{!! Form::text('receipt_number',null,['id'=>'no', 'class'=>'form-control','placeholder'=>'No of Transactions','readonly'=>'readonly']) !!} --}}
							</div>
						</div>
				</div>
				<div class="row">
						<div class="col-md-12">
	<!--Amount--><div class="form-group">
							<x-shared.text-input
								name="amount"
								id="no"
								label="Amount"
								placeholder="No of Transactions"
								:required="true"
								:value="old('amount', $transaction->amount ?? '')"	
								:readonly="true"
							/>
							{{-- {!! Form::label('Amount','Amount') !!}
							{!! Form::text('amount',null,['id'=>'no', 'class'=>'form-control','placeholder'=>'No of Transactions','readonly'=>'readonly']) !!} --}}
							</div>
						</div>
				</div>
				<div class="form-group">
							<x-shared.select-input
								name="status"
								label="Status"
								:options="['paid' =>'paid','pending'=>'pending','suspended'=>'suspended']"
								id="Status"
								placeholder="Status"
								:required="true"
								:value="old('status', $transaction->status ?? '')"
							/>
							{{-- {!! Form::label('Status','Status') !!}<span class="essential">*</span>
							{!! Form::select('status',['paid' =>'paid','pending'=>'pending','suspended'=>'suspended'],null,['class'=>'form-control','placeholder'=>'Status','id'=>'Status']) !!} --}}
							
				</div>
<!--Message-->
<div class="row">
	<div class="col-md-12">
		<div class="form-group">
							<x-shared.text-input
								type="textarea"
								name="body"
								label="Note"
								placehholder="Note to Member"
								id="body"
								:required="false"
								:value="old('body', $transaction->body ?? '')"
							/>
	</div>
</div>
				
							{{-- {!! Form::label('Note','Note') !!}
							{!! Form::textarea('body',
							null,['class'=>'form-control','placeholder'=>'Note to Member','id'=>'body']) !!} --}}
							
				</div>

			

				<div class="row">
						<div class="col-md-12">
					<p></p>
	<!--Authenticate-->
			<div class="form-group text-center">	
							<x-shared.text-input
								name="password"
								label="Password"
								type="password"
								id="no"
								:required="true"
							/>
							{{-- {!! Form::label('Password','Password') !!}<span class="essential">*</span>
							{!! Form::password('password',['id'=>'no', 'class'=>'form-control']) !!} --}}
							</div>
						</div>
				</div>
				<br>
				<div class="row">
							<x-shared.submit-button
								label="Submit"
								type="submit"
								class="btn btn-primary col-md-12 btn-block"
							/>
							{{-- {!! Form::submit('Submit',['class'=>'btn btn-primary col-md-12 btn-block']) !!} --}}
				</div>
			</x-shared.form>

		</div>
		</div>
	</div>
@endsection

</x-layout>