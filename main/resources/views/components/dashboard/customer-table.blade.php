@props([
    'customers',
    'receivers',
    ])
<hr>
						@if(Auth::user()->isCustomer())
							<h5>Latest Receiver</h5>  
						@else 
						<h5>Latest Customers</h5	>
						@endif
					<table class="table table-striped table-bordered">
						<tr>
							<th>No</th>
							<th>Created At</th>
							<th>Name</th>
							<th>Mobile</th>	
						</tr>
					<tbody>
						<?php $x=1; ?>
						@foreach($customers as $customer)
						<tr>
							<td>{{$x++}}</td>
							<td>{{$customer->created_at->format('d/m/y')}}</td>
							<td>{{ ucfirst($customer->fname).
							"-" . ucfirst($customer->lname) }}</td>
							<td>{{ $customer->mobile}}</td>
								
							</tr>
						@endforeach			  
					</tbody>	  
				@if(Auth::user()->isCustomer())
						<?php $x=1; ?>
						@foreach($receivers as $receiver)
						<tr>
							<td>{{$x++}}</td>
							<td>{{$receiver->created_at->format('d/m/y')}}</td>
							<td>{{ ucfirst($receiver->fname). "-" . ucfirst($receiver->lname) }}</td>
						<td>{{ $receiver->phone }}</td>
						</tr>
						@endforeach
					@endif
					</table>
					<a class="btn btn-default"
					href="{{Auth::user()->isCustomer()?route('receivers.index'):route('senders.index')}}">View All</a>