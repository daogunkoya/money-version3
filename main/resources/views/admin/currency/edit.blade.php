<x-layout>
		@section('content')
				
			<div class="row">
				<div class="col-sm-11 col-sm-offset-1">
					<div class="panel panel-default">
						<div class="panel-heading text-center">
								<h5 class= "text-center text-primary">Edit Currency Setup</h5>
						</div>
						<div class="panel-body">
							<x-shared.form
								:action="route('currencies.update', $currency_value->id)"
								:user="auth()->user()"
								:method="'PATCH'"
								enctype="multipart/form-data">
								<x-shared.hidden-field name="user_id" value={{auth()->user()->id}} />
								</x-shared.hidden-field name="id" value={{$currency_value->id}} />
								
									<br/><br/>
									
									<p class="text-center well well-sm">Destination: <strong>{{$currency_value->destination}} </strong> <p>	
									<div class="row">
									<div class="col-md-6">
											<div class="form-group form-group-sm">
												<x-shared.select-input
													name="status"
													label="Currency Code"
													:options="['0' => 'Disable', '1' => 'Enable']"
													:selected="old('status', $currency_value->status ?? '-- Select Status --')"
													defaultOption="-- Select Status --"
													required="true"
												/>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group form-group-sm">
												<x-shared.select-input
													name="income_category"
													label="Income Category"
													:options="$income_types"
													:selected="old('income_category', $currency_value->income_category ?? '-- Select Income Category --')"
													defaultOption="-- Select Income Category --"
													required="true"
												/>
												
											</div>
										</div>
										
									</div>
									<p>	</p>
									<div class="row">
										<x-shared.submit-button
											label="Submit"
											type="submit"
											class="btn btn-primary col-md-12" />
									</div>

							</x-shared.form>

						</div>
					</div>
				
					<table  id="sort-table" class="table table-striped table-bordered tablesorter">
								<thead>
											<tr>
												<th>No</th>
												<th>Setup</th>
												<th>Code</th>
												<th>Origin</th>
												<th>Origin Symbol</th>	
												<th>Destination</th>
												<th>Destination Symbol</th>
												<th>Income Type</th>
												<th colspan="2">Actions</th>
											</tr>
									</thead>
									<tbody>
											<?php $x=0; ?>
							@foreach($currencies as $key => $currency)
												<tr>
													<td>{{$key + 1 }}</td>
													<td>{{ $currency->created_at->format('d/m/Y')}}, {{ $currency->created_at->diffForHumans() }}</td>
													<td>{{$currency->code}}</td>
													<td>{{$currency->origin}}</td>
													<td>{{$currency->origin_symbol}}</td>
													<td>{{$currency->destination}}</td>
													<td>{{$currency->destination_symbol}}</td>
													<td>{{$currency->income_category}}</td>
													
													<td>
														<a href= {{route('currencies.edit', $currency->id)}} class="btn btn-warning btn-block">Edit</a>
														
													</td>
												</tr> 
												
											@endforeach						
									</tbody>
											
									</table>
									{{$currencies->render()}}
						</div>
			</div>
			

		@endsection

</x-layout>

