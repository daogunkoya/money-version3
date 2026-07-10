<x-layout>
@section('content')
    	

    <div class="row">
    	<div class="col-sm-9 col-sm-offset-1">
    		<div class="panel panel-primary">
				<div class="panel-heading">
						<h3>Banks For Transaction</h3>
				</div>
				<div class="panel-body">
						{{-- {!! Form::open(['method'=>'POST', 'action'=> 'N2UK\BanksController@store', 'files'=>true]) !!} --}}
						<x-shared.form
									:action="route('banks_n2uk.store')"
									:method="'POST'"
									enctype="multipart/form-data"
								>
							<div class="row">
								<div class="col-md-3 col-md-offset-1">
									<div class="form-group">
										<x-shared.radio-button
											name="type"
											label="UK Bank"
											value="uk"
											id="uk"
											checked="checked"
										/>
											
										{{-- {!! Form::label('UK Bank','UK Bank') !!}
										{!! Form::radio('type','uk',true,['id'=>'uk']) !!} --}}
									</div>
								</div>
								<div class="col-md-3 col-md-offset-1">
									<div class="form-group">
										{{-- {!! Form::label('Ng Bank','Ng Bank') !!}
										{!! Form::radio('type','ng',false,['id'=>'ng']) !!} --}}
										
										<x-shared.radio-button
											name="type"
											label="NG Bank"
											value="ng"
											id="ng"
										/>
									</div>
								</div>
								<div class="col-md-3 col-md-offset-1">
									<div class="form-group">
										{{-- {!! Form::label('Pick Up','Pick Up') !!}
										{!! Form::radio('type','p',false,['id'=>'pickup']) !!} --}}

										<x-shared.radio-button
											name="type"
											label="Pick Up"
											value="p"
											id="pickup"
										/>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-12">
									<div class="form-group form-group-sm">
										{{-- {!! Form::label('New Bank','New Bank') !!}
										{!! Form::text('name',null,['class'=>'form-control col-md-12 btn-block','placeholder'=>'New Bank','required'=>'required']) !!} --}}
										<x-shared.text-input
											name="name"
											label="New Bank"
											value=""
											placeholder="New Bank"
											required="required"
										/>
									</div>
								</div>
							</div>
							
							<div class="row">
							{{-- {!! Form::submit('Submit',['class'=>'btn btn-primary col-md-12 btn-block']) !!} --}}
							<x-shared.submit-button
								label="Submit"
								type="submit"
								class="btn btn-primary col-md-12 btn-block"
							/>
							</div>
				</div>

						</x-shared.form>

				</div>
			</div>
		
    		<table  id="sort-table" class="table table-striped table-bordered tablesorter">
						<thead>
									<tr>
										<th>NO</th>
										<th>BankS</th>
										<th>Type</th>	
										<th>Delete</th>
									</tr>
							</thead>
							<tbody>
									 <?php $x=0; ?>
									 @foreach($banks as $bank)
										<tr>
											<td><?php  echo $x=$x+1;?></td>
											<td>{{ucfirst($bank->name)}}</td>
											<td>
													@php
														echo match($bank->type) {
															'p' => 'Pick Up',
															'ng' => 'Nig Bank',
															'uk' => 'UK Bank',
															default => 'Unknown'
														};
													@endphp
												</td>
											<td>
												{{-- {!! Form::open(['method'=>'DELETE', 'action'=> ['N2UK\BanksController@destroy',$bank->id], 'files'=>true]) !!}
													
														{!!Form::submit('Delete',['class'=>'btn btn-danger']) !!}
												{!! Form::close() !!} --}}

											<x-shared.form
												:action="route('banks_n2uk.destroy', $bank->id)"
												:method="'DELETE'"
												enctype="multipart/form-data"
											>

												<x-shared.submit-button
													label="Delete"
													type="submit"
													:class="'btn btn-danger'" />
												
											</x-shared.form>
											</td>
										 </tr> 
										 
									@endforeach						
							</tbody>
								
							</table>
				<div class="row">
						<div class="col-md-5 col-md-offset-3 text-center">
							{{$banks->render()}}
						</div>
					</div>
				</div>
    </div>
    

@endsection

</x-layout>

