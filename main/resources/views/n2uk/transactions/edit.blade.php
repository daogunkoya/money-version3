<x-layout>
@section('content')

	<div class="container row">
		<div class="well col-md-8 col-md-offset-1">
<!--Edit Transactions-->	
			<div class="row">
				<div class="col-md-8 col-md-offset-1">
						<strong><h4 class="text-danger">Transaction Edit N2UK</h4></strong><p/>
				</div>
			</div>
			<hr>
				

			{{-- {!! Form::model($transaction,['method'=>'PATCH', 'action'=> ['N2UK\TransactionsController@update',$transaction->id], 'files'=>true]) !!} --}}
			<x-shared.form
				:action="route('transactions_n2uk.update', $transaction->id)"
				:method="'PATCH'"
				enctype="multipart/form-data"
			>
			{{-- {!! Form::model($transaction,['method'=>'PATCH','action'=>['TransactionsController@updatestatus',$transaction->id],'file'=>true]) !!} --}}
		
			
			<div class="row">
<!--Sender-->	
				<div class="col-md-6">
					<div class="form-group form-group-sm">
						<x-shared.text-input
							name="sender_name"
							id="sender_name"
							label="Sender Name"
							:required="true"
							:value="old('sender_name', $transaction->customer->name ?? '')"
							:readonly="true"
						/>
						{{-- {!! Form::label('Sender Name', 'Sender Name') !!}
						{!! Form::text('sender_name', $transaction->customer->name, ['class'=>'form-control','readonly'=>'readonly'])!!} --}}
					</div>

					<div class="form-group form-group-sm">
						<x-shared.text-input
							name="address"
							id="address"
							label="Address"
							:required="true"
							:value="old('address', $transaction->customer->address ?? '')"
							:readonly="true"
						/>
						{{-- {!! Form::label('Address', 'Address') !!}
						{!! Form::text('address', $transaction->customer->address, ['class'=>'form-control','readonly'=>'readonly'])!!} --}}
					</div>

					<div class="form-group col-xs-6">
						<x-shared.text-input
							name="postcode"
							id="postcode"
							label="Postcode"
							:required="true"
							:value="old('postcode', $transaction->customer->postcode ?? '')"
							:readonly="true"
						/>
						{{-- {!! Form::label('Postcode', 'Postcode') !!}
						{!! Form::text('postcode', $transaction->customer->postcode, ['class'=>'form-control','readonly'=>'readonly'])!!} --}}
					</div>
					<div class="form-group col-xs-6">
						<x-shared.text-input
							name="country"
							id="country"
							label="Country"
							:required="true"
							:value="old('country', $transaction->customer->country ?? '')"
							:readonly="true"
						/>
						{{-- {!! Form::label('Country', 'Country') !!}
						{!! Form::text('country', $transaction->customer->country, ['class'=>'form-control','readonly'=>'readonly'])!!} --}}
					</div>
					<div class="form-group form-group-sm">
						<x-shared.text-input
							name="phone"
							id="phone"
							label="Phone"
							:required="true"
							:value="old('phone', $transaction->customer->phone ?? '')"
							:readonly="true"
						/>
						{{-- {!! Form::label('Phone', '') !!}
						{!! Form::text('phone', $transaction->customer->phone, ['class'=>'form-control','readonly'=>'readonly'])!!} --}}
					</div>
				</div>
<!--Receiver-->	
				<div class="col-md-6">
					<div class="form-group form-group-sm">
						<x-shared.select-input
							name="receiver_id"
							id="receiver_id"
							label="Receiver Name"
							:required="true"
							:options="$transaction->senderReceivers()"
							:selected="old('receiver_id', $transaction->receiver_id ?? '')"
						/>
						{{-- {!! Form::label('Receiver First Name', 'Receiver Name') !!}
						{!! Form::select('receiver_id', $transaction->senderReceivers(),null, ['class'=>'form-control'])!!} --}}
					</div>
					
					
					<div class="form-group form-group-sm">
						<x-shared.text-input
							name="destination"
							id="destination"
							label="Destination"
							:required="true"
							:value="old('destination', 'Nigeria')"
							:readonly="true"
						/>
						{{-- {!! Form::label('Destination', 'Destination') !!}
						{!! Form::text('destination', 'Nigeria', ['class'=>'form-control','readonly'=>'readonly'])!!} --}}
					</div>
					</div>
				</div>
<!--Transactions-->	
				<div class="row">
				<div class="col-md-6 col-md-offset-1"><p/>
					<h2 class="text-danger">Transaction N2UK</h2><p/><hr>
				</div>
				</div>
				<div class="row">
					<div class="col-md-6">
						<div class="form-group form-group-sm">
							<x-shared.text-input
								name="amt_pounds"
								id="amt_pounds"
								label="Amount Pounds"
								:required="true"
								:value="old('amt_pounds', $transaction->amount_pounds ?? '')"
								:readonly="true"
							/>
							{{-- {!! Form::label('Amount Pounds', 'Amount Pounds') !!}
							{!! Form::text('amt_pounds', $transaction->amount_pounds, ['class'=>'form-control','readonly'=>'readonly'])!!} --}}
						</div>
							
						<div class="form-group form-group-sm">
							<x-shared.text-input
								name="amt_naira"
								id="amt_naira"
								label="Amount Naira"
								:required="true"
								:value="old('amt_naira', $transaction->amount_pounds ?? '')"
								:readonly="true"
							/>
							{{-- {!! Form::label('Amount Naira', 'Amount Naira') !!}
							{!! Form::text('amt_naira', $transaction->amount_pounds, ['class'=>'form-control','readonly'=>'readonly'])!!} --}}
						</div>
						<div class="form-group form-group-sm">
							<x-shared.text-input
								name="bou_rate"
								id="bou_rate"
								label="Bou Rate"
								:required="true"
								:value="old('bou_rate', $transaction->bou_rate ?? '')"
								:readonly="true"
							/>
							{{-- {!! Form::label('Bou Rate', 'Bou Rate') !!}
							{!! Form::text('bou_rate', $transaction->bou_rate, ['class'=>'form-control','readonly'=>'readonly'])!!} --}}
						</div>
						<div class="form-group form-group-sm">
							<x-shared.text-input
								name="sold_rate"
								id="sold_rate"
								label="Sold Rate"
								:required="true"
								:value="old('sold_rate', $transaction->sold_rate ?? '')"
								:readonly="true"
							/>
							{{-- {!! Form::label('Sold Rate', 'Sold Rate') !!}
							{!! Form::text('sold_rate', $transaction->sold_rate, ['class'=>'form-control','readonly'=>'readonly'])!!} --}}
						</div>
						<div class="form-group form-group-sm">
							<x-shared.text-input
								name="margin"
								id="margin"
								label="Margin"
								:required="true"
								:value="old('margin', $transaction->margin ?? '')"
								:readonly="true"
							/>

							{{-- {!! Form::label('Margin', 'Margin') !!}
							{!! Form::text('margin', $transaction->margin, ['class'=>'form-control','readonly'=>'readonly'])!!} --}}
						</div>
							
						<div class="form-group form-group-sm">
							<x-shared.text-input
								name="transfer_code"
								id="transfer_code"
								label="Transfer Code"
								:required="true"
								:value="old('transfer_code', $transaction->transfer_code ?? '')"
								:readonly="true"
							/>
							{{-- {!! Form::label('Transfer Code', 'Transfer Code') !!}
							{!! Form::text('transfer_code', $transaction->transfer_code, ['class'=>'form-control','readonly'=>'readonly'])!!} --}}
						</div>

						<div class="form-group form-group-sm">
							<x-shared.select-input
								name="transfer_type"
								id="transfer_type"
								label="Transfer Mode"
								:required="true"
								:value="old('transfer_type', $transaction->transfer_type ?? '')"
								:options="['Pick up'=>'Pick up','Bank Account'=>'Bank Account']"
								:readonly="true"
							/>
							{{-- {!! Form::label('Transfer Mode', 'Transfer Mode') !!}
							{!! Form::select('transfer_type',['Pick up'=>'Pick up','Bank Account'=>'Bank Account'] ,$transaction->transfer_type, ['class'=>'form-control'])!!} --}}
						</div>
							
							
					</div>
					
					<div class="col-md-6">
						<div class="form-group form-group-sm">
							<x-shared.text-input
								name="identity"
								id="identity"
								label="Mode of Identity"
								:required="true"
								:value="old('identity', $transaction->receiver->identity ?? '')"
								:readonly="true"
							/>
							{{-- {!! Form::label('Mode of Identity', 'Mode Of Identity') !!}
							{!! Form::text('identity', $transaction->receiver->identity, ['class'=>'form-control','readonly'=>'readonly'])!!} --}}
						</div>
							
						<div class="form-group form-group-sm">
							<x-shared.select-input
								name="uk_bank"
								id="uk_bank"
								label="Bank UK"
								:required="true"
								:options="$bank_uk"
								:value="old('uk_bank', $transaction->receiver->uk_bank ?? '')"
								:readonly="true"
							/>
							{{-- {!! Form::label('Bank UK', 'Bank UK') !!}
							{!! Form::select('uk_bank',$bank_uk,$transaction->receiver->uk_bank, ['class'=>'form-control'])!!} --}}
						</div>
						
						<div class="form-group form-group-sm">
							<x-shared.text-input
								name="uk_account_no"
								id="uk_account_no"
								label="Account No UK"
								:required="true"
								:value="old('uk_account_no', $transaction->receiver->uk_account_no ?? '')"
								:readonly="true"
							/>
							{{-- {!! Form::label('Account No UK', 'Account No UK') !!}
							{!! Form::text('uk_account_no',
										$transaction->receiver->uk_account_no, ['class'=>'form-control'])!!} --}}
						</div>
						<div class="form-group form-group-sm">
							<x-shared.text-input
								name="uk_sort_code"
								id="uk_sort_code"
								label="Sort Code UK"
								:required="true"
								:value="old('uk_sort_code', $transaction->receiver->uk_sort_code ?? '')"
								:readonly="true"
							/>
							{{-- {!! Form::label('Sort Code UK', 'Sort Code UK') !!}
							{!! Form::text('uk_sort_code',
										$transaction->receiver->uk_sort_code, ['class'=>'form-control'])!!} --}}
						</div>

						<div class="form-group form-group-sm">
							<x-shared.select-input
								name="ng_bank"
								id="ng_bank"
								label="Bank Nigeria"
								:options="$bank_ng"
								:value="old('ng_bank', $transaction->receiver->ng_bank ?? '')"
								:selected="old('ng_bank', $transaction->receiver->ng_bank ?? '')"
								:required="true"

								:value="old('ng_bank', $transaction->receiver->ng_bank ?? '')"
								:readonly="true"
							/>
							{{-- {!! Form::label('Bank Nigeria', 'Bank Nigeria') !!}
							{!! Form::select('ng_bank',
											$bank_ng,$transaction->receiver->ng_bank,
											 ['class'=>'form-control'])!!} --}}
						</div>
						
						<div class="form-group form-group-sm">
							<x-shared.text-input
								name="ng_account_no"
								id="ng_account_no"
								label="Account No Nigeria"
								:required="true"
								:value="old('ng_account_no', $transaction->receiver->ng_account_no ?? '')"
								:readonly="true"
							/>
							{{-- {!! Form::label('Account No Nigeria', 'Account No Nigeria') !!}
							{!! Form::text('ng_account_no',
											 $transaction->receiver->ng_account_no, 
											 ['class'=>'form-control'])!!} --}}
						</div>

						<div class="form-group form-group-sm">
							<x-shared.text-input
								name="ng_account_name"
								id="ng_account_name"
								label="Account Name"
								:required="true"
								:value="old('ng_account_name', $transaction->receiver->ng_account_name ?? '')"
								:readonly="true"
							/>
							{{-- {!! Form::label('Account Name', 'Account Name') !!}
							{!! Form::text('ng_account_name',
										 $transaction->receiver->ng_account_name,
										  ['class'=>'form-control'])!!} --}}
						</div>

							
				</div>

			</div>
			<div class="form-group form-group-sm">
							<input type="submit" class="btn btn-primary btn-block" name="submit" value="Submit">
			</div>

					</x-shared.form>
		</div>
	</div>

@stop

</x-layout>