<x-layout>
			@section('content')
				<div class="row well" >
					<x-shared.form
						:action="route('payments.post_search')"
						:method="'POST'"
						enctype="multipart/form-data">

										<div class="col-md-7" >
											<div class="form-group input-group form-group-sm">
												<span class="input-group-addon"><i class="fa fa-filter"></i></span>
												<x-shared.text-input
													 name="ref" 
													 label=""
													 placeholder="Search by payment reference"
													  />
											</div>
										</div>

										<div class="col-md-6">
											<div class="form-group input-group form-group-sm">
												<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
												<x-shared.text-input
													name="from"
													label="Start Date"
													type="date"
													id="datefrom"
													:value="\Carbon\Carbon::now()->format('Y-m-d')"
													/>
											</div>
										</div>

										<div class="col-md-6">
											<div class="form-group input-group form-group-sm">
												<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
												<x-shared.text-input
													name="to"
													label="End Date"
													type="date"
													id="dateto"
													:value="\Carbon\Carbon::now()->format('Y-m-d')"
													/>
											</div>
										</div>
										
										<div class="col-md-6">
											<div class="form-group input-group">
													<span class = "input-group-addon"><strong>Type</strong></span>
													<x-shared.select-input
														name="type"
														label=""
														:options="['cash'=>'cash','card'=>'card','paypal'=>'paypal']"
														id="type"/>
											</div>
										</div>
										<x-shared.submit-button
										:label="'Apply'" 
										:type="'submit'"
										:class="'btn btn-danger col-md-12 btn-block'"/>
						
					</x-shared.form>
						
				</div>
				
				<br/>
				<div class="row">
								<div class="col-md-3">
									<ol class="breadcrumb">
									<li class="active">{{$header?$header:""}} Payments</li>
									</ol>
								</div>
				@if(Auth::user()->type == 'admin')			
								<div class="col-md-4 col-md-offset-2">
									<ol class="breadcrumb">
										<li class="active"><a href="{{route('payments.user_type','customer')}}">Customer</a></li>
										<li class="active"><a href="{{route('payments.user_type','agent')}}">Agent</a></li>
									</ol>
								</div>			
				</div>
				@endif
				@if(count($payments) > 0 )
				<div class="row">
					<div class="col-md-12">
					
						<table id="sort-table" class="table table-striped table-bordered tablesorter">
							<thead>
										<tr>
											<th>No </th>
											<th>Date <i class=""></i></th>
											<th>Member Type</th>
											<th>Name</th>
											<th>Ref  </th>
											<th>Amount</th>
											<th>Payment For</th>
											<th>Payment Type </th>
										</tr>
								</thead>
								<tbody>
									

							@foreach($payments as $key=>$payment)
										<tr>
											<td>{{$key+1}}</td>
											<td>{{$payment->created_at->format('d/m/Y')}}</td>
											<td>{{$payment->user->type}}</td>
											<td>{{$payment->user->name}}</td>
											<td>{{$payment->ref}}</td>
											<td>{{$payment->amount}}</td>
											<td>{{$payment->for}}</td>
											<td>{{$payment->mode}}</td>
										</tr>
								@endforeach
										<tr>
											<td class = "text-center" colspan = "5">Total</td>
											<td colspan = "3">{{$payments->sum('amount')}}</td>
										</tr>
						
									</tbody>
						</table>
						
						
							<div class="row">
								<div class="col-md-12 text-center">
									{{$payments->render()}}
								</div>
							</div>
						
					</div>
					
				</div>
				@else
					<p class = "text-center text-danger"> <strong>Search Result Unavailable</strong></p>
					
					@endif

			@endsection

			@section('script')
				$(function(){	
			<!--confirm Delete --> 
								$(".delete").on("submit", function(){
								return confirm("Are you sure?");
									});

			<!--Trigger Autocomplete --> 
							$('#clicksearch').on('click', function(e) {
								$('#datesearch').toggle();
								e.preventDefault();
								});
							url  = $('#myurl').val() + '/transaction/search'  		
						});
			@endsection

</x-layout>

