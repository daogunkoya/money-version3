@props([
    'transactions'
])
<h5>Latest Transactions</h5>
					<table class="table table-striped table-bordered">
						<thead>
						<tr row="row">
						<th>No</th>
						<th>Created</th>
						<th>Type</th>
						@if(Auth::user()->isAdmin())
						<th>Agent</th>
						@endif
						<th>Tcode</th>
						<th>Sender</th>
						<th>Receiver</th>
						<th>Local Pay</th>
						<th>C_B</th>
						<th>C-ag</th>
						<th>Total</th>
						<th>Status</th>
						</tr>
						<thead>
						<?php $x=1; ?>
				<tbody>	  
				@foreach($transactions as $transaction)
					<tr>
							<td>{{$x++}}</td>
							<td>{{$transaction->created_at->format('d/m/y')}}</td>
							<td>{{ ucfirst($transaction->type)}}</td>
							@if(Auth::user()->isAdmin())
							<td>{{ ucfirst($transaction->user->name)}}</td>
							@endif
							<td>{{ ucfirst($transaction->receipt_number)}}</td>
							<td>{{ ucfirst($transaction->sender_name)}}</td>
							<td>{{ ucfirst($transaction->receiver_name)}}</td>
							<td>{{ ($transaction->amount * $transaction->commission)}}</td>
							<td>{{ ($transaction->commission - $transaction->agent_commission)}}</td>
							<td>{{ $transaction->agent_commission}}</td>
							<td>{{ ($transaction->amount + $transaction->commission)}}</td>
							<td>{{ $transaction->status}}</td>
						</tr>
					@endforeach
				</tbody>
			</table>
					<a class="btn btn-default" href="{{route('transactions.index')}}">View All Pages</a>