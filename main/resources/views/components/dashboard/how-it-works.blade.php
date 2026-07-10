@if(Auth::user()->isCustomer() || Auth::user()->isAgent())
				<!-----How It Works---->
				<div id="howitwork">
					<div class="well well-lg">
							<h2> How It Works
								<i style = "font-size:18px;"
								data-toggle="tooltip" data-placement="right" title="Tooltip on top"
								class="fa fa-info-circle x"></i></h2>
						<div class="flow">
						@if(!Auth::user()->isCustomer()) 
							<a href="{{route('senders.create')}}" >
							<span> Create New Sender</span>
							</a>
						@endif
							<span><a href="{{route('receivers.create')}}" > Create Receiver</a></span>
							<span> <a href="{{route('transactions.create')}}" >Send Money</a></span>
						</div>
						<div class="diagram">
							@if(!Auth::user()->isCustomer())
								<a href="{{route('senders.create')}}" >
									<span class="fa-stack fa-4x">		  
									<i class="fa fa-square-o fa-stack-2x"></i>
									<i class="fa fa-user fa-stack-1x"></i>
									</span>
								</a>
								<span><i class="fa fa-long-arrow-right fa-4x" aria-hidden="true"></i></span>
							@endif
							
								<a href="{{route('receivers.create')}}">
									<span class="fa-stack fa-4x">		  
									<i class="fa fa-square-o fa-stack-2x"></i>
									<i class="fa fa-users fa-stack-1x"></i>
									</span>
								</a>
							
								
								<span><i class="fa fa-long-arrow-right fa-4x" aria-hidden="true"></i></span>
								
								<a href="{{route('transactions.create')}}" >
									<span class="fa-stack fa-4x">		  
									<i class="fa fa-square-o fa-stack-2x"></i>
									<i class="fa fa-money fa-stack-1x"></i>
									</span>
								</a>
							</div>
					</div>
					</div>
		@endif

		@if(Auth::user()->isAdmin())
				<!-----How It Works---->
				<div id="howitwork">
					<div class="well well-lg">
							
					<div class="row">
						<div class="col-md-12">
								<h2> Getting Started
								<i style = "font-size:18px;"
								data-toggle="tooltip" data-placement="right" title="Tooltip on top"
								class="fa fa-info-circle x"></i></h2><br/>
						<div class="flow">
						@if(!Auth::user()->isCustomer())
							<a href="{{route('currencies.index')}}" >
							<span>Setup Currency</span>
							</a>
						@endif
							<span><a href="{{route('rate.index')}}" > Setup Rate</a></span>
							<span> <a href="{{route('commission.index')}}" >Setup Commission</a></span>
						</div>
					</div>
				</div>	  
					
				
				<div class="diagram">
							@if(!Auth::user()->isCustomer())
								<a href="{{route('currencies.index')}}" >
									<span class="fa-stack fa-4x">		  
									<i class="fa fa-square-o fa-stack-2x"></i>
									<i class="fa fa-globe fa-stack-1x"></i>
									</span>
								</a>
								<span><i class="fa fa-long-arrow-right fa-4x" aria-hidden="true"></i></span>
							@endif
							
								<a href="{{route('rate.index')}}">
									<span class="fa-stack fa-4x">		  
									<i class="fa fa-square-o fa-stack-2x"></i>
									<i class="fa fa-filter"></i>
									</span>
								</a>
							
								
								<span><i class="fa fa-long-arrow-right fa-4x" aria-hidden="true"></i></span>
								
								<a href="{{route('commission.index')}}" >
									<span class="fa-stack fa-4x">		  
									<i class="fa fa-square-o fa-stack-2x"></i>
									<i class="fa fa-money"></i>
									</span>
								</a>
							</div>
					</div>
				</div>
		@endif	